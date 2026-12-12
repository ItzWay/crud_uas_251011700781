<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin') | Dessert</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
:root{--color-bg:#fff4f8;--color-accent:#e8317d;--color-accent-bg:#ffe6f0;--color-ink-muted:#6f5875}
body{background:var(--color-bg)}
.side{width:230px;min-height:100vh;background:#3b0a45}
.side a{color:#d9c9de;text-decoration:none;display:block;padding:.6rem 1rem;border-radius:.5rem}
.side a.active,.side a:hover{background:#ff3d8b;color:#fff}
.panel{background:#fff;border:1px solid rgba(59,10,69,.08);border-radius:14px;padding:1.25rem;box-shadow:0 4px 14px rgba(59,10,69,.04)}
.page-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.5rem}
.page-title{font-size:1.65rem;font-weight:700;color:#3b0a45;margin:0}
@media(max-width:767px){.side{width:100%;min-height:0}.wrap{flex-direction:column}}
@yield('extra-css')
</style>
</head>
<body>
<div class="d-flex wrap">
  <aside class="side p-3">
    <h5 class="text-white mb-4"><i class="bi bi-cake2"></i> Dessert Admin</h5>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
    <a href="{{ route('desserts.index') }}" class="{{ request()->routeIs('desserts.*') ? 'active' : '' }}"><i class="bi bi-table me-2"></i>Data Dessert</a>
    <a href="{{ route('features.index') }}" class="{{ request()->routeIs('features.*') ? 'active' : '' }}"><i class="bi bi-stars me-2"></i>Keunggulan</a>
    <a href="{{ route('home') }}" target="_blank"><i class="bi bi-globe me-2"></i>Lihat Website</a>
    <form action="{{ route('logout') }}" method="POST" class="mt-3">@csrf
      <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
    </form>
  </aside>
  <main class="flex-grow-1 p-4">
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @yield('content')
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
