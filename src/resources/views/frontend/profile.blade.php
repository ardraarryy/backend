<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Profil Saya | PT. Winnicode Garuda Teknologi </title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('front/styles.css') }}">

<style>
.profile-page {
  min-height: calc(100vh - 300px);
  padding: 60px 20px;
}

.profile-container {
  max-width: 1000px;
  margin: 0 auto;
}

.profile-card {
  background: rgba(15, 23, 42, 0.95);
  backdrop-filter: blur(15px);
  border-radius: 32px;
  overflow: hidden;
  border: 1px solid rgba(236, 72, 153, 0.3);
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
  transition: all 0.3s ease;
  animation: fadeInUp 0.6s ease;
}

.profile-card:hover {
  transform: translateY(-5px);
  border-color: rgba(236, 72, 153, 0.6);
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

.profile-header {
  background: linear-gradient(135deg, rgba(236, 72, 153, 0.15), rgba(244, 114, 182, 0.05));
  padding: 50px;
  text-align: center;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.profile-avatar {
  width: 130px;
  height: 130px;
  background: linear-gradient(135deg, #ec4899, #f472b6);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 54px;
  font-weight: 800;
  color: white;
  margin: 0 auto 20px;
  box-shadow: 0 10px 30px rgba(236, 72, 153, 0.3);
  border: 3px solid rgba(255, 255, 255, 0.2);
  overflow: hidden;
}

.profile-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.profile-name {
  font-size: 1.8rem;
  font-weight: 800;
  background: linear-gradient(135deg, #ffffff, #f472b6);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  margin-bottom: 8px;
}

.profile-email {
  font-size: 1rem;
  color: rgba(255, 255, 255, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.profile-email i {
  color: #f472b6;
}

.member-since {
  font-size: 0.75rem;
  color: rgba(255, 255, 255, 0.4);
  margin-top: 10px;
}

.profile-body {
  padding: 40px;
}

.info-section {
  margin-bottom: 35px;
}

.info-title {
  font-size: 1.1rem;
  font-weight: 700;
  color: #f472b6;
  margin-bottom: 20px;
  padding-bottom: 10px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  display: flex;
  align-items: center;
  gap: 10px;
}

.info-row-profile {
  display: flex;
  margin-bottom: 18px;
  padding: 12px 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.info-row-profile:last-child {
  border-bottom: none;
}

.info-label {
  width: 160px;
  color: rgba(255, 255, 255, 0.6);
  font-size: 0.85rem;
  font-weight: 500;
}

.info-value {
  flex: 1;
  color: white;
  font-weight: 500;
}

.role-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(236, 72, 153, 0.18);
  border: 1px solid rgba(236, 72, 153, 0.3);
  color: #f472b6;
  padding: 6px 14px;
  border-radius: 999px;
  font-size: 0.78rem;
  font-weight: 700;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-bottom: 40px;
}

.stat-card {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 20px;
  padding: 20px;
  text-align: center;
  border: 1px solid rgba(255, 255, 255, 0.08);
  cursor: default;
  pointer-events: none;
}

.stat-card i {
  font-size: 2rem;
  color: #f472b6;
  margin-bottom: 10px;
}

.stat-card .stat-number {
  font-size: 1.5rem;
  font-weight: 800;
  color: white;
}

.stat-card .stat-label {
  font-size: 0.7rem;
  color: rgba(255, 255, 255, 0.5);
  margin-top: 5px;
}

.profile-actions {
  display: flex;
  gap: 15px;
  margin-top: 30px;
  padding-top: 20px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.profile-actions > * {
  flex: 1;
}

.profile-actions form {
  flex: 1;
  display: flex;
}

.btn-danger {
  width: 100%;
  padding: 14px;
  background: rgba(255, 107, 107, 0.15);
  border: 1px solid #ff6b6b;
  border-radius: 40px;
  color: #ff6b6b;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-danger:hover {
  background: #ff6b6b;
  color: white;
}

.btn-primary-soft {
  width: 100%;
  padding: 14px;
  background: rgba(236, 72, 153, 0.15);
  border: 1px solid rgba(236, 72, 153, 0.45);
  border-radius: 40px;
  color: #f472b6;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  text-decoration: none;
}

.btn-primary-soft:hover {
  background: linear-gradient(135deg, #ec4899, #f472b6);
  color: white;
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

@media (max-width: 768px) {
  .profile-header { padding: 30px; }
  .profile-body { padding: 25px; }
  .profile-name { font-size: 1.4rem; }
  .profile-avatar { width: 100px; height: 100px; font-size: 42px; }
  .info-row-profile { flex-direction: column; }
  .info-label { width: 100%; margin-bottom: 8px; }
  .stats-grid { grid-template-columns: 1fr; gap: 12px; }
  .profile-actions { flex-direction: column; }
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

      <a
        href="{{ route('frontend.profile') }}"
        class="profile"
        id="profileBtn"
        style="cursor: pointer; text-decoration: none;"
      >
        <i class="fas fa-user-circle"></i>
        <span>{{ $user->name }}</span>
      </a>
    </div>
  </div>
</header>

<div class="container">
  <a href="{{ route('frontend.home') }}" class="back-btn">
    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
  </a>
</div>

@php
  $roleName = $user->roles->first()?->name ?? 'pembaca';

  $roleLabel = match ($roleName) {
      'super_admin' => 'Super Admin',
      'admin' => 'Admin',
      'penulis' => 'Penulis',
      'pembaca' => 'Pembaca',
      default => ucfirst(str_replace('_', ' ', $roleName)),
  };

  $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<div class="profile-page">
  <div class="profile-container">
    <div class="profile-card">
      <div class="profile-header">
        <div class="profile-avatar">
          @if ($user->avatar_url)
            <img src="{{ asset('storage/' . $user->avatar_url) }}" alt="{{ $user->name }}">
          @else
            {{ $initial }}
          @endif
        </div>

        <h1 class="profile-name">{{ $user->name }}</h1>

        <div class="profile-email">
          <i class="fas fa-envelope"></i>
          {{ $user->email }}
        </div>

        <div class="member-since">
          <i class="far fa-calendar-alt"></i>
          Bergabung sejak {{ $user->created_at?->format('d M Y') }}
        </div>
      </div>

      <div class="profile-body">
        <div class="stats-grid">
          <div class="stat-card">
            <i class="fas fa-comment"></i>
            <div class="stat-number">{{ $commentsCount ?? 0 }}</div>
            <div class="stat-label">Total Komentar</div>
          </div>

          <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <div class="stat-number">{{ $approvedCommentsCount ?? 0 }}</div>
            <div class="stat-label">Komentar Disetujui</div>
          </div>

          <div class="stat-card">
            <i class="fas fa-user-shield"></i>
            <div class="stat-number">{{ $roleLabel }}</div>
            <div class="stat-label">Role Akun</div>
          </div>
        </div>

        <div class="info-section">
          <div class="info-title">
            <i class="fas fa-user-circle"></i>
            Informasi Akun
          </div>

          <div class="info-row-profile">
            <div class="info-label">
              <i class="fas fa-user"></i> Nama
            </div>
            <div class="info-value">{{ $user->name }}</div>
          </div>

          <div class="info-row-profile">
            <div class="info-label">
              <i class="fas fa-envelope"></i> Email
            </div>
            <div class="info-value">{{ $user->email }}</div>
          </div>

          <div class="info-row-profile">
            <div class="info-label">
              <i class="fas fa-user-tag"></i> Role
            </div>
            <div class="info-value">
              <span class="role-badge">
                <i class="fas fa-shield-alt"></i>
                {{ $roleLabel }}
              </span>
            </div>
          </div>

          <div class="info-row-profile">
            <div class="info-label">
              <i class="far fa-calendar"></i> Tanggal Daftar
            </div>
            <div class="info-value">
              {{ $user->created_at?->format('d M Y H:i') }}
            </div>
          </div>
        </div>

       <div class="profile-actions">

          <form method="POST" action="{{ route('frontend.logout') }}" style="flex: 1; display: flex;">
            @csrf
            <button type="submit" class="btn-danger" style="width: 100%;">
              <i class="fas fa-sign-out-alt"></i>
              Keluar
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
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
        <div class="social-item">
          <i class="fab fa-instagram"></i>
          <span>@garudateknologi_film</span>
        </div>

        <div class="social-item">
          <i class="fab fa-twitter"></i>
          <span>@garudateknologi_film</span>
        </div>

        <div class="social-item">
          <i class="fas fa-envelope"></i>
          <span>info@garudateknologifilm.com</span>
        </div>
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
});
</script>

</body>
</html>