<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ $article->meta_title ?: $article->title }} | Info Rilis Film</title>
<meta name="description" content="{{ $article->meta_description ?: $article->excerpt }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('front/styles.css') }}">

<style>
.rilis-wrapper {
  max-width: 1100px;
  margin: 40px auto;
}

.rilis-card {
  background: rgba(15, 23, 42, 0.95);
  backdrop-filter: blur(15px);
  border-radius: 32px;
  overflow: hidden;
  border: 1px solid rgba(236, 72, 153, 0.3);
  box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
}

.rilis-hero {
  position: relative;
  width: 100%;
  height: 550px;
  overflow: hidden;
}

.rilis-poster {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.rilis-poster-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 220px;
  background: linear-gradient(to top, rgba(0,0,0,0.92), transparent);
  pointer-events: none;
}

.rilis-category {
  position: absolute;
  top: 25px;
  left: 25px;
  background: linear-gradient(135deg, #ec4899, #f472b6);
  padding: 8px 20px;
  border-radius: 40px;
  font-size: 0.75rem;
  font-weight: 700;
  color: white;
  letter-spacing: 1px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
  z-index: 2;
}

.rilis-body {
  padding: 48px;
}

.rilis-title {
  font-size: 2.5rem;
  font-weight: 800;
  margin-bottom: 20px;
  line-height: 1.25;
  background: linear-gradient(135deg, #ffffff, #f472b6);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.release-date-badge {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: linear-gradient(135deg, #ec4899, #f472b6);
  padding: 10px 24px;
  border-radius: 50px;
  font-size: 0.9rem;
  font-weight: 700;
  margin-bottom: 25px;
  color: white;
  box-shadow: 0 5px 20px rgba(236,72,153,0.3);
}

.rilis-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
  padding-bottom: 25px;
  border-bottom: 1px solid rgba(255,255,255,0.1);
  margin-bottom: 35px;
}

.rilis-meta span {
  display: flex;
  align-items: center;
  gap: 10px;
  color: rgba(255,255,255,0.6);
  font-size: 0.85rem;
}

.rilis-meta i {
  color: #f472b6;
}

.trailer-box {
  background: linear-gradient(135deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2));
  border-radius: 28px;
  overflow: hidden;
  margin: 35px 0;
  border: 1px solid rgba(255,255,255,0.1);
}

.trailer-box h4 {
  padding: 20px 25px 0;
  margin-bottom: 0;
  display: flex;
  align-items: center;
  gap: 12px;
  color: #ffffff;
  font-size: 1.2rem;
}

.trailer-box h4 i {
  color: #f472b6;
  font-size: 1.3rem;
}

.trailer-video {
  aspect-ratio: 16/9;
  width: 100%;
  margin-top: 20px;
}

.trailer-video iframe {
  width: 100%;
  height: 100%;
  border: none;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
  margin: 30px 0;
}

.info-grid-item {
  background: rgba(236, 72, 153, 0.1);
  border-radius: 20px;
  padding: 18px;
  border: 1px solid rgba(236, 72, 153, 0.2);
}

.info-grid-item .label {
  font-size: 0.7rem;
  color: rgba(255,255,255,0.5);
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 8px;
}

.info-grid-item .value {
  font-size: 1rem;
  font-weight: 600;
  color: #ffffff;
}

.artist-box {
  background: rgba(236, 72, 153, 0.1);
  padding: 25px;
  border-radius: 24px;
  margin: 30px 0;
  border: 1px solid rgba(236, 72, 153, 0.2);
}

.artist-box h4 {
  color: #f472b6;
  margin-bottom: 18px;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.artist-list {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}

.artist-tag {
  background: rgba(236, 72, 153, 0.2);
  color: #f472b6;
  padding: 8px 18px;
  border-radius: 40px;
  font-size: 0.85rem;
  font-weight: 500;
  transition: all 0.3s ease;
  border: 1px solid rgba(236, 72, 153, 0.3);
  text-decoration: none;
}

.artist-tag:hover {
  background: rgba(236, 72, 153, 0.4);
  transform: translateY(-2px);
}

.synopsis-box {
  background: rgba(236, 72, 153, 0.05);
  padding: 28px;
  border-radius: 24px;
  margin: 30px 0;
  border-left: 4px solid #f472b6;
}

.synopsis-box h4 {
  color: #f472b6;
  margin-bottom: 15px;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.synopsis-box p {
  line-height: 1.8;
  color: rgba(255,255,255,0.85);
  font-size: 1rem;
  text-align: justify;
}

.long-info-panel {
  background: rgba(236, 72, 153, 0.05);
  border-radius: 24px;
  padding: 28px;
  margin: 30px 0;
}

.long-info-panel h4 {
  color: #f472b6;
  margin-bottom: 20px;
  font-size: 1.1rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.long-info-panel,
.long-info-panel p,
.long-info-panel li {
  line-height: 1.8;
  color: rgba(255,255,255,0.85);
}

.long-info-panel p {
  margin-bottom: 15px;
  text-align: justify;
}

.long-info-panel ul,
.long-info-panel ol {
  margin-left: 25px;
  margin-top: 15px;
}

.back-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  padding: 12px 28px;
  border-radius: 50px;
  text-decoration: none;
  color: #ffffff;
  margin-bottom: 25px;
  transition: all 0.3s ease;
  border: 1px solid rgba(255,255,255,0.15);
  font-weight: 500;
}

.back-btn:hover {
  background: linear-gradient(135deg, #ec4899, #f472b6);
  transform: translateX(-5px);
  border-color: transparent;
}

.share-section {
  margin-top: 40px;
  padding-top: 25px;
  border-top: 1px solid rgba(255,255,255,0.1);
  display: flex;
  align-items: center;
  gap: 15px;
  flex-wrap: wrap;
}

.share-label {
  color: rgba(255,255,255,0.6);
  font-size: 0.85rem;
}

.share-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.15);
  color: white;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
}

.share-btn:hover {
  transform: translateY(-3px);
}

.share-btn.facebook:hover { background: #1877f2; }
.share-btn.twitter:hover { background: #1da1f2; }
.share-btn.whatsapp:hover { background: #25d366; }

@media (max-width: 768px) {
  .rilis-body { padding: 30px; }
  .rilis-title { font-size: 1.8rem; }
  .rilis-hero { height: 350px; }
  .info-grid { grid-template-columns: 1fr; }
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

        @foreach ($categories as $item)
          <a href="{{ route('frontend.category.show', $item->slug) }}" data-cat="{{ $item->slug }}">
            <i class="fas fa-film"></i> {{ $item->name }}
          </a>
        @endforeach
      </div>
    </div>

    <div class="nav-right">
      <div class="search">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Cari berita, artis, film...">
      </div>

      <div class="profile" id="profileBtn" style="cursor: pointer;">
        <i class="fas fa-user-circle"></i>
        <span id="profileName">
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

@php
  $defaultImage = 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format';

  $trailerUrl = $article->trailer_url;

  if ($trailerUrl && str_contains($trailerUrl, 'watch?v=')) {
      $trailerUrl = str_replace('watch?v=', 'embed/', $trailerUrl);
  }

  if ($trailerUrl && str_contains($trailerUrl, 'youtu.be/')) {
      $videoId = str($trailerUrl)->after('youtu.be/')->before('?');
      $trailerUrl = 'https://www.youtube.com/embed/' . $videoId;
  }
@endphp

<div class="container">
  <a href="{{ route('frontend.home') }}" class="back-btn">
    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
  </a>

  <div class="rilis-wrapper" id="rilisWrapper">
    <article class="rilis-card">
      <div class="rilis-hero">
        <img
          class="rilis-poster"
          src="{{ $article->image ? asset('storage/' . $article->image) : $defaultImage }}"
          alt="{{ $article->title }}"
        >

        <div class="rilis-poster-overlay"></div>

        <div class="rilis-category">
          <i class="fas fa-ticket-alt"></i>
          {{ $article->category?->name ?? 'Rilis Film' }}
        </div>
      </div>

      <div class="rilis-body">
        <h1 class="rilis-title">{{ $article->title }}</h1>

        @if ($article->release_date)
          <div class="release-date-badge">
            <i class="fas fa-calendar-alt"></i>
            Rilis {{ $article->release_date->format('d M Y') }}
          </div>
        @endif

        <div class="rilis-meta">
          <span>
            <i class="fas fa-user"></i>
            Sutradara: {{ $article->director ?: 'Belum tersedia' }}
          </span>

          <span>
            <i class="fas fa-clock"></i>
            {{ $article->duration ?: 'Durasi belum tersedia' }}
          </span>

          <span>
            <i class="fas fa-star"></i>
            {{ $article->rating ?: 'Rating belum tersedia' }}
          </span>

          <span>
            <i class="far fa-eye"></i>
            {{ number_format($article->views) }} views
          </span>
        </div>

        @if ($trailerUrl)
          <div class="trailer-box">
            <h4>
              <i class="fas fa-play"></i>
              Trailer Resmi
            </h4>

            <div class="trailer-video">
              <iframe
                src="{{ $trailerUrl }}"
                title="Trailer {{ $article->title }}"
                allowfullscreen>
              </iframe>
            </div>
          </div>
        @endif

        <div class="info-grid">
          <div class="info-grid-item">
            <div class="label">Sutradara</div>
            <div class="value">{{ $article->director ?: '-' }}</div>
          </div>

          <div class="info-grid-item">
            <div class="label">Produser</div>
            <div class="value">{{ $article->producer ?: '-' }}</div>
          </div>

          <div class="info-grid-item">
            <div class="label">Durasi</div>
            <div class="value">{{ $article->duration ?: '-' }}</div>
          </div>

          <div class="info-grid-item">
            <div class="label">Rating Usia</div>
            <div class="value">{{ $article->rating ?: '-' }}</div>
          </div>

          <div class="info-grid-item">
            <div class="label">Kategori</div>
            <div class="value">{{ $article->category?->name ?? '-' }}</div>
          </div>

          <div class="info-grid-item">
            <div class="label">Tanggal Publish</div>
            <div class="value">{{ $article->published_at?->format('d M Y') ?? '-' }}</div>
          </div>
        </div>

        @if ($article->cast)
          <div class="artist-box">
            <h4>
              <i class="fas fa-users"></i>
              Pemeran
            </h4>

            <div class="artist-list">
              @foreach (explode(',', $article->cast) as $cast)
                <span class="artist-tag">{{ trim($cast) }}</span>
              @endforeach
            </div>
          </div>
        @endif

        @if ($article->tags->count())
          <div class="artist-box">
            <h4>
              <i class="fas fa-tags"></i>
              Topik Terkait
            </h4>

            <div class="artist-list">
              @foreach ($article->tags as $tag)
                <a href="{{ route('frontend.tag.show', $tag->slug) }}" class="artist-tag">
                  {{ $tag->name }}
                </a>
              @endforeach
            </div>
          </div>
        @endif

        @if ($article->excerpt)
          <div class="synopsis-box">
            <h4>
              <i class="fas fa-align-left"></i>
              Sinopsis
            </h4>

            <p>{{ $article->excerpt }}</p>
          </div>
        @endif

        <div class="long-info-panel">
          <h4>
            <i class="fas fa-info-circle"></i>
            Informasi Lengkap
          </h4>

          {!! $article->content !!}
        </div>

        @if (isset($relatedArticles) && $relatedArticles->count())
        <div class="related-section">
          <h3>
            <i class="fas fa-tags"></i>
            Konten dengan Topik Terkait
          </h3>

          <div class="related-grid">
            @foreach ($relatedArticles as $related)
              <a href="{{ $related->type === 'release'
                  ? route('frontend.release.show', $related->slug)
                  : route('frontend.article.show', $related->slug) }}"
                class="related-card">

                <img
                  src="{{ $related->image ? asset('storage/' . $related->image) : 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format' }}"
                  alt="{{ $related->title }}"
                >

                <div class="related-card-content">
                  <span>
                    {{ $related->type === 'release' ? 'Rilis Film' : ($related->category?->name ?? 'Entertainment') }}
                  </span>

                  <h4>{{ $related->title }}</h4>
                </div>
              </a>
            @endforeach
          </div>
        </div>
      @endif

        <div class="share-section">
          <span class="share-label">Bagikan:</span>

          <a class="share-btn facebook"
             href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
             target="_blank"
             rel="noopener">
            <i class="fab fa-facebook-f"></i>
          </a>

          <a class="share-btn twitter"
             href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($article->title) }}"
             target="_blank"
             rel="noopener">
            <i class="fab fa-twitter"></i>
          </a>

          <a class="share-btn whatsapp"
             href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->fullUrl()) }}"
             target="_blank"
             rel="noopener">
            <i class="fab fa-whatsapp"></i>
          </a>
        </div>
      </div>
    </article>
  </div>
</div>

<footer class="footer">
  <div class="container footer-grid">
    <div>
      <h3>🎬 PT. Winnicode Garuda Teknologi </h3>
      <p>Portal sinema terbaik Anda</p>
      <p class="copyright">© 2026 PT. Winnicode Garuda Teknologi — Hak cipta dilindungi</p>
    </div>

    <div>
      <h3>Kategori</h3>
      <ul>
        @forelse ($categories->take(6) as $item)
          <li>
            <a href="{{ route('frontend.category.show', $item->slug) }}" style="color: inherit; text-decoration: none;">
              {{ $item->name }}
            </a>
          </li>
        @empty
          <li>Belum ada kategori</li>
        @endforelse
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
          <span>@agarudateknologi_film</span>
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