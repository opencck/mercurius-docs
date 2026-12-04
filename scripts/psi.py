# spec: BRIEF §7 (SEO) — PageSpeed Insights по ключевым страницам, телефон и компьютер.
# set -a; . ./.env.local; set +a; python3 scripts/psi.py   (ключ GOOGLE_API_KEY — только в .env.local, вне git)
import json, os, urllib.request, urllib.parse, concurrent.futures as cf
KEY=os.environ['GOOGLE_API_KEY']; B='https://mercurius.opencck.org'
paths=['/en','/ru','/zh-cn','/ru/compare/agents','/ru/agent/agent-loop','/en/getting-started/installation']
OUT=os.environ.get('PSI_OUT','/tmp/mercurius-psi')
os.makedirs(OUT,exist_ok=True)
def run(p,s):
    q=urllib.parse.urlencode([('url',B+p),('strategy',s),('key',KEY),('locale','ru')]+[('category',c) for c in ['PERFORMANCE','ACCESSIBILITY','BEST_PRACTICES','SEO']])
    try:
        d=json.load(urllib.request.urlopen('https://www.googleapis.com/pagespeedonline/v5/runPagespeed?'+q,timeout=180))
    except Exception as e:
        return p,s,None,str(e)[:200]
    json.dump(d,open(f"{OUT}/{p.strip('/').replace('/','_')}-{s}.json",'w'))
    return p,s,d,None
jobs=[(p,s) for p in paths for s in ['mobile','desktop']]
with cf.ThreadPoolExecutor(6) as ex:
    for p,s,d,err in ex.map(lambda a: run(*a), jobs):
        if err: print(p,s,'ERROR',err); continue
        lr=d['lighthouseResult']; c={k:round(v['score']*100) for k,v in lr['categories'].items()}
        a=lr['audits']
        print(f"{p:36} {s:7} {c}  LCP {a['largest-contentful-paint']['displayValue']} CLS {a['cumulative-layout-shift']['displayValue']} TBT {a['total-blocking-time']['displayValue']}")
