<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>{{ $article->meta_title ?: $article->title }} | PT. Winnicode Garuda Teknologi </title>
<meta name="description" content="{{ $article->meta_description ?: $article->excerpt }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('front/styles.css') }}">

<style>
.article-wrapper {
  max-width: 1000px;
  margin: 40px auto;
}

.article-card {
  background: rgba(15, 23, 42, 0.95);
  backdrop-filter: blur(15px);
  border-radius: 32px;
  overflow: hidden;
  border: 1px solid rgba(236, 72, 153, 0.3);
  box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
}

.article-hero {
  position: relative;
  height: 480px;
  overflow: hidden;
}

.article-hero img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s ease;
}

.article-hero:hover img {
  transform: scale(1.05);
}

.article-hero-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 180px;
  background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
}

.article-category {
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

.article-category i {
  margin-right: 8px;
  font-size: 0.7rem;
}

.article-body {
  padding: 48px;
}

.article-title {
  font-size: 2.2rem;
  font-weight: 800;
  margin-bottom: 20px;
  line-height: 1.3;
  background: linear-gradient(135deg, #ffffff, #f472b6);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.article-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
  padding-bottom: 25px;
  border-bottom: 1px solid rgba(255,255,255,0.1);
  margin-bottom: 35px;
}

.article-meta span {
  display: flex;
  align-items: center;
  gap: 10px;
  color: rgba(255,255,255,0.6);
  font-size: 0.85rem;
}

.article-meta i {
  font-size: 1rem;
  color: #f472b6;
}

.artist-box {
  background: rgba(236, 72, 153, 0.1);
  backdrop-filter: blur(10px);
  padding: 25px;
  border-radius: 24px;
  margin: 35px 0;
  border: 1px solid rgba(236, 72, 153, 0.2);
}

.artist-box h4 {
  color: #f472b6;
  margin-bottom: 15px;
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
  padding: 6px 16px;
  border-radius: 40px;
  font-size: 0.8rem;
  font-weight: 500;
  transition: all 0.3s ease;
  border: 1px solid rgba(236, 72, 153, 0.3);
  text-decoration: none;
}

.artist-tag:hover {
  background: rgba(236, 72, 153, 0.4);
  transform: translateY(-2px);
}

.article-content {
  line-height: 1.9;
  color: rgba(255,255,255,0.85);
  font-size: 1.05rem;
}

.article-content p {
  margin-bottom: 25px;
  text-align: justify;
}

.article-content p:first-child::first-letter {
  font-size: 3rem;
  font-weight: 700;
  float: left;
  margin-right: 15px;
  line-height: 1;
  color: #f472b6;
}

.article-content h2,
.article-content h3 {
  font-size: 1.4rem;
  font-weight: 700;
  margin: 40px 0 20px;
  color: #f472b6;
}

.article-content h4 {
  font-size: 1.1rem;
  font-weight: 600;
  margin: 25px 0 15px;
  color: #ffffff;
}

.article-content ul,
.article-content ol {
  margin: 20px 0 20px 30px;
}

.article-content li {
  margin-bottom: 10px;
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

.comment-section {
  margin-top: 50px;
  padding-top: 35px;
  border-top: 1px solid rgba(255,255,255,0.1);
}

.comment-section h3 {
  margin-bottom: 25px;
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 1.3rem;
  color: #ffffff;
}

.comment-section h3 i {
  color: #f472b6;
}

.comment-form {
  display: flex;
  gap: 15px;
  margin-bottom: 35px;
  flex-wrap: wrap;
}

.comment-form input {
  flex: 1;
  min-width: 180px;
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.15);
  padding: 14px 20px;
  border-radius: 50px;
  color: #ffffff;
  font-size: 0.9rem;
  transition: all 0.3s ease;
}

.comment-form input:focus {
  outline: none;
  border-color: #f472b6;
  background: rgba(255,255,255,0.12);
}

.comment-form button {
  background: linear-gradient(135deg, #ec4899, #f472b6);
  border: none;
  padding: 14px 32px;
  border-radius: 50px;
  color: white;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 10px;
}

.comment-form button:hover {
  transform: scale(1.02);
  box-shadow: 0 5px 20px rgba(236,72,153,0.4);
}

.comment-item {
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  padding: 20px;
  margin-bottom: 20px;
  border: 1px solid rgba(255,255,255,0.08);
}

.comment-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
  gap: 15px;
}

.comment-name {
  font-weight: 700;
  color: #f472b6;
  display: flex;
  align-items: center;
  gap: 8px;
}

.comment-date {
  font-size: 0.7rem;
  color: rgba(255,255,255,0.4);
}

.comment-text {
  color: rgba(255,255,255,0.8);
  font-size: 0.95rem;
  line-height: 1.6;
  margin-bottom: 15px;
}

.reply-form {
  display: flex;
  margin-top: 15px;
  gap: 12px;
  flex-wrap: wrap;
}

.reply-form input {
  flex: 1;
  min-width: 180px;
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.15);
  padding: 10px 16px;
  border-radius: 40px;
  color: #ffffff;
}

.reply-form button {
  background: #f472b6;
  border: none;
  padding: 10px 20px;
  border-radius: 40px;
  color: white;
  cursor: pointer;
}

.replies {
  margin-left: 50px;
  margin-top: 15px;
  padding-left: 15px;
  border-left: 2px solid rgba(236,72,153,0.3);
}

.reply-item {
  background: rgba(255,255,255,0.03);
  border-radius: 16px;
  padding: 15px;
  margin-bottom: 12px;
  border: 1px solid rgba(255,255,255,0.05);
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

.related-section {
  margin-top: 45px;
  padding-top: 35px;
  border-top: 1px solid rgba(255,255,255,0.1);
}

.related-section h3 {
  color: #ffffff;
  margin-bottom: 20px;
  font-size: 1.3rem;
}

.related-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 20px;
}

.related-card {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 18px;
  overflow: hidden;
  text-decoration: none;
  color: inherit;
  transition: .3s;
}

.related-card:hover {
  transform: translateY(-4px);
  border-color: rgba(236,72,153,.5);
}

.related-card img {
  width: 100%;
  height: 160px;
  object-fit: cover;
}

.related-card-content {
  padding: 16px;
}

.related-card-content span {
  color: #f472b6;
  font-size: .72rem;
  font-weight: 700;
}

.related-card-content h4 {
  color: white;
  font-size: .95rem;
  line-height: 1.4;
  margin-top: 8px;
}

.alert-success {
  margin-bottom: 20px;
  color: #48bb78;
  background: rgba(72, 187, 120, 0.12);
  border: 1px solid rgba(72, 187, 120, 0.35);
  padding: 12px 16px;
  border-radius: 14px;
}

.alert-error {
  margin-bottom: 20px;
  color: #ff6b6b;
  background: rgba(255, 107, 107, 0.12);
  border: 1px solid rgba(255, 107, 107, 0.35);
  padding: 12px 16px;
  border-radius: 14px;
}

@media (max-width: 768px) {
  .article-body { padding: 30px; }
  .article-title { font-size: 1.6rem; }
  .article-hero { height: 350px; }
  .related-grid { grid-template-columns: 1fr; }
  .replies { margin-left: 15px; }
}

.ticket-nav{
    display: flex;
    align-items: center;
    gap: 6px;
    background: linear-gradient(135deg, #ec4899, #f472b6);
    padding: 6px 16px;
    border-radius: 40px;
    cursor: pointer;
    transition: .2s;
    font-size: .8rem;
    font-weight: 500;
    color: #fff;
    text-decoration: none;
    border: none;
}

.ticket-nav:hover{
    opacity: .9;
    transform: scale(.98);
    color: #fff;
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

        @if(isset($categories))
          @foreach ($categories as $item)
            <a href="{{ route('frontend.category.show', $item->slug) }}" data-cat="{{ $item->slug }}">
              <i class="fas fa-film"></i> {{ $item->name }}
            </a>
          @endforeach
        @endif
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

<div class="container">
  <a href="{{ route('frontend.home') }}" class="back-btn">
    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
  </a>

  <div class="article-wrapper" id="articleWrapper">
    <article class="article-card">
      <div class="article-hero">
        <img
          src="{{ $article->image ? asset('storage/' . $article->image) : 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format' }}"
          alt="{{ $article->title }}"
        >

        <div class="article-hero-overlay"></div>

        <div class="article-category">
          <i class="fas fa-film"></i>
          {{ $article->category?->name ?? 'Entertainment' }}
        </div>
      </div>

      <div class="article-body">
        <h1 class="article-title">{{ $article->title }}</h1>

        <div class="article-meta">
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
            {{ number_format($article->views) }} views
          </span>
        </div>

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

        <div class="article-content">
          {!! $article->content !!}
        </div>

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

        <div class="comment-section">
          <h3>
            <i class="fas fa-comments"></i>
            Komentar
          </h3>

          @if (session('success'))
            <div class="alert-success">
              {{ session('success') }}
            </div>
          @endif

          @if ($errors->any())
            <div class="alert-error">
              {{ $errors->first() }}
            </div>
          @endif

          <form class="comment-form" method="POST" action="{{ route('frontend.comment.store', $article->slug) }}">
            @csrf

            @guest
              <input type="text" name="name" placeholder="Nama Anda" required>
            @endguest

            <input type="text" name="content" placeholder="Tulis komentar..." required>

            <button type="submit">
              <i class="fas fa-paper-plane"></i>
              Kirim
            </button>
          </form>

          <div id="commentsContainer">
            @forelse ($article->approvedComments->whereNull('parent_id') as $comment)
              <div class="comment-item">
                <div class="comment-header">
                  <span class="comment-name">
                    <i class="fas fa-user-circle"></i>
                    {{ $comment->user?->name ?? $comment->name ?? 'Pengunjung' }}
                  </span>

                  <span class="comment-date">
                    <i class="far fa-clock"></i>
                    {{ $comment->created_at->diffForHumans() }}
                  </span>
                </div>

                <div class="comment-text">
                  {{ $comment->content }}
                </div>

                <form class="reply-form" method="POST" action="{{ route('frontend.comment.store', $article->slug) }}">
                  @csrf

                  <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                  @guest
                    <input type="text" name="name" placeholder="Nama Anda" required>
                  @endguest

                  <input type="text" name="content" placeholder="Tulis balasan..." required>

                  <button type="submit">
                    <i class="fas fa-reply"></i>
                    Balas
                  </button>
                </form>

                @if ($comment->approvedReplies->count())
                  <div class="replies">
                    @foreach ($comment->approvedReplies as $reply)
                      <div class="reply-item">
                        <div class="comment-header">
                          <span class="comment-name">
                            <i class="fas fa-user-circle"></i>
                            {{ $reply->user?->name ?? $reply->name ?? 'Pengunjung' }}
                          </span>

                          <span class="comment-date">
                            {{ $reply->created_at->diffForHumans() }}
                          </span>
                        </div>

                        <div class="comment-text">
                          {{ $reply->content }}
                        </div>
                      </div>
                    @endforeach
                  </div>
                @endif
              </div>
            @empty
              <p style="color: rgba(255,255,255,.7);">
                Belum ada komentar. Jadilah yang pertama berkomentar.
              </p>
            @endforelse
          </div>
        </div>

        @if ($relatedArticles->count())
          <div class="related-section">
            <h3>
              <i class="fas fa-newspaper"></i>
              Jelajahi Artikel Lainnya 
            </h3>

            <div class="related-grid">
              @foreach ($relatedArticles as $related)
                <a href="{{ $related->type === 'release' ? route('frontend.release.show', $related->slug) : route('frontend.article.show', $related->slug) }}" class="related-card">
                  <img
                    src="{{ $related->image ? asset('storage/' . $related->image) : 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format' }}"
                    alt="{{ $related->title }}"
                  >

                  <div class="related-card-content">
                    <span>{{ $related->category?->name ?? 'Entertainment' }}</span>
                    <h4>{{ $related->title }}</h4>
                  </div>
                </a>
              @endforeach
            </div>
          </div>
        @endif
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
        @if(isset($categories))
          @forelse ($categories->take(6) as $item)
            <li>
              <a href="{{ route('frontend.category.show', $item->slug) }}" style="color: inherit; text-decoration: none;">
                {{ $item->name }}
              </a>
            </li>
          @empty
            <li>Belum ada kategori</li>
          @endforelse
        @else
          <li>Horor</li>
          <li>Drama</li>
          <li>Romantis</li>
          <li>Aksi</li>
        @endif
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
          <span>info@garudateknologi.com</span>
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