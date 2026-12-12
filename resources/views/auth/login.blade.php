<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>body{min-height:100vh;background:linear-gradient(135deg,#2a1b2e,#d6336c);display:grid;place-items:center}</style>
</head>
<body>
<div class="card shadow border-0 p-4" style="width:min(380px,92vw)">
  <h4 class="mb-1">Masuk</h4>
  <p class="text-muted small">Kelola data menu dessert</p>
  <form method="POST" action="{{ route('login') }}" novalidate>@csrf
    <div class="mb-3">
      <label class="form-label">Username</label>
      <input name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" autofocus>
      @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
      @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="r"><label class="form-check-label" for="r">Ingat saya</label></div>
    <button type="submit" class="btn btn-primary w-100" style="background:#d6336c;border-color:#d6336c">Masuk</button>
  </form>
  <div class="mt-4 pt-3 border-top">
    <div class="d-flex align-items-center justify-content-between mb-2 p-2 rounded bg-light">
        <div>
            <div class="text-muted" style="font-size: 11px;">USERNAME</div>
            <div class="small fw-semibold">admin</div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary"
            onclick="copyText('admin', this)">
            <i class="bi bi-copy"></i> Salin
        </button>
    </div>

    <div class="d-flex align-items-center justify-content-between p-2 rounded bg-light">
        <div>
            <div class="text-muted" style="font-size: 11px;">PASSWORD</div>
            <div class="small fw-semibold">admin123</div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary"
            onclick="copyText('admin123', this)">
            <i class="bi bi-copy"></i> Salin
        </button>
    </div>
  </div>
  <a href="{{ route('home') }}" class="d-block text-center mt-3 small">Kembali ke website</a>
</div>
<script>
function copyText(text, button) {
    navigator.clipboard.writeText(text).then(() => {
        const original = button.innerHTML;

        button.innerHTML = '<i class="bi bi-check2-circle"></i> Copied!';
        button.classList.replace('btn-outline-secondary', 'btn-success');

        setTimeout(() => {
            button.innerHTML = original;
            button.classList.replace('btn-success', 'btn-outline-secondary');
        }, 1500);
    }).catch(() => {
        alert('Gagal menyalin teks!');
    });
}
</script>
</body>
</html>
