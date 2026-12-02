#!/usr/bin/env python3
"""
Подстановка данных профиля проекта в шаблон документа из ../templates/.

Не является "умным" генератором — просто заменяет {{placeholder}} на значения из JSON-профиля и
предупреждает о незаполненных плейсхолдерах. Смысловое заполнение (какие цели обработки перечислить, как
описать бизнес-процесс) — задача агента, использующего этот скилл, не этого скрипта: см. SKILL.md, раздел
«Порядок работы: сначала пойми проект, потом действуй».

Повторяющиеся блоки (например, "## 4.{{n}}. Цель: ..." в privacy-policy-russia.md — по одному на каждую
цель обработки) этот скрипт не размножает автоматически: подготовь profile так, чтобы такие блоки уже были
продублированы в самом шаблоне перед вызовом скрипта (агент делает это на этапе интервью с пользователем,
когда известно фактическое количество целей обработки).

Usage:
    python generate_document.py --template ../templates/privacy-policy-russia.md --profile profile.json --out output.md
    python generate_document.py --template ../templates/consent-russia.md --profile profile.json  # вывод в stdout
"""
import argparse
import json
import re
import sys


PLACEHOLDER_RE = re.compile(r"\{\{([a-zA-Z0-9_]+)\}\}")


def load_profile(path):
    with open(path, "r", encoding="utf-8") as f:
        return json.load(f)


def render(template_text, profile):
    def replace(match):
        key = match.group(1)
        if key in profile:
            return str(profile[key])
        return match.group(0)  # оставить как есть, если не найдено — отследим ниже

    return PLACEHOLDER_RE.sub(replace, template_text)


def find_unfilled(rendered_text):
    return sorted(set(PLACEHOLDER_RE.findall(rendered_text)))


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("--template", required=True, help="Путь к файлу шаблона в ../templates/")
    parser.add_argument("--profile", required=True, help="Путь к JSON-файлу с данными профиля проекта")
    parser.add_argument("--out", help="Куда сохранить результат (по умолчанию — stdout)")
    args = parser.parse_args()

    with open(args.template, "r", encoding="utf-8") as f:
        template_text = f.read()

    profile = load_profile(args.profile)
    rendered = render(template_text, profile)
    unfilled = find_unfilled(rendered)

    if unfilled:
        sys.stderr.write(
            "⚠️ Незаполненные плейсхолдеры (документ НЕ готов к выдаче пользователю, пока они остаются):\n"
        )
        for ph in unfilled:
            sys.stderr.write(f"  - {{{{{ph}}}}}\n")
        sys.stderr.write(
            "Заполни их в profile.json данными из интервью с пользователем — не подставляй значения"
            " по умолчанию и не выдумывай данные проекта.\n\n"
        )

    if args.out:
        with open(args.out, "w", encoding="utf-8") as f:
            f.write(rendered)
        print(f"Сохранено в {args.out}" + (f" ({len(unfilled)} незаполненных плейсхолдеров)" if unfilled else ""))
    else:
        print(rendered)

    if unfilled:
        sys.exit(2)  # ненулевой код — сигнал вызывающему агенту, что документ требует доработки


if __name__ == "__main__":
    main()
