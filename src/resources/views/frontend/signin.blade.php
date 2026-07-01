<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Masuk | PT. Winnicode Garuda Teknologi </title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('front/styles.css') }}">

<style>
.auth-container {
  min-height: calc(100vh - 300px);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 60px 20px;
}

.auth-card {
  background: rgba(15, 23, 42, 0.95);
  backdrop-filter: blur(15px);
  border-radius: 32px;
  padding: 48px;
  width: 100%;
  max-width: 460px;
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
  border: 1px solid rgba(236, 72, 153, 0.3);
  transition: all 0.3s ease;
  animation: fadeInUp 0.6s ease;
}

.auth-card:hover {
  transform: translateY(-5px);
  border-color: rgba(236, 72, 153, 0.6);
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

.auth-logo {
  text-align: center;
  margin-bottom: 32px;
}

.auth-logo h1 {
  font-size: 1.8rem;
  font-weight: 800;
  background: linear-gradient(135deg, #fff, #f472b6);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.auth-logo p {
  color: #94a3b8;
  font-size: 0.85rem;
  margin-top: 8px;
}

.auth-header {
  text-align: center;
  margin-bottom: 32px;
}

.auth-header h2 {
  color: #ffffff;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 10px;
}

.auth-header p {
  color: #94a3b8;
  font-size: 0.9rem;
}

.input-group {
  margin-bottom: 24px;
}

.input-group label {
  display: block;
  color: #cbd5e1;
  font-size: 0.8rem;
  font-weight: 500;
  margin-bottom: 8px;
}

.input-group input {
  width: 100%;
  padding: 14px 18px;
  border-radius: 16px;
  border: 1.5px solid rgba(255, 255, 255, 0.1);
  background: rgba(30, 41, 59, 0.8);
  color: #ffffff;
  font-size: 0.95rem;
  outline: none;
  transition: all 0.3s ease;
}

.input-group input:focus {
  border-color: #f472b6;
  box-shadow: 0 0 0 4px rgba(244, 114, 182, 0.2);
  background: #1e293b;
}

.input-row-auth {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin: -8px 0 8px;
  color: #94a3b8;
  font-size: 0.8rem;
}

.checkbox-row {
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.checkbox-row input {
  accent-color: #ec4899;
}

.auth-btn {
  width: 100%;
  padding: 15px;
  border-radius: 40px;
  border: none;
  background: linear-gradient(135deg, #ec4899, #f472b6);
  color: white;
  font-weight: 700;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-top: 15px;
}

.auth-btn:hover {
  transform: scale(0.98);
  box-shadow: 0 8px 25px rgba(236, 72, 153, 0.4);
}

.auth-footer {
  text-align: center;
  margin-top: 28px;
  color: #94a3b8;
  font-size: 0.85rem;
}

.auth-footer a {
  color: #f472b6;
  text-decoration: none;
  font-weight: 600;
}

.error-message {
  background: rgba(255, 107, 107, 0.15);
  border: 1px solid #ff6b6b;
  color: #ff6b6b;
  padding: 12px 16px;
  border-radius: 12px;
  margin-bottom: 20px;
  font-size: 0.85rem;
  text-align: center;
}

.demo-info {
  background: rgba(236, 72, 153, 0.1);
  border-radius: 12px;
  padding: 12px 16px;
  margin-top: 20px;
  text-align: center;
  border: 1px solid rgba(236, 72, 153, 0.2);
}

.demo-info p {
  color: #94a3b8;
  font-size: 0.7rem;
  margin-bottom: 5px;
}

.demo-info code {
  color: #f472b6;
  background: rgba(0,0,0,0.3);
  padding: 4px 8px;
  border-radius: 8px;
  font-size: 0.7rem;
}

.back-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  padding: 10px 20px;
  border-radius: 40px;
  text-decoration: none;
  color: white;
  font-size: 0.85rem;
  transition: all 0.3s ease;
  margin-bottom: 20px;
}

.back-btn:hover {
  background: linear-gradient(135deg, #ec4899, #f472b6);
  transform: translateX(-5px);
}

@media (max-width: 550px) {
  .auth-card { padding: 32px 24px; }
  .auth-logo h1 { font-size: 1.4rem; }
  .auth-header h2 { font-size: 1.6rem; }
}
</style>
</head>

<body>

<header class="header">
  <div class="container nav">
    <a href="{{ route('frontend.home') }}" class="logo" style="text-decoration: none;">
      🎬 PT. Winnicode Garuda Teknologi 
    </a>

    <div class="dropdown-category">
      <button class="dropbtn" id="dropbtn" type="button">
        <i class="fas fa-film"></i> Semua Berita <i class="fas fa-chevron-down"></i>
      </button>

      <div class="dropdown-content" id="dropdownMenu">
        <a href="{{ route('frontend.home') }}" data-cat="all" class="active-cat">
          <i class="fas fa-newspaper"></i> Semua Berita
        </a>
      </div>
    </div>

    <div class="nav-right">
      <div class="search">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Cari berita, artis, film...">
      </div>

      <div class="profile" id="profileBtn" style="cursor: pointer;">
        <i class="fas fa-user-circle"></i>
        <span>
          @auth
            {{ auth()->user()->name }}
          @else
            Daftar/Masuk
          @endauth
        </span>
      </div>
    </div>
  </div>
</header>

<div class="container">
  <a href="{{ route('frontend.home') }}" class="back-btn">
    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
  </a>
</div>

<div class="auth-container">
  <form class="auth-card" method="POST" action="{{ route('frontend.signin.post') }}">
    @csrf

    <div class="auth-logo">
      <h1>🎬 PT. Winnicode Garuda Teknologi </h1>
      <p>Portal berita film terpercaya</p>
    </div>

    <div class="auth-header">
      <h2>Selamat Datang Kembali!</h2>
      <p>Masuk untuk melanjutkan</p>
    </div>

    @if ($errors->any())
      <div class="error-message">
        {{ $errors->first() }}
      </div>
    @endif

    <div class="input-group">
      <label>Email</label>
      <input
        type="email"
        name="email"
        value="{{ old('email') }}"
        placeholder="Masukkan email"
        required
      >
    </div>

    <div class="input-group">
      <label>Password</label>
      <input
        type="password"
        name="password"
        placeholder="Masukkan password"
        required
      >
    </div>

    <div class="input-row-auth">
      <label class="checkbox-row">
        <input type="checkbox" name="remember" value="1">
        Ingat saya
      </label>
    </div>

    <button type="submit" class="auth-btn">Masuk →</button>

    <div class="demo-info">
      <p>💡 Akun Demo:</p>
      <p><code>admin@garudateknologifilm.test</code> | <code>password</code></p>
      <p><code>pembaca@garudateknologifilm.test</code> | <code>password</code></p>
    </div>

    <div class="auth-footer">
      <span>Belum punya akun?</span>
      <a href="{{ route('frontend.signup') }}">Daftar di sini</a>
    </div>
  </form>
</div>

<footer class="footer">
  <div class="container footer-grid">
    <div>
      <h3>🎬 PT. Winnicode Garuda Teknologi </h3>
      <p>Portal sinema terbaik Anda</p>
      <p class="copyright">© 2026 PT. Winnicode Garuda Teknologi  — Hak cipta dilindungi</p>
    </div>

    <div>
      <h3>Kategori</h3>
      <ul>
        <li>Horor</li>
        <li>Drama</li>
        <li>Romantis</li>
        <li>Aksi</li>
      </ul>
    </div>

    <div>
      <h3>Tentang</h3>
      <ul>
        <li>Tentang Kami</li>
        <li>Karir</li>
        <li>Media Kit</li>
      </ul>
    </div>

    <div>
      <h3>Hubungi</h3>
      <div class="social-media">
        <div class="social-item"><i class="fab fa-instagram"></i><span>@garudateknologi_film</span></div>
        <div class="social-item"><i class="fab fa-twitter"></i><span>@garudateknologi_film</span></div>
        <div class="social-item"><i class="fas fa-envelope"></i><span>info@garudateknologifilm.com</span></div>
      </div>
    </div>
  </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const dropbtn = document.getElementById('dropbtn');
  const dropdownMenu = document.getElementById('dropdownMenu');

  dropbtn?.addEventListener('click', function (event) {
    event.stopPropagation();
    dropdownMenu?.classList.toggle('show');
  });

  document.addEventListener('click', function () {
    dropdownMenu?.classList.remove('show');
  });

  const profileBtn = document.getElementById('profileBtn');

  profileBtn?.addEventListener('click', function () {
    @auth
      window.location.href = "{{ route('frontend.profile') }}";
    @else
      window.location.href = "{{ route('frontend.signup') }}";
    @endauth
  });
});
</script>

</body>
</html>