s=open('index.html').read()
css='''
  /* ===== 시안: 매물 검색 (구역1) ===== */
  #z1 { height:auto; min-height:100vh; min-height:100dvh; color:#0f1b2d; padding:132px clamp(18px,4.5vw,76px) 96px; }
  .ls { max-width:1240px; margin:0 auto; }
  .ls-top { display:flex; justify-content:space-between; align-items:flex-end; gap:24px; flex-wrap:wrap; }
  .ls-eye { font-size:13px; font-weight:600; letter-spacing:.16em; color:#9a7a2e; }
  .ls-h { margin-top:12px; font-family:"Playfair Display","Noto Serif KR","Nanum Myeongjo","AppleMyungjo",serif; font-weight:500; font-size:clamp(26px,3vw,42px); line-height:1.3; }
  .ls-h span { display:block; overflow:hidden; }
  .ls-h i { display:block; font-style:normal; translate:0 105%; transition:translate .9s cubic-bezier(.2,.7,.2,1); }
  .ls-h span+span i { transition-delay:.12s; }
  .in .ls-h i { translate:0 0; }
  .ls-sub { flex-basis:100%; margin-top:-10px; line-height:1.8; font-size:clamp(15px,1.4vw,18px); color:#4a5568; word-break:keep-all; }
  .ls-tabs { margin-top:44px; display:flex; gap:30px; border-bottom:1px solid #d9dad6; }
  .ls-tabs button { font:inherit; font-size:15px; font-weight:500; color:#8a8f98; background:none; border:0; border-bottom:2px solid transparent; margin-bottom:-1px; padding:0 0 14px; cursor:pointer; }
  .ls-tabs button[aria-pressed="true"] { color:#0f1b2d; border-bottom-color:#0f1b2d; }
  .ls-body { margin-top:36px; display:grid; grid-template-columns:1fr 1fr; gap:clamp(24px,4vw,64px); align-items:start; }
  .ls-photo { position:sticky; top:112px; aspect-ratio:4/5; max-height:calc(100vh - 150px); width:100%; overflow:hidden; background:#e9e8e4; clip-path:inset(100% 0 0 0); transition:clip-path 1.1s cubic-bezier(.7,0,.2,1); }
  .in .ls-photo { clip-path:inset(0); }
  .ls-photo div { position:absolute; inset:0; background-size:cover; opacity:0; scale:1.08; transition:opacity .6s, scale 1.2s; }
  .ls-photo div.on { opacity:1; scale:1; }
  .ls-photo em { position:absolute; left:14px; bottom:12px; font-style:normal; font-size:12px; color:#fff; background:rgba(9,27,60,.7); padding:5px 10px; }
  .row { display:grid; grid-template-columns:1fr auto; gap:6px 18px; padding:24px 4px; border-bottom:1px solid #d9dad6; opacity:0; translate:0 36px; transition:opacity .7s, translate .7s cubic-bezier(.2,.7,.2,1), padding .3s; cursor:pointer; }
  .row:first-child { border-top:1px solid #0f1b2d; }
  .row.in { opacity:1; translate:0 0; }
  .row[hidden] { display:none; }
  .row:hover, .row.sel { padding-left:16px; }
  .row small { grid-column:1/-1; font-size:12px; font-weight:600; letter-spacing:.08em; color:#9a7a2e; }
  .row h3 { font-size:clamp(17px,1.6vw,22px); font-weight:600; word-break:keep-all; }
  .row b { font-size:clamp(14px,1.2vw,17px); font-weight:600; text-align:right; }
  .row p { grid-column:1/-1; font-size:14px; color:#6b7280; }
  .ls-more { margin-top:32px; display:flex; justify-content:space-between; align-items:center; width:100%; padding:20px 24px; background:#0f2f66; color:#fff; font-weight:500; }
  .ls-note { margin-top:12px; font-size:12px; color:#8a8f98; }
  body.on-light .nav { background:rgba(255,255,255,.94); }
  @media (max-width:860px){ .ls-body { grid-template-columns:1fr; } .ls-photo { position:relative; top:0; aspect-ratio:4/3; } }
  @media (prefers-reduced-motion:reduce){ .ls-h i, .ls-photo, .row { transition:none; opacity:1; translate:0 0; clip-path:none; } }
</style>'''
rows=[('shop','상가 · 임대','지족역 대로변 1층 상가','전용 ○○㎡ · 1층 · 주차 가능','보증금 ○,○○○ / 월 ○○○','bg-building.jpg','30% 90%'),
      ('shop','빌딩 · 매매','은구비로 근린생활 빌딩','대지 ○○○㎡ · 지상 ○층 · 승강기','매매 ○○억','bg-building.jpg','62% 30%'),
      ('shop','상가 · 임대','대형 매장 임대 자리','전용 ○○○㎡ · 1~2층 · 층고 ○m','보증금 · 월세 협의','lobby.jpg','50% 50%'),
      ('apt','아파트 · 매매','열매마을 ○단지','전용 84㎡ · ○층 · 남향','매매 ○억 ○,○○○','lobby.jpg','80% 60%'),
      ('apt','아파트 · 전세','노은동 ○○아파트','전용 59㎡ · ○층 · 즉시 입주','전세 ○억 ○,○○○','lobby.jpg','20% 60%'),
      ('land','토지 · 매매','유성구 근린생활 용지','○○○㎡ · ○○지역 · 도로 접함','매매 ○○억','bg-building.jpg','85% 75%')]
for n in range(4,13):
    kind, deal = [('상가','임대'),('빌딩','매매'),('상가','매매')][n%3]
    rows.append(('shop',f'{kind} · {deal}',f'예시 {kind} 매물 {n}','전용 ○○㎡ · ○층','보증금 ○,○○○ / 월 ○○○' if deal=='임대' else '매매 ○○억','bg-building.jpg','50% 60%'))
for n in (3,4):
    rows.append(('apt','아파트 · 월세',f'예시 아파트 매물 {n}','전용 ○○㎡ · ○층','보증금 ○,○○○ / 월 ○○','lobby.jpg','50% 50%'))
rows.append(('land','토지 · 매매','예시 토지 매물 2','○○○㎡','매매 ○○억','bg-building.jpg','50% 80%'))
listing_rows=list(rows)
r=''.join(f'''
          <article class="row" data-cat="{c}" data-i="{i}"><small>{k}</small><h3>{t}</h3><b>{price}</b><p>{d}</p></article>''' for i,(c,k,t,d,price,img,pos) in enumerate(rows))
ph=''.join(f'''<div data-i="{i}" style="background-image:url(assets/{img});background-position:{pos}"></div>''' for i,(*_,img,pos) in enumerate(rows))
z1=f'''<section class="zone" id="z1">
    <div class="ls">
      <div class="ls-top">
        <div><p class="ls-eye">매물 검색</p><h2 class="ls-h"><span><i>지금 나와 있는</i></span><span><i>매물</i></span></h2></div>
        <p class="ls-sub">상가와 빌딩, 토지, 아파트까지. 원하는 조건이 없으면 말씀해 주세요. 직접 찾아 드립니다.</p>
      </div>
      <div class="ls-tabs"><button type="button" data-tab="shop" aria-pressed="true">상가 · 빌딩</button><button type="button" data-tab="apt" aria-pressed="false">아파트</button><button type="button" data-tab="land" aria-pressed="false">토지</button></div>
      <div class="ls-body">
        <div class="ls-photo">{ph}<em>예시 이미지</em></div>
        <div>{r}
          <a class="ls-more" href="#z1">전체 매물 지도에서 보기<span>→</span></a>
          <p class="ls-note">예시 매물입니다. 실제 정보가 아닙니다.</p>
        </div>
      </div>
    </div>
  </section>'''
js='''<script>
  // 매물 검색 시안: 스크롤하면 나타나고, 벗어나면 되돌려서 다시 재생
  (() => {
    const z1 = document.getElementById('z1'), rows = [...z1.querySelectorAll('.row')], pics = [...z1.querySelectorAll('.ls-photo div')];
    const pick = row => { rows.forEach(r => r.classList.toggle('sel', r === row)); pics.forEach(p => p.classList.toggle('on', p.dataset.i === row.dataset.i)); };
    const names = { shop:'상가·빌딩', apt:'아파트', land:'토지' }, more = z1.querySelector('.ls-more');
    const show = cat => { const list = rows.filter(r => r.dataset.cat === cat); rows.forEach(r => r.hidden = !list.slice(0, 3).includes(r)); more.href = 'draft-all.html?cat=' + cat; more.firstChild.textContent = names[cat] + ' 매물 ' + list.length + '건 전체 보기'; rows.filter(r => !r.hidden).forEach((r, n) => r.style.transitionDelay = n * .1 + 's'); pick(rows.find(r => !r.hidden)); };
    z1.querySelectorAll('[data-tab]').forEach(b => b.onclick = () => {
      z1.querySelectorAll('[data-tab]').forEach(x => x.setAttribute('aria-pressed', x === b));
      rows.forEach(r => r.classList.remove('in')); show(b.dataset.tab);
      requestAnimationFrame(() => requestAnimationFrame(() => rows.forEach(r => r.classList.add('in'))));
    });
    rows.forEach(r => { r.onmouseenter = () => pick(r); r.onclick = () => location.href = 'draft-detail.html?id=' + r.dataset.i; });
    new IntersectionObserver(([e]) => { z1.classList.toggle('in', e.isIntersecting); rows.forEach(r => r.classList.toggle('in', e.isIntersecting)); }, { rootMargin:'0px 0px -30% 0px' }).observe(z1);
    show('shop');
  })();
</script>
</body>'''
for a,b in [('</style>',css),('<section class="zone" id="z1"></section>',z1),('</body>',js)]:
    assert s.count(a)==1,a
    s=s.replace(a,b)
open('draft-listings.html','w').write(s)

# ---- 회사소개 · 인사이트도 같은 방식으로 ----
import re
s=open('draft-listings.html').read()
css2='''
  /* ===== 시안: 회사소개 · 인사이트 (매물 검색과 같은 결) ===== */
  #z3, #z6 { display:block; background:#fff; padding:132px clamp(18px,4.5vw,76px) 96px; }
  #z3 .wrap, #z6 .wrap { max-width:1240px; }
  #z2 .sec-h, #z3 .sec-h, #z5 .sec-h, #z6 .sec-h { font-size:clamp(26px,3vw,42px); line-height:1.3; margin-top:12px; }
  .sec-h span { display:block; overflow:hidden; }
  .sec-h i { display:block; font-style:normal; translate:0 105%; transition:translate .9s cubic-bezier(.2,.7,.2,1); }
  .sec-h span+span i { transition-delay:.12s; }
  .in .sec-h i { translate:0 0; }
  .head { display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:24px; }
  .head .lead { max-width:360px; margin:0; font-size:15px; }
  #z3 .about { display:grid; grid-template-columns:1fr 1fr; align-items:start; margin:48px auto 0; }
  #z3 figure { clip-path:inset(100% 0 0 0); transition:clip-path 1.1s cubic-bezier(.7,0,.2,1); }
  #z3.in figure { clip-path:inset(0); }
  #z3 .duty { margin-top:0; }
  #z3 .duty div { padding:24px 4px; }
  #z3 .duty { border-top:1px solid #0f1b2d; }
  #z3 .info { margin-top:0; gap:0; border-top:1px solid #0f1b2d; }
  #z3 .info dt, #z3 .info dd { padding:12px 4px; border-bottom:1px solid #d9dad6; }
  .rv { opacity:0; translate:0 36px; transition:opacity .7s var(--d,0s), translate .7s cubic-bezier(.2,.7,.2,1) var(--d,0s), padding .3s; }
  .in .rv { opacity:1; translate:0 0; }
  #z6 .posts { display:block; margin-top:48px; border-top:1px solid #0f1b2d; }
  #z6 .post { display:grid; grid-template-columns:110px 1fr 1fr auto; gap:20px; align-items:baseline; background:none; border:0; border-bottom:1px solid #d9dad6; padding:34px 4px; }
  #z6 .post:hover { padding-left:16px; }
  #z6 .post h3, #z6 .post p, #z6 .post em { margin:0; }
  #z6 .post h3 { font-size:clamp(18px,1.8vw,24px); }
  @media (max-width:860px){ #z3 .about { grid-template-columns:1fr; } #z6 .post { grid-template-columns:1fr; gap:8px; } }
  @media (prefers-reduced-motion:reduce){ .sec-h i, #z3 figure, .rv { transition:none; opacity:1; translate:0 0; clip-path:none; } }
</style>'''
def lines(a,b): return f'<h2 class="sec-h"><span><i>{a}</i></span><span><i>{b}</i></span></h2>'
z3=re.search(r'<section class="zone" id="z3">.*?</section>',s,re.S).group(0)
lead=re.search(r'<p class="lead">.*?</p>',z3).group(0)
duty=re.search(r'<div class="duty">.*?</div>\s*</div>',z3,re.S).group(0)
info=re.search(r'<dl class="info">.*?</dl>',z3,re.S).group(0)
fig=re.search(r'<figure>.*?</figure>',z3,re.S).group(0)
n=[0]
def rv(m):
    n[0]+=1; return f'<div class="rv" style="--d:{.2+n[0]*.1:.1f}s"><b>'
duty=re.sub(r'<div><b>',rv,duty)
info=info.replace('<dl class="info">','<dl class="info rv" style="--d:.5s">')
new3=f'''<section class="zone" id="z3">
    <div class="wrap">
      <div class="head"><div><p class="eyebrow">회사소개</p>{lines("지족동에서","부동산 거래의 모든 것")}</div>{lead}</div>
      <div class="about">{duty}{info}</div>
    </div>
  </section>'''
s=s.replace(z3,new3)
z6=re.search(r'<section class="zone" id="z6">.*?</section>',s,re.S).group(0)
new6=re.sub(r'<h2 class="sec-h">.*?</h2>',lines("계약 전에","알아두면 좋은 것"),z6)
k=[0]
def post(m):
    k[0]+=1; return f'<article class="post rv" style="--d:{.2+k[0]*.12:.2f}s">'
new6=re.sub(r'<article class="post">',post,new6)
s=s.replace(z6,new6)
js2='''<script>
  // 회사소개 · 인사이트: 보이면 나타나고, 벗어나면 되돌려서 다시 재생
  document.querySelectorAll('#z3, #z6').forEach(z => new IntersectionObserver(([e]) => z.classList.toggle('in', e.isIntersecting), { rootMargin:'0px 0px -30% 0px' }).observe(z));
</script>
</body>'''
s=s.replace('</style>',css2).replace('</body>',js2)
open('draft-listings.html','w').write(s)

# ---- 계약실적 ----
s=open('draft-listings.html').read()
css5='''
  /* ===== 시안: 계약실적 ===== */
  #z5 { height:auto; min-height:100vh; min-height:100dvh; background:#0b1f45; color:#fff; padding:132px clamp(18px,4.5vw,76px) 96px; }
  #z5 .wrap { max-width:1240px; }
  #z5 .eyebrow { color:#f1dcae; }
  #z5 .lead { color:rgba(255,255,255,.72); }
  .nums { margin-top:48px; display:grid; grid-template-columns:repeat(3,1fr); border-top:1px solid rgba(255,255,255,.7); border-bottom:1px solid rgba(255,255,255,.2); }
  .nums div { padding:28px 4px; }
  .nums b { display:block; font-family:"Playfair Display","Noto Serif KR",serif; font-weight:500; font-size:clamp(30px,4vw,56px); color:#f1dcae; }
  .nums span { font-size:14px; color:rgba(255,255,255,.72); }
  .deals { margin-top:44px; border-top:1px solid rgba(255,255,255,.7); }
  .deal { display:grid; grid-template-columns:110px 1fr 1fr auto; gap:20px; align-items:baseline; padding:24px 4px; border-bottom:1px solid rgba(255,255,255,.2); }
  .deal:hover { padding-left:16px; }
  .deal small { font-size:13px; color:#f1dcae; }
  .deal h3 { font-size:clamp(17px,1.6vw,22px); font-weight:600; }
  .deal p { font-size:14px; color:rgba(255,255,255,.72); }
  .deal em { font-style:normal; font-size:13px; border:1px solid rgba(255,255,255,.45); padding:4px 12px; }
  #z5 .note { margin-top:14px; font-size:12px; color:rgba(255,255,255,.55); }
  @media (max-width:860px){ .nums { grid-template-columns:1fr; } .deal { grid-template-columns:1fr auto; gap:6px 14px; } .deal small, .deal p { grid-column:1/-1; } }
</style>'''
deals=[('빌딩','근린생활 빌딩 매각','유성구 ○○동 · 지상 ○층','매매'),('상가','대형 매장 임대','대전 ○○구 · 전용 ○○○㎡','임대'),('상가','대로변 1층 상가 임대','지족동 · 전용 ○○㎡','임대'),('토지','근린생활 용지 매매','유성구 ○○동 · ○○○㎡','매매'),('아파트','열매마을 아파트 매매','지족동 · 전용 84㎡','매매')]
rows=''.join(f'''
        <article class="deal rv" style="--d:{.35+i*.1:.2f}s"><small>{k}</small><h3>{t}</h3><p>{d}</p><em>{ty}</em></article>''' for i,(k,t,d,ty) in enumerate(deals))
nums=''.join(f'''<div class="rv" style="--d:{.2+i*.12:.2f}s"><b>{v}</b><span>{l}</span></div>''' for i,(v,l) in enumerate([('○○년','중개 경력'),('○○○건','누적 계약'),('○○건','빌딩 · 대형 임대')]))
z5=f'''<section class="zone" id="z5">
    <div class="wrap">
      <div class="head"><div><p class="eyebrow">계약실적</p><h2 class="sec-h"><span><i>믿고 맡겨 주신</i></span><span><i>거래들</i></span></h2></div><p class="lead">빌딩 매각부터 대형 임대, 아파트까지. 거래 당사자의 정보는 공개하지 않습니다.</p></div>
      <div class="nums">{nums}</div>
      <div class="deals">{rows}
      </div>
      <p class="note">예시 화면입니다. 실제 실적과 숫자는 확인 후 입력합니다.</p>
    </div>
  </section>'''
assert s.count('<section class="zone" id="z5"></section>')==1
s=s.replace('<section class="zone" id="z5"></section>',z5).replace('</style>',css5).replace("querySelectorAll('#z3, #z6')","querySelectorAll('#z3, #z5, #z6')")
# 어두운 구역에서는 메뉴를 흰 글씨로
s=s.replace("document.body.classList.toggle('on-light', zoneAt(44).id !== 'z4');","document.body.classList.toggle('on-light', !['z4','z5'].includes(zoneAt(44).id)); document.querySelector('.nav').style.background = zoneAt(44).id === 'z5' ? 'rgba(11,31,69,.94)' : '';")
open('draft-listings.html','w').write(s)

# ---- 매물의뢰 ----
s=open('draft-listings.html').read()
css2r='''
  /* ===== 시안: 매물의뢰 (문장 빈칸 채우기) ===== */
  #z2 { height:auto; min-height:100vh; min-height:100dvh; background:#f6f5f2; color:#0f1b2d; padding:132px clamp(18px,4.5vw,76px) 96px; }
  #z2 .wrap { max-width:1240px; }
  #z2 .req { margin-top:48px; border-top:1px solid #0f1b2d; padding-top:40px; }
  .say { font-family:"Playfair Display","Noto Serif KR","Nanum Myeongjo","AppleMyungjo",serif; font-size:clamp(21px,2.6vw,36px); line-height:2.2; word-break:keep-all; }
  .say p > span { white-space:nowrap; }
  .say input, .say select { font:inherit; font-family:var(--sans); font-size:.82em; font-weight:600; color:#0f2f66; background:transparent; border:0; border-bottom:1.5px solid #0f2f66; border-radius:0; text-align:center; text-align-last:center; padding:0 6px .18em; margin:0 4px; max-width:100%; line-height:1.2; height:1.4em; }
  .say select { appearance:none; -webkit-appearance:none; cursor:pointer; padding-right:26px; background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%230f2f66' stroke-width='1.6'/%3E%3C/svg%3E") no-repeat right 6px center; }
  .say input::placeholder { color:#9aa3b2; font-weight:400; }
  .say input:focus, .say select:focus { outline:0; border-bottom-color:#9a7a2e; background-color:transparent; }
  .say input:focus::placeholder { color:transparent; }
  .say input:-webkit-autofill { -webkit-box-shadow:0 0 0 60px #f6f5f2 inset; -webkit-text-fill-color:#0f2f66; }
  .say input[type=tel] { width:11em; }
  .who { margin-top:18px; font-size:15px; font-weight:500; color:#9a7a2e; }
  .more { margin-top:22px; }
  .more summary { cursor:pointer; font-size:14px; color:#4a5568; }
  .more textarea { margin-top:12px; width:100%; max-width:720px; min-height:96px; font:inherit; font-size:15px; padding:14px; border:1px solid #d9dad6; background:#fff; resize:vertical; }
  .send { margin-top:34px; border-top:1px solid #d9dad6; padding-top:24px; display:flex; flex-wrap:wrap; gap:18px; justify-content:space-between; align-items:center; }
  .send label { font-size:14px; color:#4a5568; }
  .send button { font:inherit; font-weight:600; background:#0f2f66; color:#fff; border:0; padding:19px 26px; min-width:260px; display:flex; justify-content:space-between; gap:40px; cursor:pointer; }
  .callnow { margin-top:20px; font-size:14px; color:#4a5568; }
  .callnow a { font-weight:600; color:#0f1b2d; }
  .msg { margin-top:12px; font-size:14px; color:#9a7a2e; min-height:1.4em; }
</style>'''
def sel(name,label,opts): return f'<select name="{name}" aria-label="{label}">'+''.join(f'<option>{o}</option>' for o in opts)+'</select>'
z2=f'''<section class="zone" id="z2">
    <div class="wrap">
      <div class="head"><div><p class="eyebrow">매물의뢰</p><h2 class="sec-h"><span><i>내놓으실 매물, 찾으시는 매물을</i></span><span><i>알려 주세요</i></span></h2></div><p class="lead">빈칸만 채워 주시면 확인 후 전화드립니다.</p></div>
      <form class="req rv" style="--d:.3s">
        <div class="say">
          <p><span>저는 <input name="area" aria-label="지역" placeholder="지족동" size="9">에 있는</span> <span>{sel("kind","매물 종류",["상가","빌딩","아파트","토지","단독주택"])}<span class="josa">를</span></span></p>
          <p><span>{sel("deal","원하는 일",["팔고","임대 놓고","사고","빌리고"])} 싶습니다.</span></p>
          <p><span>제 이름은 <input name="name" aria-label="이름" placeholder="이름" size="8" required>이고,</span> <span><input name="tel" type="tel" aria-label="연락처" placeholder="010-0000-0000" size="14" required>로 연락 주세요.</span></p>
        </div>
        <p class="who">대표가 직접 상담합니다.</p>
        <details class="more"><summary>더 알려주기 (면적, 희망 가격 등)</summary><textarea name="memo" aria-label="추가 내용" placeholder="예) 1층 30평, 보증금 3,000 / 월 200 희망"></textarea></details>
        <div class="send">
          <label><input type="checkbox" required> 개인정보 수집·이용에 동의합니다</label>
          <button type="submit">상담 신청하기<span>→</span></button>
        </div>
        <p class="msg" role="status"></p>
        <p class="callnow">바로 통화: <a href="tel:0428228924">042-822-8924</a></p>
      </form>
    </div>
  </section>'''
js2r='''<script>
  // 매물의뢰 시안: 담당 안내 문구 바꾸기, 접수는 아직 연결 전
  (() => {
    const f = document.querySelector('#z2 form'), who = f.querySelector('.who');
    f.kind.onchange = () => { f.querySelector('.josa').textContent = ['빌딩','단독주택'].includes(f.kind.value) ? '을' : '를'; who.textContent = f.kind.value === '아파트' ? '아파트 전문 담당이 상담합니다.' : '대표가 직접 상담합니다.'; };
    f.onsubmit = e => { e.preventDefault(); f.querySelector('.msg').textContent = '시안 화면이라 아직 접수되지 않습니다. 042-822-8924로 전화해 주세요.'; };
  })();
</script>
</body>'''
assert s.count('<section class="zone" id="z2"></section>')==1
s=s.replace('<section class="zone" id="z2"></section>',z2).replace('</style>',css2r).replace('</body>',js2r).replace("querySelectorAll('#z3, #z5, #z6')","querySelectorAll('#z2, #z3, #z5, #z6')")
open('draft-listings.html','w').write(s)

# ---- 모든 구역 설명 문장: 매물 검색과 같은 위치·크기 ----
s=open('draft-listings.html').read()
s=s.replace('</style>', """  #z2 .head .lead, #z3 .head .lead, #z5 .head .lead { flex-basis:100%; max-width:none; margin-top:-10px; line-height:1.8; font-size:clamp(15px,1.4vw,18px); word-break:keep-all; }
</style>""")
open('draft-listings.html','w').write(s)

# ---- 매물 검색: 한 화면 안에 들어오게 ----
s=open('draft-listings.html').read()
s=s.replace('<span><i>지금 나와 있는</i></span><span><i>매물</i></span>','<span><i>지금 나와 있는 매물</i></span>')
s=s.replace('</style>','''  @media (min-width:861px){
    #z1 { padding-top:104px; padding-bottom:28px; }
    #z1 .ls-sub { margin-top:-18px; }
    #z1 .ls-tabs { margin-top:20px; }
    #z1 .ls-tabs button { padding-bottom:10px; }
    #z1 .ls-body { margin-top:20px; align-items:stretch; }
    #z1 .ls-photo { position:relative; top:0; aspect-ratio:auto; max-height:none; height:calc(100vh - 340px); height:calc(100dvh - 340px); min-height:340px; }
    #z1 .row { padding-top:clamp(10px,1.8vh,22px); padding-bottom:clamp(10px,1.8vh,22px); gap:3px 18px; }
    #z1 .ls-more { margin-top:18px; padding:14px 20px; }
    #z1 .ls-note { margin-top:8px; }
  }
</style>''')
open('draft-listings.html','w').write(s)

# ---- 나머지 구역도 한 화면 안에 ----
s=open('draft-listings.html').read()
s=s.replace('</style>','''  @media (min-width:861px){
    #z2, #z3, #z5, #z6 { padding-top:104px; padding-bottom:28px; }
    #z2 .head .lead, #z3 .head .lead, #z5 .head .lead { margin-top:-18px; }
    /* 매물의뢰 */
    #z2 .req { margin-top:clamp(14px,2.5vh,36px); padding-top:clamp(10px,2vh,32px); }
    #z2 .say { font-size:clamp(19px,min(2.6vw,3.6vh),34px); line-height:2; }
    #z2 .who { margin-top:1.2vh; }
    #z2 .more { margin-top:1.4vh; }
    #z2 .more textarea { min-height:56px; height:8vh; }
    #z2 .send { margin-top:2.2vh; padding-top:1.8vh; }
    #z2 .send button { padding:14px 22px; }
    #z2 .msg { margin-top:6px; }
    #z2 .callnow { margin-top:4px; }
    /* 계약실적 */
    #z5 .nums { margin-top:clamp(14px,2.5vh,36px); }
    #z5 .nums div { padding:clamp(8px,1.8vh,26px) 4px; }
    #z5 .nums b { font-size:clamp(26px,min(3.4vw,5vh),48px); }
    #z5 .deals { margin-top:clamp(12px,2.2vh,36px); }
    #z5 .deal { padding-top:clamp(8px,1.5vh,20px); padding-bottom:clamp(8px,1.5vh,20px); }
    #z5 .note { margin-top:8px; }
    /* 회사소개 · 인사이트 */
    #z3 .about, #z6 .posts { margin-top:clamp(20px,4vh,48px); }
    #z6 .post { padding-top:clamp(16px,3.5vh,34px); padding-bottom:clamp(16px,3.5vh,34px); }
  }
</style>''')
open('draft-listings.html','w').write(s)

# ---- 전체 매물 페이지 ----
import json
data=json.dumps([dict(id=i,cat=c,kind=k,title=t,info=d,price=pr,img=im,pos=po) for i,(c,k,t,d,pr,im,po) in enumerate(listing_rows)],ensure_ascii=False)
page="""<!DOCTYPE html>
<html lang="ko"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>전체 매물 · 지족공인중개사사무소</title>
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:"Poppins","Pretendard","Apple SD Gothic Neo","Noto Sans KR",sans-serif; color:#0f1b2d; background:#fff; height:100vh; height:100dvh; display:flex; flex-direction:column; }
  a { color:inherit; text-decoration:none; }
  header { display:flex; justify-content:space-between; align-items:center; gap:12px; padding:20px clamp(16px,3vw,44px); border-bottom:1px solid #d9dad6; }
  header b { font-size:19px; } header span { font-size:14px; color:#9a7a2e; font-weight:600; }
  .bar { display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:12px; padding:18px clamp(16px,3vw,44px) 0; border-bottom:1px solid #d9dad6; }
  .tabs { display:flex; gap:28px; }
  .tabs button { font:inherit; font-size:15px; font-weight:500; color:#8a8f98; background:none; border:0; border-bottom:2px solid transparent; padding-bottom:12px; cursor:pointer; }
  .tabs button[aria-pressed="true"] { color:#0f1b2d; border-bottom-color:#0f1b2d; }
  select { font:inherit; font-size:14px; padding:7px 10px; margin-bottom:10px; border:1px solid #d9dad6; background:#fff; }
  main { flex:1; min-height:0; display:grid; grid-template-columns:minmax(320px,460px) 1fr; }
  .list { overflow-y:auto; padding:0 clamp(16px,3vw,44px) 28px; border-right:1px solid #d9dad6; }
  .count { padding:16px 0 10px; font-size:13px; color:#6b7280; border-bottom:1px solid #0f1b2d; }
  .row { display:grid; grid-template-columns:1fr auto; gap:5px 14px; padding:18px 2px; border-bottom:1px solid #d9dad6; }
  .row small { grid-column:1/-1; font-size:12px; font-weight:600; color:#9a7a2e; }
  .row h3 { font-size:17px; } .row b { font-size:14px; text-align:right; }
  .row p { grid-column:1/-1; font-size:13px; color:#6b7280; }
  .next { margin-top:18px; width:100%; font:inherit; font-weight:600; padding:14px; border:1px solid #0f2f66; background:#fff; color:#0f2f66; cursor:pointer; }
  .map { background:#eceee9 repeating-linear-gradient(0deg,transparent 0 79px,#dfe2dc 79px 80px); display:flex; align-items:center; justify-content:center; text-align:center; line-height:1.8; font-size:14px; color:#6b7280; }
  @media (max-width:760px){ body { height:auto; } main { grid-template-columns:1fr; } .list { overflow:visible; border:0; } .map { height:260px; order:-1; } }
</style></head><body>
<header><a href="draft-listings.html#z1"><b>← 지족공인중개사</b></a><span>문의전화 042-822-8924</span></header>
<div class="bar">
  <div class="tabs"><button data-tab="shop">상가 · 빌딩</button><button data-tab="apt">아파트</button><button data-tab="land">토지</button></div>
  <select aria-label="거래 유형"><option value="">거래 유형 전체</option><option>매매</option><option>임대</option><option>월세</option></select>
</div>
<main>
  <div class="list"><p class="count"></p><div class="items"></div><button class="next" type="button">더 보기</button></div>
  <div class="map" id="map">카카오 지도 키를 넣으면 지도가 나타납니다<br>매물은 대략적인 위치(원)로 표시됩니다</div>
</main>
<script>
  const data = DATA;
  const $ = s => document.querySelector(s), tabs = [...document.querySelectorAll('[data-tab]')];
  let cat = new URLSearchParams(location.search).get('cat'), shown = 10;
  // 카카오 JavaScript 키 (사이트 도메인이 등록된 곳에서만 동작하는 공개용 키)
  const KAKAO_KEY = '';
  let map, circles = [];
  // 예시 위치: 실제 매물 좌표가 아니라 지족동 주변에 흩어 놓은 점
  const spot = d => new kakao.maps.LatLng(36.3800 + ((d.id * 37) % 11 - 5) * .0011, 127.3185 + ((d.id * 53) % 13 - 6) * .0012);
  function pins(list) {
    if (!map) return;
    circles.forEach(c => c.setMap(null));
    circles = list.map(d => {
      const c = new kakao.maps.Circle({ map, center: spot(d), radius: 70, strokeWeight: 2, strokeColor: '#0f2f66', fillColor: '#0f2f66', fillOpacity: .25 });
      kakao.maps.event.addListener(c, 'click', () => location.href = 'draft-detail.html?id=' + d.id);
      return c;
    });
    document.querySelectorAll('.items .row').forEach((row, i) => row.onmouseenter = () => {
      circles.forEach((c, n) => c.setOptions({ fillColor: n === i ? '#c9a14a' : '#0f2f66', strokeColor: n === i ? '#9a7a2e' : '#0f2f66', fillOpacity: n === i ? .55 : .25 }));
      map.panTo(spot(list[i]));
    });
  }
  if (KAKAO_KEY) {
    const tag = document.createElement('script');
    tag.src = 'https://dapi.kakao.com/v2/maps/sdk.js?autoload=false&appkey=' + KAKAO_KEY;
    tag.onload = () => kakao.maps.load(() => {
      const el = $('#map'); el.textContent = '';
      map = new kakao.maps.Map(el, { center: new kakao.maps.LatLng(36.3800, 127.3185), level: 5 });
      map.addControl(new kakao.maps.ZoomControl(), kakao.maps.ControlPosition.RIGHT);
      draw();
    });
    tag.onerror = () => $('#map').textContent = '지도를 불러오지 못했습니다. 키와 도메인 등록을 확인해 주세요.';
    document.head.appendChild(tag);
  }
  if (!tabs.some(t => t.dataset.tab === cat)) cat = 'shop';
  const draw = () => {
    const deal = $('select').value, list = data.filter(d => d.cat === cat && (!deal || d.kind.endsWith(deal)));
    tabs.forEach(t => t.setAttribute('aria-pressed', t.dataset.tab === cat));
    $('.count').textContent = list.length ? '예시 매물 ' + list.length + '건' : '조건에 맞는 매물이 없습니다. 042-822-8924로 말씀해 주세요.';
    $('.items').innerHTML = list.slice(0, shown).map(d => `<a class="row" href="draft-detail.html?id=${d.id}"><small>${d.kind}</small><h3>${d.title}</h3><b>${d.price}</b><p>${d.info}</p></a>`).join('');
    $('.next').hidden = list.length <= shown;
    pins(list.slice(0, shown));
  };
  tabs.forEach(t => t.onclick = () => { cat = t.dataset.tab; shown = 10; draw(); });
  $('select').onchange = () => { shown = 10; draw(); };
  $('.next').onclick = () => { shown += 10; draw(); };
  draw();
</script>
</body></html>
"""
open('draft-all.html','w').write(page.replace('DATA',data))

# ---- 로비 실적 숫자 (예시) ----
s=open('draft-listings.html').read()
css9='''  /* ===== 시안: 로비 실적 게이지 ===== */
  .stats { position:absolute; left:50%; top:19%; translate:-50% 0; width:min(960px,calc(100% - 36px)); display:grid; grid-template-columns:repeat(4,1fr); gap:clamp(12px,2.6vw,40px); padding:22px clamp(16px,3vw,40px) 18px; color:#fff; text-align:center; background:radial-gradient(closest-side,rgba(6,20,48,.72),rgba(6,20,48,.45) 75%,rgba(6,20,48,0)); }
  .stats b { display:block; font-family:"Playfair Display","Noto Serif KR",serif; font-weight:500; font-size:clamp(28px,min(4vw,6.5vh),56px); font-variant-numeric:tabular-nums; text-shadow:0 2px 12px rgba(6,20,48,.8); }
  .stats i { display:block; height:2px; margin:8px 0 10px; background:rgba(255,255,255,.3); }
  .stats i::after { content:""; display:block; height:100%; background:#f1dcae; width:0; }
  .stats.go i::after { width:100%; transition:width 1.8s cubic-bezier(.2,.7,.2,1); }
  .stats span { font-size:clamp(12px,1.1vw,15px); text-shadow:0 1px 8px rgba(6,20,48,.9); }
  .stats span { font-weight:600; }
  .stats p { margin-top:5px; font-size:clamp(11px,1vw,13px); color:rgba(255,255,255,.82); word-break:keep-all; text-shadow:0 1px 8px rgba(6,20,48,.9); }
  @media (max-width:700px){ .stats { grid-template-columns:repeat(2,1fr); top:14%; } }
  .stats em { grid-column:1/-1; font-style:normal; font-size:11px; color:rgba(255,255,255,.7); margin-top:-6px; }
</style>'''
js9='''<script>
  // 로비에 들어서면 숫자가 올라가고 선이 차오름. 벗어나면 되돌려서 다시 재생
  (() => {
    const inside = document.querySelector('.inside');
    const box = document.createElement('div'); box.className = 'stats';
    box.innerHTML = [[300,'건','누적 계약','상가·빌딩부터 아파트까지'],[40,'건','빌딩 · 대형 임대','건물 통매각까지 대표가 직접'],[180,'건','아파트 계약','아파트 전문 담당이 따로'],[25,'년','지족동 중개','이 동네의 시세와 상권을 압니다']]
      .map(([n,u,l,d]) => `<div><b data-n="${n}" data-u="${u}">0${u}</b><i></i><span>${l}</span><p>${d}</p></div>`).join('') + '<em>예시 숫자입니다</em>';
    inside.appendChild(box);
    const nums = [...box.querySelectorAll('b')];
    let on = false, raf;
    const run = () => {
      const t0 = performance.now();
      const step = t => { const k = Math.min((t - t0) / 1800, 1), e = 1 - Math.pow(1 - k, 3); nums.forEach(b => b.textContent = Math.round(b.dataset.n * e) + b.dataset.u); if (k < 1) raf = requestAnimationFrame(step); };
      raf = requestAnimationFrame(step);
    };
    new MutationObserver(() => {
      const o = +inside.style.opacity;
      if (!on && o > .6) { on = true; box.classList.add('go'); run(); }
      else if (on && o < .05) { on = false; box.classList.remove('go'); cancelAnimationFrame(raf); nums.forEach(b => b.textContent = '0' + b.dataset.u); }
    }).observe(inside, { attributes:true, attributeFilter:['style'] });
  })();
</script>
</body>'''
s=s.replace('</style>',css9).replace('</body>',js9)
open('draft-listings.html','w').write(s)

# ---- 비교용: 로비 연도별 막대 (예시) ----
s=open('draft-listings.html').read()
a=s.index('<script>\n  // 로비에 들어서면 숫자가 올라가고'); b=s.index('</script>',a)+len('</script>')
bars='''<script>
  // 로비에 들어서면 연도별 막대가 왼쪽부터 차오름. 벗어나면 되돌려서 다시 재생
  (() => {
    const inside = document.querySelector('.inside'), box = document.createElement('div');
    const data = [[2017,18],[2018,22],[2019,27],[2020,24],[2021,33],[2022,29],[2023,31],[2024,36],[2025,41],[2026,45]], max = 45;
    box.className = 'bars';
    box.innerHTML = '<p>연도별 계약</p><div class="cols">' + data.map(([y,n],i) => `<div style="--h:${n/max*100}%;--d:${i*.09}s"><span><b>${n}</b><i></i></span><small>${y}</small></div>`).join('') + '</div><em>예시 숫자입니다</em>';
    inside.appendChild(box);
    new MutationObserver(() => { const o = +inside.style.opacity; if (o > .6) box.classList.add('go'); else if (o < .05) box.classList.remove('go'); }).observe(inside, { attributes:true, attributeFilter:['style'] });
  })();
</script>'''
css='''  .bars { position:absolute; left:50%; top:15%; translate:-50% 0; width:min(680px,calc(100% - 36px)); padding:18px 28px 14px; color:#fff; text-align:center; background:radial-gradient(closest-side,rgba(6,20,48,.75),rgba(6,20,48,.55) 80%,rgba(6,20,48,0)); }
  .bars p { font-family:"Playfair Display","Noto Serif KR",serif; font-size:clamp(18px,2vw,26px); }
  .bars .cols { display:grid; grid-template-columns:repeat(10,1fr); margin-top:14px; }
  .bars span { position:relative; display:block; height:clamp(110px,24vh,230px); border-bottom:1px solid rgba(255,255,255,.55); }
  .bars i { position:absolute; bottom:0; left:50%; translate:-50% 0; width:min(10px,40%); height:0; background:rgba(255,255,255,.78); transition:height .9s cubic-bezier(.2,.7,.2,1) var(--d); }
  .bars b { position:absolute; left:0; right:0; bottom:calc(var(--h) + 6px); font-size:12px; font-weight:500; opacity:0; transition:opacity .4s calc(var(--d) + .6s); }
  .bars.go i { height:var(--h); } .bars.go b { opacity:1; }
  .bars .cols div:last-child i { background:#f1dcae; } .bars .cols div:last-child b { color:#f1dcae; font-size:15px; font-weight:600; }
  .bars small { display:block; margin-top:6px; font-size:11px; color:rgba(255,255,255,.75); }
  .bars em { display:block; margin-top:8px; font-style:normal; font-size:11px; color:rgba(255,255,255,.65); }
</style>'''
open('draft-bars.html','w').write((s[:a]+bars+s[b:]).replace('</style>',css))

# ---- 비교용: 로비 비중 한 줄 막대 (예시) ----
s=open('draft-listings.html').read()
a=s.index('<script>\n  // 로비에 들어서면 숫자가 올라가고'); b=s.index('</script>',a)+len('</script>')
ratio='''<script>
  // 로비에 들어서면 상가·빌딩 비중 막대가 차오름. 벗어나면 되돌려서 다시 재생
  (() => {
    const inside = document.querySelector('.inside'), box = document.createElement('div');
    box.className = 'ratio';
    box.innerHTML = '<h3>계약 10건 중 <b>7건</b>이 상가 · 빌딩입니다</h3><div class="track"><i></i></div><div class="legend"><span>상가 · 빌딩 <b class="pct">0%</b></span><span>아파트 외 30%</span></div><p>건물 통매각 · 대형 매장 임대 · 아파트는 전문 담당</p><em>예시 숫자입니다</em>';
    inside.appendChild(box);
    const pct = box.querySelector('.pct'); let on = false, t;
    new MutationObserver(() => {
      const o = +inside.style.opacity;
      if (!on && o > .6) { on = true; box.classList.add('go'); const t0 = Date.now(); t = setInterval(() => { const k = Math.min((Date.now() - t0) / 1600, 1); pct.textContent = Math.round(70 * (1 - Math.pow(1 - k, 3))) + '%'; if (k === 1) clearInterval(t); }, 30); }
      else if (on && o < .05) { on = false; box.classList.remove('go'); clearInterval(t); pct.textContent = '0%'; }
    }).observe(inside, { attributes:true, attributeFilter:['style'] });
  })();
</script>'''
css='''  .ratio { position:absolute; left:50%; top:19%; translate:-50% 0; width:min(720px,calc(100% - 36px)); padding:26px 36px 18px; color:#fff; text-align:center; background:radial-gradient(closest-side,rgba(6,20,48,.78),rgba(6,20,48,.58) 80%,rgba(6,20,48,0)); }
  .ratio h3 { font-family:"Playfair Display","Noto Serif KR",serif; font-weight:500; font-size:clamp(20px,min(2.8vw,4.4vh),38px); word-break:keep-all; }
  .ratio h3 b { font-weight:600; color:#f1dcae; }
  .ratio .track { margin-top:22px; height:8px; background:rgba(255,255,255,.28); }
  .ratio .track i { display:block; height:100%; width:0; background:#f1dcae; }
  .ratio.go .track i { width:70%; transition:width 1.6s cubic-bezier(.2,.7,.2,1); }
  .ratio .legend { display:flex; justify-content:space-between; margin-top:10px; font-size:14px; }
  .ratio .legend span:last-child { color:rgba(255,255,255,.7); }
  .ratio .pct { color:#f1dcae; font-variant-numeric:tabular-nums; }
  .ratio p { margin-top:18px; font-size:clamp(13px,1.2vw,16px); word-break:keep-all; }
  .ratio em { display:block; margin-top:8px; font-style:normal; font-size:11px; color:rgba(255,255,255,.65); }
</style>'''
open('draft-ratio.html','w').write((s[:a]+ratio+s[b:]).replace('</style>',css))

# ---- 매물 상세 페이지 ----
detail="""<!DOCTYPE html>
<html lang="ko"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>매물 상세 · 지족공인중개사사무소</title>
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:"Poppins","Pretendard","Apple SD Gothic Neo","Noto Sans KR",sans-serif; color:#0f1b2d; background:#fff; }
  a { color:inherit; text-decoration:none; }
  header { display:flex; justify-content:space-between; gap:12px; padding:20px clamp(16px,4vw,56px); border-bottom:1px solid #d9dad6; }
  header b { font-size:19px; } header span { font-size:14px; color:#9a7a2e; font-weight:600; }
  main { max-width:1240px; margin:0 auto; padding:28px clamp(16px,4vw,56px) 72px; display:grid; grid-template-columns:minmax(0,1.6fr) minmax(0,1fr); gap:clamp(24px,4vw,56px); align-items:start; }
  .big { aspect-ratio:16/10; background-size:cover; position:relative; }
  .big em { position:absolute; left:12px; bottom:12px; font-style:normal; font-size:12px; color:#fff; background:rgba(9,27,60,.7); padding:5px 10px; }
  .thumbs { margin-top:8px; display:grid; grid-template-columns:repeat(4,1fr); gap:8px; }
  .thumbs button { aspect-ratio:4/3; border:0; background-size:cover; cursor:pointer; opacity:.55; }
  .thumbs button.on { opacity:1; outline:2px solid #0f2f66; }
  h2 { margin:40px 0 0; font-size:17px; padding-bottom:12px; border-bottom:1px solid #0f1b2d; }
  .spec { display:grid; grid-template-columns:repeat(2,110px 1fr); font-size:14px; }
  .spec dt, .spec dd { padding:13px 4px; border-bottom:1px solid #d9dad6; } .spec dt { color:#8a8f98; }
  .text { margin-top:16px; line-height:1.9; color:#4a5568; font-size:15px; word-break:keep-all; }
  .map { margin-top:16px; height:260px; background:#eceee9; display:flex; align-items:center; justify-content:center; font-size:14px; color:#6b7280; text-align:center; line-height:1.8; }
  .who { border-top:1px solid #d9dad6; padding-top:18px; }
  aside { position:sticky; top:24px; border-top:1px solid #0f1b2d; padding-top:22px; }
  .kind { font-size:13px; font-weight:600; color:#9a7a2e; }
  h1 { margin-top:8px; font-family:"Playfair Display","Noto Serif KR","AppleMyungjo",serif; font-weight:500; font-size:clamp(24px,2.6vw,34px); line-height:1.4; word-break:keep-all; }
  .price { margin-top:14px; font-size:24px; font-weight:600; }
  .who { margin-top:24px; font-size:14px; color:#4a5568; }
  .ask { display:flex; justify-content:space-between; margin-top:14px; padding:17px 20px; background:#0f2f66; color:#fff; font-weight:600; }
  .call { margin-top:16px; font-size:14px; color:#6b7280; } .call a { font-weight:600; color:#0f1b2d; }
  footer { max-width:1240px; margin:0 auto; padding:24px clamp(16px,4vw,56px) 40px; border-top:1px solid #d9dad6; }
  .office { font-size:13px; line-height:1.9; color:#6b7280; }
  .note { margin-top:14px; font-size:12px; color:#8a8f98; }
  @media (max-width:860px){ main { grid-template-columns:1fr; } aside { position:static; order:-1; } .spec { grid-template-columns:110px 1fr; } }
</style></head><body>
<header><a href="draft-all.html" class="back"><b>← 매물 목록</b></a><span>문의전화 042-822-8924</span></header>
<main>
  <div>
    <div class="big"><em>예시 이미지</em></div>
    <div class="thumbs"></div>
    <h2>매물 정보</h2><dl class="spec"></dl>
    <h2>상세 설명</h2><p class="text">이곳에는 담당자가 쓴 매물 설명이 들어갑니다. 위치의 장점, 주변 상권이나 학군, 현재 임차 현황, 협의 가능한 조건 등을 적습니다.</p>
    <h2>위치</h2><div class="map">네이버 지도 자리 (연결 전)<br>대략적인 위치로 표시됩니다</div>
  </div>
  <aside>
    <p class="kind"></p><h1></h1><p class="price"></p>
    <p class="who"></p>
    <a class="ask" href="draft-contact.html">상담 남기기<span>→</span></a>
    <p class="call">전화 상담 <a href="tel:0428228924">042-822-8924</a></p>
  </aside>
</main>
<footer>
    <div class="office">지족공인중개사사무소 · 대표 조익현<br>대전 유성구 은구비로 31 상가동 103호<br>042-822-8924 · 010-9860-6256<br>중개사무소 등록번호 (확인 후 입력)</div>
    <p class="note">예시 매물입니다. 실제 정보가 아닙니다.</p>
</footer>
<script>
  const data = DATA, $ = s => document.querySelector(s);
  const d = data[+new URLSearchParams(location.search).get('id')] || data[0];
  const [cat, deal] = d.kind.split(' · ');
  $('.kind').textContent = d.kind; $('h1').textContent = d.title; $('.price').textContent = d.price;
  $('.who').textContent = d.cat === 'apt' ? '담당 · 아파트 전문 담당' : '담당 · 대표 조익현';
  $('.back').href = 'draft-all.html?cat=' + d.cat;
  $('.ask').href = 'draft-contact.html?id=' + d.id;
  const rows = d.cat === 'land'
    ? [['소재지','대전 유성구 ○○동'],['거래 형태',deal],['가격',d.price],['면적','○○○㎡'],['지목','○○'],['용도지역','○○지역']]
    : [['소재지','대전 유성구 ○○동'],['거래 형태',deal],['가격',d.price],['종류',cat],['전용면적','○○㎡'],['해당층 / 총층','○층 / ○층'],['방 / 욕실','○ / ○'],['방향','○향'],['입주 가능일','협의'],['주차','○대'],['관리비','월 ○○만원'],['사용승인일','○○○○년 ○월']];
  $('.spec').innerHTML = rows.map(([k, v]) => `<dt>${k}</dt><dd>${v}</dd>`).join('');
  const shots = [d.pos, '20% 40%', '50% 70%', '80% 50%'], big = $('.big');
  const show = i => { big.style.backgroundImage = `url(assets/${d.img})`; big.style.backgroundPosition = shots[i]; [...$('.thumbs').children].forEach((b, n) => b.classList.toggle('on', n === i)); };
  $('.thumbs').innerHTML = shots.map((p, i) => `<button type="button" aria-label="사진 ${i + 1}" style="background-image:url(assets/${d.img});background-position:${p}"></button>`).join('');
  [...$('.thumbs').children].forEach((b, i) => b.onclick = () => show(i));
  show(0);
</script>
</body></html>
"""
open('draft-detail.html','w').write(detail.replace('DATA',data))

# ---- 상담 남기기 페이지 ----
contact="""<!DOCTYPE html>
<html lang="ko"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>상담 남기기 · 지족공인중개사사무소</title>
<style>
  * { box-sizing:border-box; margin:0; padding:0; }
  body { font-family:"Poppins","Pretendard","Apple SD Gothic Neo","Noto Sans KR",sans-serif; color:#0f1b2d; background:#f6f5f2; min-height:100vh; }
  a { color:inherit; text-decoration:none; }
  header { display:flex; justify-content:space-between; gap:12px; padding:20px clamp(16px,4vw,56px); border-bottom:1px solid #d9dad6; background:#fff; }
  header b { font-size:19px; } header span { font-size:14px; color:#9a7a2e; font-weight:600; }
  main { max-width:640px; margin:0 auto; padding:44px 20px 64px; }
  h1 { font-family:"Playfair Display","Noto Serif KR","AppleMyungjo",serif; font-weight:500; font-size:clamp(26px,4vw,38px); }
  .sub { margin-top:10px; font-size:15px; color:#4a5568; }
  .item { margin-top:28px; padding:18px 0; border-top:1px solid #0f1b2d; border-bottom:1px solid #d9dad6; }
  .item small { font-size:12px; font-weight:600; color:#9a7a2e; } .item b { display:block; margin-top:5px; font-size:18px; } .item p { margin-top:3px; font-size:14px; color:#6b7280; }
  label.f { display:block; margin-top:24px; font-size:13px; color:#6b7280; }
  label.f input, label.f textarea { display:block; width:100%; font:inherit; font-size:17px; color:#0f1b2d; background:transparent; border:0; border-bottom:1.5px solid #0f2f66; border-radius:0; padding:8px 2px; }
  label.f textarea { min-height:100px; resize:vertical; }
  label.f input:focus, label.f textarea:focus { outline:0; border-bottom-color:#9a7a2e; }
  label.f input:focus::placeholder, label.f textarea:focus::placeholder { color:transparent; }
  .agree { display:block; margin-top:24px; font-size:14px; color:#4a5568; }
  button { margin-top:20px; width:100%; display:flex; justify-content:space-between; font:inherit; font-weight:600; background:#0f2f66; color:#fff; border:0; padding:18px 22px; cursor:pointer; }
  .msg { margin-top:12px; font-size:14px; color:#9a7a2e; min-height:1.4em; }
  .callnow { margin-top:10px; font-size:14px; color:#4a5568; }
</style></head><body>
<header><a href="draft-detail.html" class="back"><b>← 매물로 돌아가기</b></a><span>문의전화 042-822-8924</span></header>
<main>
  <h1>상담 남기기</h1>
  <p class="sub"></p>
  <div class="item"><small></small><b></b><p></p></div>
  <form>
    <label class="f">이름<input name="name" required autocomplete="name"></label>
    <label class="f">연락처<input name="tel" type="tel" required autocomplete="tel" placeholder="010-0000-0000"></label>
    <label class="f">문의 내용<textarea name="memo" placeholder="예) 직접 보고 싶습니다. 평일 오후가 좋아요."></textarea></label>
    <label class="agree"><input type="checkbox" required> 개인정보 수집·이용에 동의합니다</label>
    <button type="submit">상담 신청하기<span>→</span></button>
    <p class="msg" role="status"></p>
    <p class="callnow">바로 통화: <a href="tel:0428228924"><b>042-822-8924</b></a></p>
  </form>
</main>
<script>
  const data = DATA, $ = s => document.querySelector(s);
  const d = data[+new URLSearchParams(location.search).get('id')] || data[0];
  $('.item small').textContent = d.kind; $('.item b').textContent = d.title; $('.item p').textContent = d.price;
  $('.sub').textContent = (d.cat === 'apt' ? '아파트 전문 담당' : '대표') + '이 확인 후 전화드립니다.';
  $('.back').href = 'draft-detail.html?id=' + d.id;
  $('form').onsubmit = e => { e.preventDefault(); $('.msg').textContent = '시안 화면이라 아직 접수되지 않습니다. 042-822-8924로 전화해 주세요.'; };
</script>
</body></html>
"""
contact=contact.replace("'아파트 전문 담당' : '대표') + '이 확인 후","'아파트 전문 담당이' : '대표가') + ' 확인 후")
open('draft-contact.html','w').write(contact.replace('DATA',data))
