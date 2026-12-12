<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ $dessert->nama_dessert }} — Dessert Kami</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Fraunces:opsz,wght@9..144,600;9..144,800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--ink:#3b0a45;--rasp:#e8317d;--mint:#7be0c3;--mango:#ffb02e;--blush:#ffe9f1;--sun:#fff1c9;--r:18px}
body{font-family:'DM Sans',sans-serif;color:var(--ink);background:var(--blush);padding-bottom:env(safe-area-inset-bottom)}
h1,h2,h3,.brand{font-family:'Fraunces',serif;font-weight:800}

/* Navbar */
.pill{position:fixed;top:16px;left:50%;transform:translateX(-50%);z-index:50;background:var(--ink);border-radius:999px;padding:.4rem .5rem .4rem 1.2rem;display:flex;align-items:center;gap:.3rem;box-shadow:0 8px 24px rgba(59,10,69,.16)}
.pill .brand{color:#fff;margin-right:.8rem;font-size:1.05rem;text-decoration:none}
.pill a{color:#e9dcee;text-decoration:none;padding:.4rem .9rem;border-radius:999px;font-size:.92rem}
.pill a:hover{background:rgba(255,255,255,.12);color:#fff}
.pill .cta{background:var(--rasp);color:#fff}
.tabbar{position:fixed;left:0;right:0;bottom:0;z-index:50;background:var(--ink);display:flex;justify-content:space-around;padding:.5rem .25rem calc(.5rem + env(safe-area-inset-bottom))}
.tabbar a{color:#cdbcd3;text-decoration:none;display:flex;flex-direction:column;align-items:center;font-size:.7rem;gap:2px;min-width:56px}
.tabbar i{font-size:1.25rem}

/* Detail Kue */
.detail-wrap{padding:6.5rem 0 4rem}
.crumb{display:flex;flex-wrap:wrap;align-items:center;gap:.45rem;font-size:.88rem;color:#6c4274;margin-bottom:1.5rem}
.crumb a{color:var(--ink);text-decoration:none;font-weight:500}
.crumb a:hover{color:var(--rasp)}
.back-btn{display:inline-flex;align-items:center;gap:.4rem;background:#fff;color:var(--ink);text-decoration:none;padding:.45rem .95rem;border-radius:999px;font-size:.86rem;font-weight:700;box-shadow:0 4px 12px rgba(59,10,69,.07);margin-right:.5rem}
.back-btn:hover{background:var(--ink);color:#fff}

.hero-card{background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 18px 44px rgba(59,10,69,.09)}
.photo-box{position:relative;aspect-ratio:4/3;background:var(--mint);overflow:hidden}
.photo-box img{width:100%;height:100%;object-fit:cover;display:block}
.photo-badge{position:absolute;left:16px;top:16px;background:var(--ink);color:#fff;font-size:.78rem;font-weight:700;padding:.35rem .8rem;border-radius:999px;text-transform:uppercase;letter-spacing:.04em}
.photo-meta{padding:1.25rem 1.5rem;display:flex;flex-wrap:wrap;gap:.75rem 1.5rem;border-top:1px solid rgba(59,10,69,.08);background:#fff}
.meta-item{display:flex;align-items:center;gap:.5rem;font-size:.9rem}
.meta-item i{width:32px;height:32px;border-radius:10px;background:var(--sun);color:var(--ink);display:inline-flex;align-items:center;justify-content:center}

.info-panel{background:#fff;border-radius:24px;padding:2rem;box-shadow:0 18px 44px rgba(59,10,69,.09);height:100%}
.kat-tag{display:inline-block;background:var(--blush);color:var(--rasp);font-size:.8rem;font-weight:700;padding:.3rem .8rem;border-radius:999px;text-transform:uppercase;letter-spacing:.04em}
.info-panel h1{font-size:clamp(2rem,4vw,2.9rem);line-height:1.05;margin:.7rem 0 .6rem}
.price-big{font-size:1.5rem;font-weight:700;color:var(--ink);margin-bottom:.75rem}
.ringkas{font-size:1.02rem;color:#5c2f66;line-height:1.55;margin-bottom:1.5rem}

.sec-box{margin-top:1.5rem;padding-top:1.4rem;border-top:1px solid rgba(59,10,69,.1)}
.sec-title{font-family:'DM Sans',sans-serif;font-weight:700;font-size:.86rem;text-transform:uppercase;letter-spacing:.05em;color:#6c4274;margin-bottom:.85rem;display:flex;align-items:center;gap:.45rem}
.ings-grid{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:.55rem}
.ings-grid li{background:var(--blush);padding:.55rem .85rem;border-radius:12px;font-size:.92rem;font-weight:500;display:flex;align-items:center;gap:.5rem}
.ings-grid li i{color:var(--rasp);flex:none}

.steps-list{list-style:none;padding:0;margin:0;display:grid;gap:.75rem}
.steps-list li{display:grid;grid-template-columns:36px 1fr;gap:.8rem;align-items:start;background:var(--sun);padding:.85rem 1rem;border-radius:14px}
.step-num{width:36px;height:36px;border-radius:10px;background:var(--ink);color:#fff;font-family:'Fraunces',serif;font-weight:800;font-size:.92rem;display:inline-flex;align-items:center;justify-content:center}
.steps-list p{margin:0;font-size:.95rem;line-height:1.5}

/* Menu lainnya */
.more-sec{background:var(--sun);padding:4rem 0}
.more-sec h2{font-size:clamp(1.6rem,3.5vw,2.2rem);margin-bottom:1.5rem}
.card-d{display:flex;flex-direction:column;background:#fff;border-radius:var(--r);overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 6px 18px rgba(59,10,69,.06);transition:transform .25s ease,box-shadow .25s ease;height:100%}
.card-d:hover{transform:translateY(-4px);box-shadow:0 16px 32px rgba(59,10,69,.14);color:inherit}
.card-d .ph{position:relative;aspect-ratio:4/3;overflow:hidden;background:var(--mint)}
.card-d .ph img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .4s ease}
.card-d:hover .ph img{transform:scale(1.06)}
.card-ov{position:absolute;inset:0;padding:.9rem;background:linear-gradient(180deg,rgba(59,10,69,.3) 0%,rgba(59,10,69,.94) 100%);color:#fff;display:flex;flex-direction:column;justify-content:flex-end;gap:.4rem;opacity:0;transform:translateY(8px);transition:opacity .25s ease,transform .25s ease}
.card-d:hover .card-ov{opacity:1;transform:translateY(0)}
.card-ov-lbl{font-size:.7rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:var(--mint)}
.card-ov-chips{display:flex;flex-wrap:wrap;gap:.28rem}
.card-ov-chips span{font-size:.72rem;padding:.16rem .48rem;border-radius:999px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.22)}
.card-d .p-3{flex:1;display:flex;flex-direction:column}
.card-d .kat{font-size:.8rem;font-weight:700;color:var(--rasp)}
.card-foot{margin-top:auto;padding-top:.5rem;display:flex;align-items:center;justify-content:space-between}
.btn-resep{background:var(--blush);color:var(--ink);font-size:.78rem;font-weight:700;padding:.3rem .7rem;border-radius:999px}
.card-d:hover .btn-resep{background:var(--rasp);color:#fff}

/* Footer */
.site-foot{background:var(--ink);color:#e0d0e6;padding:3rem 0 1.5rem;font-size:.95rem}
.site-foot .brand{font-size:1.5rem;color:#fff}
.site-foot a{color:#e0d0e6;text-decoration:none}
.site-foot a:hover{color:var(--mint)}
.foot-bar{border-top:1px solid rgba(255,255,255,.18);margin-top:2rem;padding-top:1.2rem;display:flex;flex-wrap:wrap;gap:.5rem;justify-content:space-between;font-size:.85rem;color:#bba5c4}
@media(max-width:767px){.site-foot{padding-bottom:calc(6rem + env(safe-area-inset-bottom))}.info-panel{padding:1.35rem}}
:focus-visible{outline:3px solid var(--rasp);outline-offset:2px}
</style>
</head>
<body>
@php
  $bahan = $dessert->bahan_list;
  $resep = $dessert->resep_detail;
@endphp

<nav class="pill d-none d-md-flex" aria-label="Navigasi utama">
  <a href="{{ route('home') }}" class="brand">Dessert Kami</a>
  <a href="{{ route('home') }}#hero">Beranda</a>
  <a href="{{ route('home') }}#fitur">Keunggulan</a>
  <a href="{{ route('home') }}#karya">Katalog</a>
  <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="cta">{{ auth()->check() ? 'Dashboard' : 'Login' }}</a>
</nav>

<nav class="tabbar d-md-none" aria-label="Navigasi bawah">
  <a href="{{ route('home') }}"><i class="bi bi-house"></i>Beranda</a>
  <a href="{{ route('home') }}#karya"><i class="bi bi-grid"></i>Katalog</a>
  <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"><i class="bi bi-person"></i>{{ auth()->check() ? 'Dashboard' : 'Login' }}</a>
</nav>

<main class="detail-wrap">
  <div class="container">
    <nav class="crumb" aria-label="Breadcrumb">
      <a href="{{ route('home') }}#karya" class="back-btn"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke katalog</a>
      <span><a href="{{ route('home') }}">Beranda</a></span>
      <span aria-hidden="true">/</span>
      <span>{{ $dessert->kategori }}</span>
      <span aria-hidden="true">/</span>
      <strong>{{ $dessert->nama_dessert }}</strong>
    </nav>

    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="hero-card">
          <div class="photo-box">
            @if($dessert->gambar_url)
              <img src="{{ $dessert->gambar_url }}" alt="{{ $dessert->nama_dessert }}">
            @endif
            <span class="photo-badge">{{ $dessert->kategori }}</span>
          </div>
          <div class="photo-meta">
            <div class="meta-item">
              <i class="bi bi-basket2" aria-hidden="true"></i>
              <div><small class="text-muted d-block">Total bahan</small><strong>{{ count($bahan) }} bahan pilihan</strong></div>
            </div>
            <div class="meta-item">
              <i class="bi bi-clock-history" aria-hidden="true"></i>
              <div><small class="text-muted d-block">Penyajian</small><strong>{{ $resep['waktu'] }}</strong></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="info-panel">
          <span class="kat-tag">{{ $dessert->kategori }}</span>
          <h1>{{ $dessert->nama_dessert }}</h1>
          <div class="price-big">Rp {{ number_format($dessert->harga, 0, ',', '.') }}</div>
          <p class="ringkas">{{ $resep['ringkas'] }}</p>

          <div class="sec-box">
            <h2 class="sec-title"><i class="bi bi-list-check" aria-hidden="true"></i> Bahan yang digunakan</h2>
            <ul class="ings-grid">
              @foreach($bahan as $b)
                <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>{{ $b }}</span></li>
              @endforeach
            </ul>
          </div>

          <div class="sec-box">
            <h2 class="sec-title"><i class="bi bi-journal-text" aria-hidden="true"></i> Resep &amp; cara pembuatan</h2>
            <ol class="steps-list">
              @foreach($resep['langkah'] as $step)
                <li>
                  <span class="step-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                  <p>{{ $step }}</p>
                </li>
              @endforeach
            </ol>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

@if($others->count())
<section class="more-sec">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <h2 class="mb-0">Menu lainnya</h2>
      <a href="{{ route('home') }}#karya" class="text-decoration-none fw-bold" style="color:var(--ink)">Lihat semua katalog <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3">
      @foreach($others as $other)
        <div class="col-sm-6 col-lg-3">
          <a href="{{ route('kue.show', $other) }}" class="card-d">
            <div class="ph">
              @if($other->gambar_url)<img src="{{ $other->gambar_url }}" alt="{{ $other->nama_dessert }}" loading="lazy">@endif
              <div class="card-ov" aria-hidden="true">
                <span class="card-ov-lbl">Bahan yang dipakai</span>
                <div class="card-ov-chips">
                  @foreach(array_slice($other->bahan_list, 0, 4) as $b)<span>{{ $b }}</span>@endforeach
                </div>
              </div>
            </div>
            <div class="p-3">
              <span class="kat">{{ $other->kategori }}</span>
              <h3 class="h5 mt-1">{{ $other->nama_dessert }}</h3>
              <div class="card-foot">
                <strong>Rp {{ number_format($other->harga,0,',','.') }}</strong>
                <span class="btn-resep">Lihat resep <i class="bi bi-arrow-up-right" aria-hidden="true"></i></span>
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<footer class="site-foot">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="brand">Dessert Kami</div>
        <p class="mb-0 small">Cake, pastry, gelato, dan pudding yang dibuat segar setiap hari.</p>
      </div>
      <div class="d-flex gap-3">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('home') }}#karya">Katalog</a>
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">{{ auth()->check() ? 'Dashboard admin' : 'Login admin' }}</a>
      </div>
    </div>
    <div class="foot-bar">
      <span>© {{ date('Y') }} Dessert Kami</span>
      <span>Dias Pakusa Dewo, 251011700781</span>
    </div>
  </div>
</footer>
</body>
</html>
