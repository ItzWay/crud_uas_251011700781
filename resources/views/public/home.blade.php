<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Dessert Kami</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600;9..144,800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--ink:#3b0a45;--rasp:#e8317d;--mint:#7be0c3;--mango:#ffb02e;--blush:#ffe9f1;--sun:#fff1c9;--r:18px}
body{font-family:'DM Sans',sans-serif;color:var(--ink);background:var(--blush);padding-bottom:env(safe-area-inset-bottom)}
h1,h2,h3,.brand{font-family:'Fraunces',serif;font-weight:800}
section{position:relative}
.btn-rasp{background:var(--rasp);color:#fff;border-radius:12px;padding:.75rem 1.5rem;font-weight:500}
.btn-rasp:hover{background:#c8266a;color:#fff}

/* Navbar: pill melayang (desktop) */
.pill{position:fixed;top:16px;left:50%;transform:translateX(-50%);z-index:50;background:var(--ink);border-radius:999px;padding:.4rem .5rem .4rem 1.2rem;display:flex;align-items:center;gap:.3rem}
.pill .brand{color:#fff;margin-right:.8rem;font-size:1.05rem}
.pill a,.pill button{color:#e9dcee;text-decoration:none;padding:.4rem .9rem;border-radius:999px;font-size:.92rem;border:0;background:none}
.pill a:hover,.pill button:hover{background:rgba(255,255,255,.12);color:#fff}
.pill .cta{background:var(--rasp);color:#fff}
kbd{background:rgba(255,255,255,.15);color:#fff;border-radius:6px;padding:0 .4rem;font-size:.75rem}
/* Tab bar bawah (HP) */
.tabbar{position:fixed;left:0;right:0;bottom:0;z-index:50;background:var(--ink);display:flex;justify-content:space-around;padding:.5rem .25rem calc(.5rem + env(safe-area-inset-bottom))}
.tabbar a,.tabbar button{color:#cdbcd3;text-decoration:none;background:none;border:0;display:flex;flex-direction:column;align-items:center;font-size:.7rem;gap:2px;min-width:56px}
.tabbar i{font-size:1.25rem}
.tabbar a:active{color:var(--mint)}

/* Hero */
#hero{isolation:isolate;z-index:0;min-height:100svh;overflow:hidden;display:grid;align-items:center;padding:6.5rem 0 4rem}
.hero-bg{position:absolute;left:0;right:0;top:-15%;height:140%;z-index:0}
.hero-bg i{position:absolute;border-radius:50%;display:block}
.hero-bg .b1{width:30vw;height:30vw;left:-8vw;top:38%;background:var(--mint)}
.hero-bg .b2{width:26vw;height:26vw;right:-5vw;top:14%;background:var(--mango)}
.hero-in{position:relative;z-index:1}
.hero-in h1{font-size:clamp(2.6rem,7.5vw,5.2rem);line-height:1.02;margin:0}
.hero-note{margin-top:1.5rem;font-size:.9rem;opacity:.75}
.hero-photo{position:relative;width:min(380px,80vw);aspect-ratio:4/5;margin:0 auto;border-radius:999px 999px var(--r) var(--r);overflow:hidden;background:var(--mint)}
.hero-photo img{width:100%;height:100%;object-fit:cover}
.hero-photo figcaption{position:absolute;left:14px;bottom:14px;background:#fff;border-radius:12px;padding:.5rem .8rem;font-size:.85rem;line-height:1.25}
.hero-photo b{display:block}

/* Keunggulan: statis secara default; dipin hanya saat .is-anim */
#fitur{z-index:2;background:var(--ink);color:#fff;padding:5rem 0}
#fitur h2{font-size:clamp(2rem,4.5vw,3rem);line-height:1.05}
.feat-grid{display:grid;gap:1rem}
.feat-card{display:grid;grid-template-columns:1fr 1fr;border-radius:var(--r);overflow:hidden;color:var(--ink);min-height:280px}
.feat-card .txt{padding:2rem;display:flex;flex-direction:column;justify-content:flex-end}
.feat-card h3{font-size:clamp(1.6rem,3vw,2.2rem);margin:0 0 .5rem}
.feat-card p{margin:0;font-size:1.05rem}
.feat-card .img{background:rgba(59,10,69,.12);min-height:200px}
.feat-card .img img{width:100%;height:100%;object-fit:cover;display:block}
.feat-card.w-mangga .txt{background:var(--mango)}.feat-card.w-mint .txt{background:var(--mint)}.feat-card.w-pink .txt{background:#ff9cc2}.feat-card.w-lilac .txt{background:#d9c2ff}
.feat-prog{display:none}
#fitur.is-anim{height:100svh;display:flex;align-items:center;padding:4.5rem 0 1.5rem}
#fitur.is-anim .feat-grid{display:block;position:relative;height:min(58svh,460px);overflow:hidden;border-radius:var(--r)}
#fitur.is-anim .feat-card{position:absolute;inset:0;will-change:transform}
#fitur.is-anim .feat-prog{display:flex;flex-wrap:wrap;gap:.4rem 1.4rem;margin:1.5rem 0 0;padding:0;list-style:none}
.feat-prog li{padding:.2rem 0;border-bottom:2px solid transparent;color:#cdb6d5;transition:color .2s,border-color .2s}
.feat-prog li.on{color:#fff;border-color:var(--mango);font-weight:700}
.feat-bar{height:3px;background:rgba(255,255,255,.18);margin-top:1rem}
.feat-bar span{display:block;height:100%;width:100%;transform-origin:left;transform:scaleX(0);background:var(--mango)}
@media(max-width:767px){
  .feat-card{grid-template-columns:1fr;grid-template-rows:1fr 1fr}
  .feat-card .img{order:-1;min-height:0}
  .feat-card .txt{padding:1.25rem}
  #fitur.is-anim .feat-grid{height:min(62svh,520px)}
}

/* Katalog: grid statis; horizontal saat .is-anim */
#karya{z-index:3;padding:5rem 0;overflow:hidden;background:var(--sun)}
#karya h2{font-size:clamp(2rem,4.5vw,3rem)}
.track{display:grid;gap:1.25rem;grid-template-columns:repeat(auto-fill,minmax(240px,1fr))}
.card-d{display:flex;flex-direction:column;background:#fff;border-radius:var(--r);overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 6px 18px rgba(59,10,69,.06);transition:transform .25s ease,box-shadow .25s ease}
.card-d:hover,.card-d:focus-visible{transform:translateY(-4px);box-shadow:0 16px 32px rgba(59,10,69,.14);color:inherit}
.card-d .ph{position:relative;aspect-ratio:4/3;overflow:hidden;background:var(--mint)}
.card-d .ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .4s ease}
.card-d:hover .ph img,.card-d:focus-visible .ph img{transform:scale(1.06)}
.card-ov{position:absolute;inset:0;padding:1rem;background:linear-gradient(180deg,rgba(59,10,69,.32) 0%,rgba(59,10,69,.94) 100%);color:#fff;display:flex;flex-direction:column;justify-content:flex-end;gap:.45rem;opacity:0;transform:translateY(8px);transition:opacity .25s ease,transform .25s ease}
.card-d:hover .card-ov,.card-d:focus-visible .card-ov{opacity:1;transform:translateY(0)}
.card-ov-lbl{font-size:.7rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--mint)}
.card-ov-chips{display:flex;flex-wrap:wrap;gap:.3rem}
.card-ov-chips span{font-size:.74rem;padding:.18rem .5rem;border-radius:999px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.22);line-height:1.25}
.card-ov-resep{margin:0;font-size:.78rem;line-height:1.35;color:#f4e9f7;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.card-ov-cta{font-size:.76rem;font-weight:700;color:var(--mango);display:inline-flex;align-items:center;gap:.3rem;margin-top:.1rem}
.card-d .p-3{flex:1;display:flex;flex-direction:column}
.card-d .kat{font-size:.8rem;font-weight:700;color:var(--rasp)}
.card-d .komp{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.card-foot{margin-top:auto;padding-top:.5rem;display:flex;align-items:center;justify-content:space-between;gap:.5rem}
.btn-resep{background:var(--blush);color:var(--ink);font-size:.78rem;font-weight:700;padding:.32rem .7rem;border-radius:999px;display:inline-flex;align-items:center;gap:.25rem;transition:background .2s,color .2s}
.card-d:hover .btn-resep,.card-d:focus-visible .btn-resep{background:var(--rasp);color:#fff}
#karya.is-anim{height:100svh;display:grid;align-content:center;padding:5rem 0 1.5rem}
#karya.is-anim .track{display:flex;align-items:stretch;width:max-content;padding:0 1.5rem}
#karya.is-anim .card-d{width:min(320px,78vw);flex:none}

/* Footer */
.site-foot{position:relative;z-index:4;background:var(--ink);color:#e0d0e6;padding:3.5rem 0 1.5rem;font-size:.95rem}
.site-foot h4{font-family:'DM Sans',sans-serif;font-weight:700;font-size:1rem;color:#fff;margin-bottom:.8rem}
.site-foot .brand{font-size:1.5rem;color:#fff}
.site-foot a{color:#e0d0e6;text-decoration:none}.site-foot a:hover{color:var(--mint)}
.site-foot ul{list-style:none;padding:0;margin:0}.site-foot li{margin-bottom:.5rem}
.foot-bar{border-top:1px solid rgba(255,255,255,.18);margin-top:2.5rem;padding-top:1.2rem;display:flex;flex-wrap:wrap;gap:.5rem;justify-content:space-between;font-size:.85rem;color:#bba5c4}
@media(max-width:767px){.site-foot{padding-bottom:calc(6rem + env(safe-area-inset-bottom))}}

/* Command palette */
#pal{position:fixed;inset:0;z-index:100;background:rgba(59,10,69,.6);display:none;align-items:flex-start;justify-content:center;padding-top:15vh}
#pal.open{display:flex}
.pal-box{background:#fff;border-radius:var(--r);width:min(480px,92vw);overflow:hidden}
.pal-box input{width:100%;border:0;padding:1rem 1.2rem;font-size:1.05rem;outline:none;border-bottom:1px solid #eee}
.pal-box a{display:block;padding:.75rem 1.2rem;color:var(--ink);text-decoration:none}
.pal-box a.sel,.pal-box a:hover{background:var(--blush)}
:focus-visible{outline:3px solid var(--rasp);outline-offset:2px}
</style>
</head>
<body>
@php
  $first = $desserts->first();
  $pool = $desserts->pluck('gambar_url')->filter()->values();
@endphp

<nav class="pill d-none d-md-flex" aria-label="Navigasi utama">
  <span class="brand">Dessert Kami</span>
  <a href="#hero">Beranda</a>@if($features->count())<a href="#fitur">Keunggulan</a>@endif<a href="#karya">Katalog</a>
  <button type="button" data-pal><i class="bi bi-search"></i> Cari <kbd>Ctrl K</kbd></button>
  <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="cta">{{ auth()->check() ? 'Dashboard' : 'Login' }}</a>
</nav>

<nav class="tabbar d-md-none" aria-label="Navigasi bawah">
  <a href="#hero"><i class="bi bi-house"></i>Beranda</a>
  @if($features->count())<a href="#fitur"><i class="bi bi-stars"></i>Keunggulan</a>@endif
  <a href="#karya"><i class="bi bi-grid"></i>Katalog</a>
  <button type="button" data-pal><i class="bi bi-search"></i>Cari</button>
  <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"><i class="bi bi-person"></i>{{ auth()->check() ? 'Dashboard' : 'Login' }}</a>
</nav>

<div id="pal" role="dialog" aria-modal="true" aria-label="Pencarian cepat">
  <div class="pal-box">
    <input id="palq" placeholder="Ketik tujuan: beranda, katalog, login..." autocomplete="off">
    <div id="pall">
      <a href="#hero">Beranda</a>@if($features->count())<a href="#fitur">Keunggulan</a>@endif<a href="#karya">Katalog Dessert</a><a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">{{ auth()->check() ? 'Dashboard Admin' : 'Login Admin' }}</a>
    </div>
  </div>
</div>

<section id="hero">
  <div class="hero-bg" aria-hidden="true"><i class="b1"></i><i class="b2"></i></div>
  <div class="container hero-in">
    <div class="row align-items-center g-5">
      <div class="col-md-7">
        <h1>Manis yang dibuat pelan-pelan.</h1>
        <p class="fs-5 mt-4 mb-4 col-lg-9">Cake, pastry, gelato, dan pudding yang dibuat segar setiap hari.</p>
        <a href="#karya" class="btn btn-rasp">Lihat katalog</a>
        @if($desserts->count())<p class="hero-note">{{ $desserts->pluck('kategori')->unique()->implode(', ') }}</p>@endif
      </div>
      <div class="col-md-5">
        <figure class="hero-photo m-0" data-front>
          @if($first?->gambar_url)<img src="{{ $first->gambar_url }}" alt="{{ $first->nama_dessert }}">@endif
          @if($first)<figcaption><b>{{ $first->nama_dessert }}</b>Rp {{ number_format($first->harga,0,',','.') }}</figcaption>@endif
        </figure>
      </div>
    </div>
  </div>
</section>

@if($features->count())
<section id="fitur">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-4">
        <h2>Kenapa dessert kami?</h2>
        <ul class="feat-prog" aria-hidden="true">
          @foreach($features as $f)<li>{{ $f->judul }}</li>@endforeach
        </ul>
        <div class="feat-bar d-none" aria-hidden="true"><span></span></div>
      </div>
      <div class="col-lg-8">
        <div class="feat-grid">
          @foreach($features as $f)
            @php $img = $f->gambar_url ?: ($pool->count() ? $pool[$loop->index % $pool->count()] : null); @endphp
            <article class="feat-card w-{{ $f->warna }}">
              <div class="txt"><h3>{{ $f->judul }}</h3><p>{{ $f->deskripsi }}</p></div>
              <div class="img">@if($img)<img src="{{ $img }}" alt="{{ $f->judul }}" loading="lazy">@endif</div>
            </article>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
@endif

<section id="karya">
  <div class="container mb-4"><h2>Katalog dessert</h2><p class="mb-0">Geser ke bawah, kartu bergeser ke samping. Arahkan kursor untuk intip bahan atau klik untuk buka halaman resep.</p></div>
  <div class="track">
    @forelse($desserts as $d)
      @php
        $r = $d->resep_detail;
        $bahanList = $d->bahan_list;
      @endphp
      <a href="{{ route('kue.show', $d) }}" class="card-d">
        <div class="ph">
          @if($d->gambar_url)<img src="{{ $d->gambar_url }}" alt="{{ $d->nama_dessert }}" loading="lazy">@endif
          <div class="card-ov" aria-hidden="true">
            <span class="card-ov-lbl">Bahan yang dipakai</span>
            <div class="card-ov-chips">
              @foreach(array_slice($bahanList, 0, 4) as $b)<span>{{ $b }}</span>@endforeach
            </div>
            <p class="card-ov-resep">{{ $r['ringkas'] }}</p>
            <span class="card-ov-cta">Klik untuk lihat resep lengkap <i class="bi bi-arrow-right"></i></span>
          </div>
        </div>
        <div class="p-3">
          <span class="kat">{{ $d->kategori }}</span>
          <h3 class="h5 mt-1">{{ $d->nama_dessert }}</h3>
          <p class="small text-muted mb-2 komp">{{ $d->komposisi }}</p>
          <div class="card-foot">
            <strong>Rp {{ number_format($d->harga,0,',','.') }}</strong>
            <span class="btn-resep">Lihat resep <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
          </div>
        </div>
      </a>
    @empty
      <p>Belum ada menu. Tambahkan lewat halaman admin.</p>
    @endforelse
  </div>
</section>

<footer class="site-foot">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="brand">Dessert Kami</div>
        <p class="mt-2 mb-0 col-lg-9">Cake, pastry, gelato, dan pudding yang dibuat segar setiap hari.</p>
      </div>
      <div class="col-6 col-lg-3">
        <h4>Jelajahi</h4>
        <ul>
          <li><a href="#hero">Beranda</a></li>
          @if($features->count())<li><a href="#fitur">Keunggulan</a></li>@endif
          <li><a href="#karya">Katalog</a></li>
          <li><a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">{{ auth()->check() ? 'Dashboard admin' : 'Login admin' }}</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-4">
        <h4>Kunjungi kami</h4>
        <ul>
          <li>Serpong, Tangerang Selatan</li>
          <li>Setiap hari, 09.00 - 21.00</li>
          <li>0812-0000-0000</li>
        </ul>
      </div>
    </div>
    <div class="foot-bar">
      <span>© {{ date('Y') }} Dessert Kami</span>
      <span>Dias Pakusa Dewo, 251011700781</span>
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script>
// ---------- Efek scroll (GSAP ScrollTrigger), satu efek per section ----------
gsap.registerPlugin(ScrollTrigger);
ScrollTrigger.config({ ignoreMobileResize: true });
const mm = gsap.matchMedia();

// Aktif hanya bila pengguna TIDAK memilih reduced motion; selain itu konten tampil statis.
mm.add('(prefers-reduced-motion: no-preference)', () => {
  // 1) Hero: parallax, latar lebih lambat dari teks & foto depan
  const hero = document.querySelector('#hero');
  gsap.to('.hero-bg', {
    y: () => hero.offsetHeight * 0.3, ease: 'none',
    scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true, invalidateOnRefresh: true }
  });

  // 2) Keunggulan: pinned; kartu naik menimpa kartu sebelumnya, lalu section dilepas
  const fitur = document.querySelector('#fitur');
  const cards = gsap.utils.toArray('#fitur .feat-card');
  const bar = fitur && fitur.querySelector('.feat-bar');
  if (fitur && cards.length > 1) {
    const dots = gsap.utils.toArray('#fitur .feat-prog li');
    fitur.classList.add('is-anim');
    bar.classList.remove('d-none');
    gsap.set(cards.slice(1), { yPercent: 105 });
    gsap.set(cards, { zIndex: i => i + 1 });
    const setOn = n => dots.forEach((d, i) => d.classList.toggle('on', i === n));
    setOn(0);
    const tl = gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: {
      trigger: fitur, start: 'top top', end: '+=' + cards.length * 80 + '%', pin: true, scrub: 0.5,
      onUpdate: self => { setOn(Math.min(cards.length - 1, Math.floor(self.progress * cards.length * 0.999))); gsap.set(bar.firstElementChild, { scaleX: self.progress }); }
    } });
    tl.to({}, { duration: 0.6 });
    cards.forEach((c, i) => {
      if (i === 0) return;
      tl.to(c, { yPercent: 0, duration: 1 })
        .to(cards[i - 1], { scale: 0.96, duration: 1 }, '<')
        .to({}, { duration: 0.6 });
    });
  }

  // 3) Katalog: scroll ke bawah menjadi geser kartu ke samping
  const karya = document.querySelector('#karya');
  const track = karya.querySelector('.track');
  karya.classList.add('is-anim');
  const dist = () => Math.max(0, track.scrollWidth - window.innerWidth);
  gsap.to(track, { x: () => -dist(), ease: 'none',
    scrollTrigger: { trigger: karya, start: 'top top', end: () => '+=' + dist(), pin: true, scrub: 1, invalidateOnRefresh: true } });

  return () => { fitur && fitur.classList.remove('is-anim'); karya.classList.remove('is-anim'); bar && bar.classList.add('d-none'); };
});

window.addEventListener('load', () => ScrollTrigger.refresh());
if (document.fonts) document.fonts.ready.then(() => ScrollTrigger.refresh());

// ---------- Command Palette (Ctrl/Cmd + K) ----------
const pal = document.getElementById('pal'), q = document.getElementById('palq');
const items = [...document.querySelectorAll('#pall a')];
const openPal = () => { pal.classList.add('open'); q.value = ''; filter(); q.focus(); };
const closePal = () => pal.classList.remove('open');
const filter = () => {
  const v = q.value.toLowerCase();
  items.forEach(a => a.style.display = a.textContent.toLowerCase().includes(v) ? '' : 'none');
  items.forEach(a => a.classList.remove('sel'));
  items.find(a => a.style.display !== 'none')?.classList.add('sel');
};
document.querySelectorAll('[data-pal]').forEach(b => b.addEventListener('click', openPal));
document.addEventListener('keydown', e => {
  if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); pal.classList.contains('open') ? closePal() : openPal(); }
  if (e.key === 'Escape') closePal();
  if (e.key === 'Enter' && pal.classList.contains('open')) { const s = items.find(a => a.classList.contains('sel') && a.style.display !== 'none'); if (s) { closePal(); s.click(); } }
});
q.addEventListener('input', filter);
pal.addEventListener('click', e => { if (e.target === pal) closePal(); });
items.forEach(a => a.addEventListener('click', closePal));
</script>
</body>
</html>