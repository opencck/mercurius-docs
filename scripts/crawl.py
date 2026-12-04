# spec: BRIEF §7 (SEO) — обход карты сайта: коды ответа, title/description, H1, canonical, hreflang, og:image, alt, битые ссылки.
# python3 scripts/crawl.py
import re, urllib.request, urllib.parse, collections, html, concurrent.futures as cf
B='https://mercurius.opencck.org'
def get(u):
    try:
        r=urllib.request.urlopen(urllib.request.Request(u,headers={'User-Agent':'Mozilla/5.0 audit'}),timeout=30)
        return r.status, r.read().decode('utf-8','replace')
    except urllib.error.HTTPError as e: return e.code,''
    except Exception as e: return 0,str(e)
idx=get(B+'/sitemap_index.xml')[1]
urls=[]
for sm in re.findall(r'<loc>([^<]+)</loc>',idx):
    urls+=re.findall(r'<loc>([^<]+)</loc>',get(sm)[1])
urls=sorted(set(urls)); print('sitemap urls:',len(urls))
pages={}
def fetch(u): return u,*get(u)
with cf.ThreadPoolExecutor(10) as ex:
    for u,st,body in ex.map(fetch,urls): pages[u]=(st,body)
titles=collections.defaultdict(list); descs=collections.defaultdict(list); issues=collections.defaultdict(list); links=set()
for u,(st,b) in pages.items():
    p=u.replace(B,'')
    if st!=200: issues['status'].append(f'{p} {st}'); continue
    t=html.unescape((re.search(r'<title>([^<]*)',b) or [None,''])[1]); d=html.unescape((re.search(r'<meta name="description" content="([^"]*)"',b) or [None,''])[1])
    titles[t].append(p); descs[d].append(p)
    if len(t)>65: issues['title>65'].append(f'{p} ({len(t)}): {t}')
    if not d: issues['no description'].append(p)
    elif len(d)>165: issues['desc>165'].append(f'{p} ({len(d)})')
    elif len(d)<70: issues['desc<70'].append(f'{p} ({len(d)}): {d}')
    h1=len(re.findall(r'<h1[\s>]',b))
    if h1!=1: issues['h1!=1'].append(f'{p} h1={h1}')
    if not re.search(r'<link rel="canonical"',b): issues['no canonical'].append(p)
    if len(re.findall(r'hreflang=',b))<4: issues['hreflang<4'].append(p)
    if not re.search(r'property="og:image"',b): issues['no og:image'].append(p)
    for img in re.findall(r'<img\b[^>]*>',b):
        if not re.search(r'\balt=',img): issues['img no alt'].append(f'{p}: {img[:80]}')
    for h in re.findall(r'href="(/[^"#?]*)"',b):
        if not h.startswith(('/_nuxt','/_ipx','/__')) and not re.search(r'\.(css|js|png|ico|webp|jpg|webmanifest|xml|txt|md)$',h): links.add(h)
for t,ps in titles.items():
    if len(ps)>1: issues['duplicate title'].append(f'"{t}" ×{len(ps)}: {", ".join(ps[:4])}')
for d,ps in descs.items():
    if d and len(ps)>1: issues['duplicate description'].append(f'×{len(ps)}: {", ".join(ps[:4])}')
broken=[]
with cf.ThreadPoolExecutor(10) as ex:
    for h,(st,_) in zip(sorted(links), ex.map(lambda h: get(B+h), sorted(links))):
        if st not in (200,): broken.append(f'{h} {st}')
issues['broken internal links']=broken
for k,v in issues.items():
    print(f'\n## {k}: {len(v)}')
    for x in v[:12]: print('  ',x)
