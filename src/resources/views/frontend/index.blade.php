<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

<title>
  @if (isset($category))
    {{ $category->name }} | PT. Winnicode Garuda Teknologi 
  @elseif (isset($tag))
    {{ $tag->name }} | PT. Winnicode Garuda Teknologi 
  @else
    PT. Winnicode Garuda Teknologi | Portal Berita Film Terkini
  @endif
</title>

<meta name="description" content="Portal berita film dan entertainment terkini. Berita film, jadwal rilis, ulasan, wawancara, dan topik populer.">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('front/styles.css') }}">
<link rel="preload" as="image" href="https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format">

<style>
  .logo-link {
    text-decoration: none;
  }

  .news-card a {
    display: block;
    text-decoration: none;
    color: inherit;
  }

  .empty-state {
    grid-column: 1 / -1;
    background: rgba(30, 30, 50, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 32px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.2);
    color: rgba(255,255,255,0.8);
  }

  .pagination-wrapper {
    margin: 24px 0 40px;
    display: flex;
    justify-content: center;
  }

  .pagination-wrapper nav {
    display: flex;
    justify-content: center;
  }

  .breaking-scroll a {
    color: white;
    text-decoration: none;
  }

  .tag {
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .tag-count {
    opacity: .75;
    font-size: .68rem;
  }

  .trending-slide a {
    text-decoration: none;
  }

  .trending-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    color: rgba(255,255,255,0.65);
    font-size: .68rem;
    margin-bottom: 12px;
  }

  .trending-meta span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }

  .search {
    text-decoration: none;
  }

  .release-carousel-wrapper {
    position: relative;
    margin-top: 24px;
  }

  .release-carousel-viewport {
    overflow: hidden;
    width: 100%;
  }

  .release-carousel-track {
    display: flex;
    transition: transform 0.45s ease;
    will-change: transform;
  }

  .release-page {
    min-width: 100%;
    flex: 0 0 100%;
  }

  .release-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
  }

  .release-controls {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 14px;
    margin-top: 26px;
  }

  .release-nav {
    position: static;
    width: 44px;
    height: 44px;
    border: 0;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.95);
    color: #111827;
    cursor: pointer;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
    transform: none;
  }

  .release-nav:hover {
    background: #ffffff;
  }

  .release-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .release-dot {
    width: 9px;
    height: 9px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.35);
    cursor: pointer;
    transition: 0.25s ease;
  }

  .release-dot.active {
    width: 26px;
    background: #ffffff;
  }

  @media (max-width: 992px) {
    .release-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 640px) {
    .release-grid {
      grid-template-columns: 1fr;
    }

    .release-controls {
      margin-top: 20px;
    }

    .release-nav {
      width: 40px;
      height: 40px;
    }
  }

.article-carousel-wrapper {
  position: relative;
  margin-top: 24px;
}

.article-carousel-viewport {
  overflow: hidden;
  width: 100%;
}

.article-carousel-track {
  display: flex;
  transition: transform 0.45s ease;
  will-change: transform;
}

.article-page {
  min-width: 100%;
  flex: 0 0 100%;
}

.article-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 24px;
}

.article-controls {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  margin-top: 26px;
}

.article-nav {
  width: 44px;
  height: 44px;
  border: 0;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.95);
  color: #111827;
  cursor: pointer;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
}

.article-nav:hover {
  background: #ffffff;
}

.article-dots {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.article-dot {
  width: 9px;
  height: 9px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.35);
  cursor: pointer;
  transition: 0.25s ease;
}

.article-dot.active {
  width: 26px;
  background: #ffffff;
}

@media (max-width: 992px) {
  .article-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 640px) {
  .article-grid {
    grid-template-columns: 1fr;
  }

  .article-controls {
    margin-top: 20px;
  }

  .article-nav {
    width: 40px;
    height: 40px;
  }
}
.ticket-nav{
    display: flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #ec4899, #f472b6);
    padding: 6px 16px;
    border-radius: 40px;
    cursor: pointer;
    transition: 0.2s;
    font-size: 0.8rem;
    font-weight: 500;
    color: #fff;
    text-decoration: none;
    border: none;
}

.ticket-nav:hover{
    opacity: 0.9;
    transform: scale(0.98);
    color: #fff;
}

.ticket-nav i{
    font-size: 0.8rem;
}

</style>
</head>

<body>

<header class="header">
  <div class="container nav">
    <a href="{{ route('frontend.home') }}" class="logo logo-link">
      🎬 PT. Winnicode Garuda Teknologi 
    </a>

    <div class="dropdown-category">
      <button class="dropbtn" id="dropbtn" type="button">
        <i class="fas fa-film"></i>
        {{ isset($category) ? $category->name : 'Semua Berita' }}
        <i class="fas fa-chevron-down"></i>
      </button>

      <div class="dropdown-content" id="dropdownMenu">
        <a href="{{ route('frontend.home') }}"
           data-cat="all"
           class="{{ ! isset($category) ? 'active-cat' : '' }}">
          <i class="fas fa-newspaper"></i> Semua Berita
        </a>

        @foreach ($categories as $item)
          <a href="{{ route('frontend.category.show', $item->slug) }}"
             data-cat="{{ $item->slug }}"
             class="{{ isset($category) && $category->id === $item->id ? 'active-cat' : '' }}">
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

    <a href="{{ route('frontend.ticket.index') }}" class="ticket-nav">
    <i class="fas fa-ticket-alt"></i>
    <span>Tiket Film</span>
</a>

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

<section class="breaking">
  <div class="breaking-scroll">
    <span>🔥 BREAKING NEWS</span>

    @forelse ($breakingArticles as $breaking)
      <a href="{{ $breaking->type === 'release'
          ? route('frontend.release.show', $breaking->slug)
          : route('frontend.article.show', $breaking->slug) }}">
        {{ $breaking->title }}
      </a>
      <span>•</span>
    @empty
      <span>Belum ada breaking news</span>
      <span>•</span>
      <span>Tambahkan artikel dengan status Breaking dari Filament</span>
    @endforelse
  </div>
</section>

<section class="hero-portal container">
  <div class="portal-welcome">
    <span class="portal-badge">
      @if (isset($category))
        KATEGORI {{ strtoupper($category->name) }}
      @elseif (isset($tag))
        TAG {{ strtoupper($tag->name) }}
      @else
        PORTAL BERITA FILM
      @endif
    </span>

    <h1>Winnicode Garuda Film & Entertainment</h1>

    <p class="portal-tagline">
      @if (isset($category))
        Kumpulan berita terbaru dari kategori {{ $category->name }}.
      @elseif (isset($tag))
        Kumpulan berita dan artikel dengan topik {{ $tag->name }}.
      @else
        Berita terupdate seputar dunia film, serial, dan hiburan. Wawancara eksklusif dengan para sineas, ulasan jujur, dan informasi rilis film terkini.
      @endif
    </p>

    <div class="portal-stats">
      <div class="stat">
        <span>{{ number_format($stats['articles'] ?? 0, 0, ',', '.') }}</span>
        <span>Total Artikel</span>
      </div>

      <div class="stat">
        <span>{{ number_format($stats['trending'] ?? 0, 0, ',', '.') }}</span>
        <span>Trending</span>
      </div>

      <div class="stat">
        <span>{{ number_format($stats['categories'] ?? 0, 0, ',', '.') }}</span>
        <span>Kategori</span>
      </div>
    </div>
  </div>

  <div class="portal-highlight">
    <div class="highlight-label">
      <i class="fas fa-fire"></i> TRENDING TOPIK HARI INI
    </div>

    <div class="trending-slider-wrapper">
      <button class="slide-nav prev-slide" type="button">
        <i class="fas fa-chevron-left"></i>
      </button>

      <div class="trending-slider-container">
        <div class="trending-slides" id="trendingSlides">
          @forelse ($trendingArticles as $article)
            <div class="trending-slide">
              <span class="trending-release">
                {{ $article->category?->name ?? 'Entertainment' }}
              </span>

              <a href="{{ $article->type === 'release'
                  ? route('frontend.release.show', $article->slug)
                  : route('frontend.article.show', $article->slug) }}">
                <h3 class="trending-title">{{ $article->title }}</h3>
              </a>

              <div class="trending-meta">
                <span>
                  <i class="far fa-user"></i>
                  {{ $article->user?->name ?? 'Admin' }}
                </span>

                <span>
                  <i class="far fa-calendar"></i>
                  {{ $article->published_at?->format('d M Y') }}
                </span>

                <span>
                  <i class="far fa-eye"></i>
                  {{ number_format($article->views) }}
                </span>
              </div>

              <p class="trending-desc">
                {{ $article->excerpt ?: str($article->content)->stripTags()->limit(130) }}
              </p>

              <a href="{{ $article->type === 'release'
                  ? route('frontend.release.show', $article->slug)
                  : route('frontend.article.show', $article->slug) }}"
                 class="trending-btn">
                Baca Selengkapnya
              </a>
            </div>
          @empty
            <div class="trending-slide">
              <span class="trending-release">TRENDING</span>
              <h3 class="trending-title">Belum ada trending topic.</h3>
              <p class="trending-desc">
                Tandai artikel sebagai trending dari Filament agar tampil di bagian ini.
              </p>
            </div>
          @endforelse
        </div>
      </div>

      <button class="slide-nav next-slide" type="button">
        <i class="fas fa-chevron-right"></i>
      </button>
    </div>

    <div class="slide-dots" id="slideDots">
      @foreach ($trendingArticles as $article)
        <span class="dot {{ $loop->first ? 'active' : '' }}" data-slide="{{ $loop->index }}"></span>
      @endforeach
    </div>
  </div>
</section>

<div class="container">
  <div class="info-row">
    <div class="info-card">
      <div class="info-icon"><i class="fas fa-microphone-alt"></i></div>
      <div class="info-text">
        <h4>Wawancara Artis</h4>
        <p>Eksklusif dengan bintang film</p>
      </div>
    </div>

    <div class="info-card">
      <div class="info-icon"><i class="fas fa-calendar-alt"></i></div>
      <div class="info-text">
        <h4>Jadwal Rilis</h4>
        <p>Bioskop & OTT</p>
      </div>
    </div>

    <div class="info-card">
      <div class="info-icon"><i class="fas fa-star"></i></div>
      <div class="info-text">
        <h4>Ulasan Film</h4>
        <p>Kritik & opini redaksi</p>
      </div>
    </div>

    <div class="info-card">
      <div class="info-icon"><i class="fas fa-video"></i></div>
      <div class="info-text">
        <h4>Behind The Scene</h4>
        <p>Dibalik layar produksi</p>
      </div>
    </div>
  </div>
</div>

@if (isset($latestReleases) && $latestReleases->count())
  <div class="container" id="info-rilis">
    <div class="section-header">
      <h2>
        <i class="fas fa-calendar-alt"></i>
        Info Rilis Film
      </h2>
      <p>Jadwal dan informasi film terbaru yang akan tayang di bioskop maupun platform digital</p>
    </div>

    <div class="release-carousel-wrapper">
      <div class="release-carousel-viewport">
        <div class="release-carousel-track" id="releaseCarouselTrack">
          @foreach ($latestReleases->chunk(6) as $releaseChunk)
            <div class="release-page">
              <div class="release-grid">
                @foreach ($releaseChunk as $release)
                  <div class="news-card" data-title="{{ strtolower($release->title) }}">
                    <a href="{{ route('frontend.release.show', $release->slug) }}">
                      <img
                        src="{{ $release->image ? asset('storage/' . $release->image) : 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1920&auto=format' }}"
                        alt="{{ $release->title }}"
                        class="news-img"
                      >

                      <div class="news-content">
                        <span class="news-category">
                          {{ $release->category?->name ?? 'Rilis Film' }}
                        </span>

                        <span class="release-badge">RILIS</span>

                        <h3 class="news-title">{{ $release->title }}</h3>

                        <div class="news-dates">
                          <span>
                            <i class="fas fa-calendar-alt"></i>
                            Rilis:
                            {{ $release->release_date?->format('d M Y') ?? 'Segera' }}
                          </span>

                          <span>
                            <i class="far fa-eye"></i>
                            {{ number_format($release->views) }}
                          </span>
                        </div>

                        @if ($release->cast)
                          <div class="news-artist">
                            Pemeran:
                            <span>{{ str($release->cast)->limit(45) }}</span>
                          </div>
                        @else
                          <div class="news-artist">
                            Sutradara:
                            <span>{{ $release->director ?: 'Belum tersedia' }}</span>
                          </div>
                        @endif

                        <p class="news-desc">
                          {{ $release->excerpt ?: str($release->content)->stripTags()->limit(140) }}
                        </p>
                      </div>
                    </a>
                  </div>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </div>

      @if ($latestReleases->count() > 6)
        <div class="release-controls">
          <button class="release-nav release-prev" type="button" aria-label="Sebelumnya">
            <i class="fas fa-chevron-left"></i>
          </button>

          <div class="release-dots" id="releaseDots">
            @foreach ($latestReleases->chunk(6) as $releaseChunk)
              <span class="release-dot {{ $loop->first ? 'active' : '' }}" data-release-slide="{{ $loop->index }}"></span>
            @endforeach
          </div>

          <button class="release-nav release-next" type="button" aria-label="Berikutnya">
            <i class="fas fa-chevron-right"></i>
          </button>
        </div>
      @endif
    </div>
  </div>
@endif

<div class="container">
  <div class="section-header">
    <h2>
      <i class="fas fa-ticket-alt"></i>
      @if (isset($category))
        Kategori {{ $category->name }}
      @elseif (isset($tag))
        Topik {{ $tag->name }}
      @else
        Kabar Terkini
      @endif
    </h2>

    <p>Berita terbaru dari industri film Indonesia dan internasional</p>
  </div>
  <div class="article-carousel-wrapper">
  <div class="article-carousel-viewport">
    <div class="article-carousel-track" id="articleCarouselTrack">
      @forelse ($latestArticles->chunk(12) as $articleChunk)
        <div class="article-page">
          <div class="article-grid" id="newsGrid">
            @foreach ($articleChunk as $article)
              <div class="news-card" data-title="{{ strtolower($article->title) }}">
                <a href="{{ $article->type === 'release'
                    ? route('frontend.release.show', $article->slug)
                    : route('frontend.article.show', $article->slug) }}">

                  <img
                    src="{{ $article->image ? asset('storage/' . $article->image) : 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format' }}"
                    alt="{{ $article->title }}"
                    class="news-img"
                  >

                  <div class="news-content">
                    <span class="news-category">
                      {{ $article->category?->name ?? 'Entertainment' }}
                    </span>

                    @if ($article->type === 'release')
                      <span class="release-badge">RILIS</span>
                    @endif

                    <h3 class="news-title">{{ $article->title }}</h3>

                    <div class="news-dates">
                      <span>
                        <i class="far fa-calendar-alt"></i>
                        {{ $article->published_at?->format('d M Y') }}
                      </span>

                      <span>
                        <i class="far fa-eye"></i>
                        {{ number_format($article->views) }}
                      </span>
                    </div>

                    <div class="news-artist">
                      Penulis:
                      <span>{{ $article->user?->name ?? 'Admin' }}</span>
                    </div>

                    <p class="news-desc">
                      {{ $article->excerpt ?: str($article->content)->stripTags()->limit(140) }}
                    </p>
                  </div>
                </a>
              </div>
            @endforeach
          </div>
        </div>
      @empty
        <div class="empty-state">
          <h3>Belum ada artikel.</h3>
          <p>
            Tambahkan artikel dari Filament, lalu pastikan
            <strong>status = published</strong>,
            <strong>type = article</strong>,
            dan <strong>published_at</strong> sudah terisi.
          </p>
        </div>
      @endforelse
    </div>
  </div>

  @if ($latestArticles->count() > 12)
    <div class="article-controls">
      <button class="article-nav article-prev" type="button" aria-label="Sebelumnya">
        <i class="fas fa-chevron-left"></i>
      </button>

      <div class="article-dots" id="articleDots">
        @foreach ($latestArticles->chunk(12) as $articleChunk)
          <span class="article-dot {{ $loop->first ? 'active' : '' }}" data-article-slide="{{ $loop->index }}"></span>
        @endforeach
      </div>

      <button class="article-nav article-next" type="button" aria-label="Berikutnya">
        <i class="fas fa-chevron-right"></i>
      </button>
    </div>
  @endif
  </div>
</div>

<div class="container tags-section">
  <div class="tags-header">
    <h3><i class="fas fa-tags"></i> Topik Populer</h3>
  </div>

  <div class="tags-wrapper" id="tagsList">
    @forelse ($popularTags as $tagItem)
      <a href="{{ route('frontend.tag.show', $tagItem->slug) }}" class="tag">
        <i class="fas fa-tag"></i>
        {{ $tagItem->name }}
        <!-- <span class="tag-count">({{ $tagItem->articles_count }})</span> -->
      </a>
    @empty
      <span class="tag">Belum ada tag</span>
    @endforelse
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

  const profileBtn = document.getElementById('profileBtn');

  profileBtn?.addEventListener('click', function () {
    @auth
      window.location.href = "{{ route('frontend.profile') }}";
    @else
      window.location.href = "{{ route('frontend.signup') }}";
    @endauth
  });

  const slidesWrapper = document.getElementById('trendingSlides');
  const slides = document.querySelectorAll('.trending-slide');
  const dots = document.querySelectorAll('.dot');
  const prevBtn = document.querySelector('.prev-slide');
  const nextBtn = document.querySelector('.next-slide');

  let currentSlide = 0;

  function showSlide(index) {
    if (!slidesWrapper || slides.length === 0) return;

    currentSlide = (index + slides.length) % slides.length;
    slidesWrapper.style.transform = `translateX(-${currentSlide * 100}%)`;

    dots.forEach((dot, i) => {
      dot.classList.toggle('active', i === currentSlide);
    });
  }

  prevBtn?.addEventListener('click', function () {
    showSlide(currentSlide - 1);
  });

  nextBtn?.addEventListener('click', function () {
    showSlide(currentSlide + 1);
  });

  dots.forEach((dot, index) => {
    dot.addEventListener('click', function () {
      showSlide(index);
    });
  });

  if (slides.length > 1) {
    setInterval(function () {
      showSlide(currentSlide + 1);
    }, 5000);
  }

  showSlide(0);

  const searchInput = document.getElementById('searchInput');
  const cards = document.querySelectorAll('.news-card');

  searchInput?.addEventListener('input', function () {
    const keyword = this.value.toLowerCase().trim();

    cards.forEach(function (card) {
      const title = card.dataset.title || '';
      card.style.display = title.includes(keyword) ? 'block' : 'none';
    });
  });
});
</script>
<script>
const releaseTrack = document.getElementById('releaseCarouselTrack');
const releasePages = document.querySelectorAll('.release-page');
const releaseDots = document.querySelectorAll('.release-dot');
const releasePrevBtn = document.querySelector('.release-prev');
const releaseNextBtn = document.querySelector('.release-next');

let currentReleaseSlide = 0;

function showReleaseSlide(index) {
  if (!releaseTrack || releasePages.length === 0) return;

  currentReleaseSlide = (index + releasePages.length) % releasePages.length;
  releaseTrack.style.transform = `translateX(-${currentReleaseSlide * 100}%)`;

  releaseDots.forEach((dot, i) => {
    dot.classList.toggle('active', i === currentReleaseSlide);
  });
}

releasePrevBtn?.addEventListener('click', function () {
  showReleaseSlide(currentReleaseSlide - 1);
});

releaseNextBtn?.addEventListener('click', function () {
  showReleaseSlide(currentReleaseSlide + 1);
});

releaseDots.forEach((dot, index) => {
  dot.addEventListener('click', function () {
    showReleaseSlide(index);
  });
});

showReleaseSlide(0);
</script>
<script>
const articleTrack = document.getElementById('articleCarouselTrack');
const articlePages = document.querySelectorAll('.article-page');
const articleDots = document.querySelectorAll('.article-dot');
const articlePrevBtn = document.querySelector('.article-prev');
const articleNextBtn = document.querySelector('.article-next');

let currentArticleSlide = 0;

function showArticleSlide(index) {
  if (!articleTrack || articlePages.length === 0) return;

  currentArticleSlide = (index + articlePages.length) % articlePages.length;
  articleTrack.style.transform = `translateX(-${currentArticleSlide * 100}%)`;

  articleDots.forEach((dot, i) => {
    dot.classList.toggle('active', i === currentArticleSlide);
  });
}

articlePrevBtn?.addEventListener('click', function () {
  showArticleSlide(currentArticleSlide - 1);
});

articleNextBtn?.addEventListener('click', function () {
  showArticleSlide(currentArticleSlide + 1);
});

articleDots.forEach((dot, index) => {
  dot.addEventListener('click', function () {
    showArticleSlide(index);
  });
});

showArticleSlide(0);
</script>
</body>
</html>