#!/usr/bin/env python3
"""
Техническая часть аудита сайта: HTTPS/HSTS/CSP, cookie-атрибуты, эвристики по cookie-баннеру и формам.

Не заменяет ручную проверку юридического содержания документов (актуальность текста политики, соответствие
реальным бизнес-процессам) — см. ../references/audit-checklist.md за полным чек-листом, часть которого
принципиально не проверяется автоматически.

Использует только стандартную библиотеку Python (urllib, html.parser) — не требует pip install.

Usage:
    python site_scanner.py https://example.com
    python site_scanner.py https://example.com --json   # машиночитаемый вывод
"""
import sys
import json
import re
import urllib.request
import urllib.error
from html.parser import HTMLParser

# Вывод содержит emoji (✅❌⚠️) и кириллицу — на Windows консоль по умолчанию использует не-UTF-8 кодировку
# (cp1251/cp866), из-за чего print() падает с UnicodeEncodeError. Переключаем stdout/stderr на UTF-8
# принудительно, не полагаясь на переменную окружения PYTHONIOENCODING.
for _stream in (sys.stdout, sys.stderr):
    if hasattr(_stream, "reconfigure"):
        _stream.reconfigure(encoding="utf-8", errors="replace")


COOKIE_BANNER_KEYWORDS = [
    "cookie", "куки", "cookies", "согласие", "consent", "принять", "отклонить",
    "accept", "reject", "gdpr", "персональных данных",
]

POLICY_LINK_KEYWORDS = [
    "политика конфиденциальности", "политика обработки", "privacy policy",
    "cookie policy", "политика cookie", "оферта", "пользовательское соглашение",
    "terms of service", "terms of use",
]


class SiteAuditParser(HTMLParser):
    """Собирает эвристические сигналы из HTML: формы/чекбоксы, ссылки на политику, признаки cookie-баннера."""

    def __init__(self):
        super().__init__()
        self.forms = []
        self._current_form = None
        self.policy_links = []
        self.cookie_banner_hits = 0
        self.text_buffer = []
        self._in_link_text = False
        self._current_href = None

    def handle_starttag(self, tag, attrs):
        attrs_dict = dict(attrs)
        if tag == "form":
            self._current_form = {"checkboxes": 0, "has_policy_link_nearby": False}
            self.forms.append(self._current_form)
        if tag == "input" and attrs_dict.get("type") == "checkbox" and self._current_form is not None:
            self._current_form["checkboxes"] += 1
        if tag == "a":
            self._current_href = attrs_dict.get("href", "")
            self._in_link_text = True
        cls_and_id = " ".join([attrs_dict.get("class", ""), attrs_dict.get("id", "")]).lower()
        if any(kw in cls_and_id for kw in ["cookie", "consent", "gdpr"]):
            self.cookie_banner_hits += 1

    def handle_endtag(self, tag):
        if tag == "form":
            self._current_form = None
        if tag == "a":
            self._in_link_text = False
            self._current_href = None

    def handle_data(self, data):
        lowered = data.strip().lower()
        if not lowered:
            return
        if self._in_link_text and self._current_href:
            if any(kw in lowered for kw in POLICY_LINK_KEYWORDS):
                self.policy_links.append({"href": self._current_href, "text": data.strip()[:80]})
                if self._current_form is not None:
                    self._current_form["has_policy_link_nearby"] = True
        if any(kw in lowered for kw in COOKIE_BANNER_KEYWORDS):
            self.cookie_banner_hits += 1


def fetch(url, timeout=15):
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 (compliance-audit-bot)"})
    with urllib.request.urlopen(req, timeout=timeout) as resp:
        headers = dict(resp.headers.items())
        body = resp.read().decode("utf-8", errors="replace")
        return headers, body, resp.status


def check_security_headers(headers):
    lower_headers = {k.lower(): v for k, v in headers.items()}
    results = {}
    results["https"] = None  # заполняется вызывающим кодом по факту успешного https-запроса
    results["hsts"] = "strict-transport-security" in lower_headers
    results["csp"] = "content-security-policy" in lower_headers
    set_cookie = lower_headers.get("set-cookie", "")
    results["cookie_secure_attr"] = "secure" in set_cookie.lower() if set_cookie else None
    results["cookie_httponly_attr"] = "httponly" in set_cookie.lower() if set_cookie else None
    results["cookie_samesite_attr"] = "samesite" in set_cookie.lower() if set_cookie else None
    return results


def audit(url):
    if not url.startswith("http"):
        url = "https://" + url

    findings = {"url": url, "reachable": False}

    try:
        headers, body, status = fetch(url)
        findings["reachable"] = True
        findings["http_status"] = status
        findings["security_headers"] = check_security_headers(headers)
        findings["security_headers"]["https"] = url.startswith("https://")

        parser = SiteAuditParser()
        parser.feed(body)

        findings["cookie_banner_signal"] = parser.cookie_banner_hits > 0
        findings["cookie_banner_signal_strength"] = parser.cookie_banner_hits
        findings["policy_links_found"] = parser.policy_links
        findings["forms"] = parser.forms
        findings["forms_without_checkbox"] = [
            f for f in parser.forms if f["checkboxes"] == 0
        ]
        findings["forms_without_nearby_policy_link"] = [
            f for f in parser.forms if not f["has_policy_link_nearby"]
        ]

    except urllib.error.URLError as e:
        findings["error"] = str(e)
    except Exception as e:  # noqa: BLE001 — сознательно широкий catch для CLI-инструмента аудита
        findings["error"] = f"Unexpected error: {e}"

    return findings


def print_human_readable(findings):
    print(f"Аудит: {findings['url']}")
    if not findings.get("reachable"):
        print(f"  ❌ Сайт недоступен: {findings.get('error', 'unknown error')}")
        return

    sh = findings["security_headers"]
    print("\n== Технические заголовки безопасности ==")
    print(f"  HTTPS:      {'✅' if sh['https'] else '❌'}")
    print(f"  HSTS:       {'✅' if sh['hsts'] else '❌'}")
    print(f"  CSP:        {'✅' if sh['csp'] else '❌'}")
    if sh["cookie_secure_attr"] is not None:
        print(f"  Cookie Secure:   {'✅' if sh['cookie_secure_attr'] else '❌'}")
        print(f"  Cookie HttpOnly: {'✅' if sh['cookie_httponly_attr'] else '❌'}")
        print(f"  Cookie SameSite: {'✅' if sh['cookie_samesite_attr'] else '❌'}")

    print("\n== Cookie-баннер (эвристика, не 100% надёжна — проверь визуально) ==")
    print(f"  Сигналы cookie/consent-разметки на странице: {findings['cookie_banner_signal_strength']}")
    print("  ⚠️ Скрипт НЕ проверяет момент срабатывания тегов аналитики/рекламы (до/после согласия) —"
          " это самая частая причина реальных штрафов (см. ../references/case-law.md), но требует"
          " ручной проверки через DevTools/сетевые запросы.")

    print("\n== Ссылки на политику/оферту, найденные на странице ==")
    if findings["policy_links_found"]:
        for link in findings["policy_links_found"]:
            print(f"  - \"{link['text']}\" → {link['href']}")
    else:
        print("  ❌ Не найдено ссылок на политику/оферту с распознанным текстом на этой странице"
              " (проверь другие страницы — эта проверка смотрит только одну переданную страницу).")

    print(f"\n== Формы на странице: {len(findings['forms'])} ==")
    if findings["forms_without_checkbox"]:
        print(f"  ⚠️ Форм без чекбокса: {len(findings['forms_without_checkbox'])} — проверь, требуется ли"
              " согласие для каждой из них (см. ../references/audit-checklist.md, раздел «Формы»)")
    if findings["forms_without_nearby_policy_link"]:
        print(f"  ⚠️ Форм без ссылки на политику рядом: {len(findings['forms_without_nearby_policy_link'])}")

    print("\n⚠️ Это только техническая часть аудита. Юридическое содержание документов (актуальность,"
          " полнота, соответствие реальным процессам) проверяется вручную по чек-листу в"
          " ../references/audit-checklist.md.")


if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("Usage: python site_scanner.py <url> [--json]")
        sys.exit(1)

    target_url = sys.argv[1]
    as_json = "--json" in sys.argv[2:]

    result = audit(target_url)

    if as_json:
        print(json.dumps(result, ensure_ascii=False, indent=2))
    else:
        print_human_readable(result)
