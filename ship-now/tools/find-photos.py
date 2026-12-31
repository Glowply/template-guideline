"""Contact sheets of Pixabay photos, to choose from by eye.
  python -I tools/find-photos.py <out.png> "query|orientation|count" ...
"linen robe|vertical|8": orientation is all, horizontal or vertical. A number instead of words shows that one photo.
Prints id and photographer per hit: the demo file's `pixabay` and `credit`. "used" marks a photo another demo has. The API key is read from ~/.glowply/stock-keys.env and never printed."""
import sys,io,re,json,os,glob,urllib.request,urllib.parse
from concurrent.futures import ThreadPoolExecutor
from PIL import Image,ImageDraw,ImageFont
sys.stdout.reconfigure(encoding='utf8')
key=re.search(r'^PIXABAY_API_KEY=(.+)$',open(os.path.expanduser('~/.glowply/stock-keys.env'),encoding='utf8').read(),re.M).group(1).strip()
def get(u):
    return urllib.request.urlopen(urllib.request.Request(u,headers={'User-Agent':'Mozilla/5.0'}),timeout=30).read()
def search(spec):
    q,o,n=(spec.split('|')+['all','8'])[:3] if spec.count('|')<2 else spec.split('|')
    if re.fullmatch(r'\d+',q): u=urllib.parse.urlencode({'key':key,'id':q})
    else: u=urllib.parse.urlencode({'key':key,'q':q,'image_type':'photo','orientation':o or 'all','per_page':max(3,int(n)),'safesearch':'true','min_width':1200,'order':'popular'})
    try: return q,json.loads(get('https://pixabay.com/api/?'+u))['hits'][:int(n)]
    except Exception as e: return q,[]
def thumb(h):
    try: im=Image.open(io.BytesIO(get(h['webformatURL']))).convert('RGB')
    except Exception: im=Image.new('RGB',(200,200),'#888')
    im.thumbnail((210,210)); return im
out,specs=sys.argv[1],sys.argv[2:]
used=set()
for f in glob.glob(os.path.join(os.path.dirname(os.path.abspath(__file__)),'..','themes','*','demos','*.json')):
    used|={p.get('pixabay') for p in json.load(open(f,encoding='utf8')).get('photos',{}).values()}
with ThreadPoolExecutor(6) as ex:
    rows=list(ex.map(search,specs)); 
    thumbs=[list(ex.map(thumb,h)) for _,h in rows]
W=max([len(h) for _,h in rows]+[1])*218; sheet=Image.new('RGB',(W,len(rows)*252),'white'); d=ImageDraw.Draw(sheet); f=ImageFont.truetype('arial.ttf',13)
for r,((q,hits),ts) in enumerate(zip(rows,thumbs)):
    d.text((4,r*252+2),q,fill='red',font=f)
    for c,(h,t) in enumerate(zip(hits,ts)):
        sheet.paste(t,(c*218+4,r*252+20)); d.text((c*218+4,r*252+233),f"{h['id']} {h['imageWidth']}x{h['imageHeight']}"+(' USED' if h['id'] in used else ''),fill='black',font=f)
    print(q,'=>',' ; '.join(f"{h['id']} {h['user']}"+(' (used)' if h['id'] in used else '') for h in hits))
sheet.save(out)
