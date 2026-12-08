// 매물 목록: 메인 페이지 · 전체 매물 · 매물 상세가 모두 여기서 매물을 받아 씁니다.
//
// 실제 사이트(호스팅어)에서는 관리 페이지(/admin)에서 올린 매물을 api/listings.php 로 불러옵니다.
// 이 컴퓨터에서 시험할 때(서버가 없을 때)만 아래 예시 매물을 대신 보여줍니다.
//
// 매물 한 건의 항목
//   id     매물 번호
//   type   매물 종류: 상가 · 빌딩 · 아파트 · 단독주택 · 토지   (검색창의 '매물 종류'와 같은 말)
//   deal   거래 유형: 매매 · 전세 · 월세                        (상가·빌딩의 월세는 화면에 '임대'로 표시)
//   place  동네 · 단지명 (검색창의 '지역 · 단지명'으로 찾는 말)
//   title  매물 이름,  price  가격 글,  info  한 줄 정보
//   photos 사진 주소 목록(첫 장이 대표),  pos  예시 사진에서 보여줄 위치
//   specs  상세 정보 [['항목','내용'], ...],  description  설명
const SAMPLE_LISTINGS = [
  { id:0,  type:'상가',     deal:'월세', place:'지족동 지족역',  title:'지족역 대로변 1층 상가', price:'보증금 ○,○○○ / 월 ○○○', info:'전용 ○○㎡ · 1층 · 주차 가능',        photos:['assets/bg-building.jpg'], pos:'30% 90%' },
  { id:1,  type:'빌딩',     deal:'매매', place:'지족동 은구비로', title:'은구비로 근린생활 빌딩', price:'매매 ○○억',               info:'대지 ○○○㎡ · 지상 ○층 · 승강기',      photos:['assets/bg-building.jpg'], pos:'62% 30%' },
  { id:2,  type:'상가',     deal:'월세', place:'노은동',         title:'대형 매장 임대 자리',    price:'보증금 · 월세 협의',       info:'전용 ○○○㎡ · 1~2층 · 층고 ○m',        photos:['assets/lobby.jpg'],       pos:'50% 50%' },
  { id:3,  type:'아파트',   deal:'매매', place:'지족동 열매마을', title:'열매마을 ○단지',         price:'매매 ○억 ○,○○○',          info:'전용 84㎡ · ○층 · 남향',               photos:['assets/lobby.jpg'],       pos:'80% 60%' },
  { id:4,  type:'아파트',   deal:'전세', place:'노은동',         title:'노은동 ○○아파트',        price:'전세 ○억 ○,○○○',          info:'전용 59㎡ · ○층 · 즉시 입주',          photos:['assets/lobby.jpg'],       pos:'20% 60%' },
  { id:5,  type:'토지',     deal:'매매', place:'유성구 반석동',   title:'유성구 근린생활 용지',    price:'매매 ○○억',               info:'○○○㎡ · ○○지역 · 도로 접함',          photos:['assets/bg-building.jpg'], pos:'85% 75%' },
  { id:6,  type:'빌딩',     deal:'매매', place:'반석동',         title:'예시 빌딩 매물 4',       price:'매매 ○○억',               info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:7,  type:'상가',     deal:'매매', place:'지족동',         title:'예시 상가 매물 5',       price:'매매 ○○억',               info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:8,  type:'상가',     deal:'월세', place:'노은동',         title:'예시 상가 매물 6',       price:'보증금 ○,○○○ / 월 ○○○', info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:9,  type:'빌딩',     deal:'매매', place:'지족동',         title:'예시 빌딩 매물 7',       price:'매매 ○○억',               info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:10, type:'상가',     deal:'매매', place:'반석동',         title:'예시 상가 매물 8',       price:'매매 ○○억',               info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:11, type:'상가',     deal:'월세', place:'지족동',         title:'예시 상가 매물 9',       price:'보증금 ○,○○○ / 월 ○○○', info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:12, type:'빌딩',     deal:'매매', place:'노은동',         title:'예시 빌딩 매물 10',      price:'매매 ○○억',               info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:13, type:'상가',     deal:'매매', place:'지족동',         title:'예시 상가 매물 11',      price:'매매 ○○억',               info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:14, type:'상가',     deal:'월세', place:'반석동',         title:'예시 상가 매물 12',      price:'보증금 ○,○○○ / 월 ○○○', info:'전용 ○○㎡ · ○층',                      photos:['assets/bg-building.jpg'], pos:'50% 60%' },
  { id:15, type:'아파트',   deal:'월세', place:'지족동 열매마을', title:'예시 아파트 매물 3',     price:'보증금 ○,○○○ / 월 ○○',   info:'전용 ○○㎡ · ○층',                      photos:['assets/lobby.jpg'],       pos:'50% 50%' },
  { id:16, type:'단독주택', deal:'월세', place:'지족동',         title:'예시 단독주택 매물 1',   price:'보증금 ○,○○○ / 월 ○○',   info:'대지 ○○○㎡ · 2층',                     photos:['assets/lobby.jpg'],       pos:'50% 50%' },
  { id:17, type:'토지',     deal:'매매', place:'노은동',         title:'예시 토지 매물 2',       price:'매매 ○○억',               info:'○○○㎡',                                photos:['assets/bg-building.jpg'], pos:'50% 80%' }
];

window.LISTINGS = [];
window.LISTINGS_SOURCE = '';
window.KAKAO_KEY = '';
// 내 컴퓨터나 GitHub Pages 시안 주소에서는 예시 매물을 보여줌 (실제 도메인에서는 숨김)
const isLocalTest = location.protocol === 'file:' || ['localhost', '127.0.0.1', ''].includes(location.hostname) || location.hostname.endsWith('.github.io');

// 매물 불러오기. 각 페이지는 listingsReady.then(...) 안에서 그림
window.listingsReady = (async () => {
  try {
    const r = await fetch('api/listings.php', { cache: 'no-store' });
    const j = r.ok && (r.headers.get('content-type') || '').includes('json') ? await r.json() : null;
    if (j && Array.isArray(j.listings) && (j.listings.length || !isLocalTest)) {
      LISTINGS = j.listings; LISTINGS_SOURCE = 'server'; KAKAO_KEY = j.kakao_key || '';
      return LISTINGS;
    }
  } catch (e) { /* 서버가 없으면 아래로 */ }
  if (isLocalTest) { LISTINGS = SAMPLE_LISTINGS; LISTINGS_SOURCE = 'sample'; }
  return LISTINGS;
})();

// 지도: 매물의 대략 위치. 서버 매물은 저장된 좌표, 예시 매물은 지족동 주변에 흩어 놓은 점
window.listingSpot = d => d.lat != null && d.lng != null ? [d.lat, d.lng]
  : LISTINGS_SOURCE === 'sample' ? [36.3800 + ((d.id * 37) % 11 - 5) * .0011, 127.3185 + ((d.id * 53) % 13 - 6) * .0012] : null;
// 카카오 지도 SDK 불러오기(키가 없으면 실패). 한 번만 불러옴
let kakaoLoading;
window.loadKakaoMaps = () => kakaoLoading ||= new Promise((ok, fail) => {
  if (!KAKAO_KEY) return fail(new Error('no key'));
  const s = document.createElement('script');
  s.src = 'https://dapi.kakao.com/v2/maps/sdk.js?autoload=false&libraries=clusterer&appkey=' + encodeURIComponent(KAKAO_KEY);
  s.onload = () => kakao.maps.load(() => ok(kakao.maps));
  s.onerror = () => fail(new Error('load failed'));
  document.head.appendChild(s);
});

// 지도 말풍선: 위 칸은 면적(없으면 종류), 아래 칸은 거래 · 가격
window.listingPin = (d, href) => {
  if (!document.getElementById('pin-style')) {
    const css = document.createElement('style'); css.id = 'pin-style';
    css.textContent = `
      .pin { display:block; position:relative; margin-bottom:8px; min-width:62px; text-align:center; text-decoration:none; background:#fff; border:1.5px solid #0f2f66; border-radius:9px; box-shadow:0 3px 8px rgba(9,27,60,.22); font-family:inherit; line-height:1.3; white-space:nowrap; }
      .pin small { display:block; padding:2px 8px; background:#0f2f66; color:#fff; font-size:11px; font-weight:600; border-radius:7px 7px 0 0; }
      .pin b { display:block; padding:3px 9px 4px; color:#0f1b2d; font-size:13px; font-weight:700; }
      .pin::after { content:""; position:absolute; left:50%; bottom:-7px; width:10px; height:10px; margin-left:-5px; background:#fff; border:solid #0f2f66; border-width:0 1.5px 1.5px 0; transform:rotate(45deg); }
      .pin-side { padding-left:36px; }
      .pin-side .pin { margin-bottom:0; cursor:pointer; }
      .pin-side .pin::after { left:-1px; bottom:auto; top:50%; margin-top:-5px; border-width:0 0 1.5px 1.5px; }
      .pin-side .pin:hover { border-color:#9a7a2e; }
      .pin-side .pin:hover small { background:#9a7a2e; }
      .pin-side .pin:hover::after { border-color:#9a7a2e; }
      .pin.on, .pin:is(a):hover { border-color:#9a7a2e; }
      .pin.on small, .pin:is(a):hover small { background:#9a7a2e; }
      .pin.on::after, .pin:is(a):hover::after { border-color:#9a7a2e; }`;
    document.head.appendChild(css);
  }
  const spec = (d.specs || []).find(([k]) => k.includes('면적'));
  const area = ((spec ? spec[1] : '') + ' ' + (d.info || '')).match(/[\d,.○]+\s*㎡/);
  const deal = listingKind(d).split(' · ')[1];
  const price = String(d.price || '').replace(/매매|전세|월세|임대|보증금|월/g, '').replace(/\s*\/\s*/, '/').trim();
  const el = document.createElement(href ? 'a' : 'div');
  el.className = 'pin';
  if (href) el.href = href;
  el.innerHTML = `<small>${escHtml(area ? area[0] : d.type)}</small><b>${escHtml(deal[0])} ${escHtml(price || '문의')}</b>`;
  return el;
};

// 공통 도우미: 탭 분류, 화면에 쓰는 종류 글, 대표 사진, 검색
window.LISTING_TABS = { shop:['상가','빌딩'], apt:['아파트','단독주택'], land:['토지'] };
window.listingCat = d => Object.keys(LISTING_TABS).find(k => LISTING_TABS[k].includes(d.type));
window.listingKind = d => d.type + ' · ' + (['상가','빌딩'].includes(d.type) && d.deal === '월세' ? '임대' : d.deal);
window.listingPhoto = d => (d.photos && d.photos[0]) || 'assets/lobby.jpg';
window.escHtml = v => String(v ?? '').replace(/[&<>"']/g, c => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[c]));
// f = { cat, type, deal, q } — 비어 있는 조건은 건너뜀. q는 띄어쓰기로 나눈 단어가 모두 들어 있으면 맞음
window.searchListings = (f = {}) => {
  const words = (f.q || '').trim().toLowerCase().split(/\s+/).filter(Boolean);
  return LISTINGS.filter(d =>
    (!f.cat  || listingCat(d) === f.cat) &&
    (!f.type || d.type === f.type) &&
    (!f.deal || d.deal === f.deal) &&
    words.every(w => (d.place + ' ' + d.title + ' ' + d.info).toLowerCase().replace(/\s+/g, '').includes(w)));
};

// 상담 신청 보내기(매물의뢰 칸 · 상담 남기기 페이지 공용).
// 결과: { ok:true } 또는 { error:'안내 글', field:'name'|'phone'|'agree'(서버가 알려준 잘못된 칸, 없을 수 있음) }
window.sendInquiry = async data => {
  try {
    const r = await fetch('api/inquiry.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
    const j = (r.headers.get('content-type') || '').includes('json') ? await r.json() : null;
    if (j) return j.ok ? { ok: true } : { error: j.error || '접수하지 못했습니다. 042-822-8924로 전화 주세요.', field: j.field };
  } catch (e) { /* 아래 안내 */ }
  return { error: '지금은 접수할 수 없습니다. 042-822-8924로 전화 주세요.' };
};
