<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class PortalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::query()->firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $penulisRole = Role::query()->firstOrCreate([
            'name' => 'penulis',
            'guard_name' => 'web',
        ]);

        $pembacaRole = Role::query()->firstOrCreate([
            'name' => 'pembaca',
            'guard_name' => 'web',
        ]);

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@ardrafilm.test'],
            [
                'name' => 'Admin Ardra',
                'password' => 'password',
            ]
        );

        $admin->assignRole('admin');

        $penulis = User::query()->firstOrCreate(
            ['email' => 'penulis@ardrafilm.test'],
            [
                'name' => 'Penulis Ardra',
                'password' => 'password',
            ]
        );

        $penulis->assignRole('penulis');

        $pembaca = User::query()->firstOrCreate(
            ['email' => 'pembaca@ardrafilm.test'],
            [
                'name' => 'Pembaca Ardra',
                'password' => 'password',
            ]
        );

        $pembaca->assignRole('pembaca');

        $categories = collect([
            [
                'name' => 'Horor',
                'description' => 'Berita film horor lokal dan internasional.',
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Drama',
                'description' => 'Kabar film drama, serial, dan kisah inspiratif.',
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Romantis',
                'description' => 'Film romantis, pasangan selebriti, dan kisah cinta layar lebar.',
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Aksi',
                'description' => 'Film aksi, thriller, laga, dan superhero.',
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Musik',
                'description' => 'Berita musik, konser, soundtrack, dan musisi.',
                'image' => null,
                'status' => true,
            ],
            [
                'name' => 'Selebriti',
                'description' => 'Kabar terbaru dari dunia selebriti dan hiburan.',
                'image' => null,
                'status' => true,
            ],
        ])->map(function (array $item) {
            return Category::query()->updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image' => $item['image'],
                    'status' => $item['status'],
                ]
            );
        });

        $tags = collect([
            'Box Office',
            'Netflix',
            'Marvel',
            'K-Drama',
            'Joko Anwar',
            'Festival Film',
            'Soundtrack',
            'Bioskop',
            'OTT',
            'Behind The Scene',
            'Wawancara Eksklusif',
            'Film Indonesia',
        ])->map(function (string $name) {
            return Tag::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                ]
            );
        });

        $articles = [
            [
                'category' => 'Horor',
                'title' => 'Joko Anwar Siapkan Film Horor Baru dengan Nuansa Lebih Gelap',
                'excerpt' => 'Sutradara ternama kembali menyiapkan proyek horor yang disebut akan menghadirkan atmosfer lebih intens.',
                'content' => '
                    <p>Industri film horor Indonesia kembali mendapat perhatian setelah kabar mengenai proyek terbaru Joko Anwar mencuat. Film ini disebut akan membawa pendekatan visual yang lebih gelap dan cerita yang lebih personal.</p>
                    <p>Dalam beberapa tahun terakhir, genre horor Indonesia mengalami peningkatan kualitas produksi. Penonton tidak hanya mencari jumpscare, tetapi juga cerita yang kuat dan karakter yang berlapis.</p>
                    <p>Proyek terbaru ini dikabarkan masih dalam tahap pengembangan naskah dan pemilihan pemain. Meski detail cerita belum diumumkan, antusiasme penggemar sudah mulai terlihat di media sosial.</p>
                ',
                'type' => 'article',
                'status' => 'published',
                'is_featured' => true,
                'is_breaking' => true,
                'is_trending' => true,
                'views' => 1820,
                'published_at' => now()->subDays(1),
                'tags' => ['Joko Anwar', 'Film Indonesia', 'Behind The Scene'],
            ],
            [
                'category' => 'Aksi',
                'title' => 'Film Superhero Terbaru Dominasi Box Office Pekan Ini',
                'excerpt' => 'Film superhero terbaru berhasil mencatat angka pembukaan impresif di pasar global.',
                'content' => '
                    <p>Film superhero terbaru kembali membuktikan daya tariknya di bioskop. Dalam pekan pembukaan, film ini berhasil meraih pendapatan tinggi dan mendominasi percakapan penggemar.</p>
                    <p>Keberhasilan ini tidak lepas dari strategi promosi yang masif, basis penggemar yang kuat, serta ulasan awal yang cukup positif.</p>
                    <p>Meski begitu, beberapa kritikus menilai film ini masih bermain aman dari sisi cerita. Namun, adegan aksi dan kualitas visualnya dianggap sangat memuaskan.</p>
                ',
                'type' => 'article',
                'status' => 'published',
                'is_featured' => false,
                'is_breaking' => true,
                'is_trending' => true,
                'views' => 2450,
                'published_at' => now()->subDays(2),
                'tags' => ['Box Office', 'Marvel', 'Bioskop'],
            ],
            [
                'category' => 'Drama',
                'title' => 'Serial Drama Baru Jadi Perbincangan karena Cerita yang Relate',
                'excerpt' => 'Serial drama terbaru berhasil menarik perhatian penonton muda karena konflik yang dekat dengan kehidupan sehari-hari.',
                'content' => '
                    <p>Serial drama terbaru menjadi salah satu tontonan yang banyak dibicarakan minggu ini. Ceritanya yang dekat dengan kehidupan sehari-hari membuat banyak penonton merasa terhubung.</p>
                    <p>Selain naskah yang kuat, akting para pemain juga mendapat banyak pujian. Chemistry antar karakter dinilai natural dan membuat cerita terasa hidup.</p>
                    <p>Serial ini juga membahas isu keluarga, karier, dan persahabatan dengan pendekatan ringan namun tetap emosional.</p>
                ',
                'type' => 'article',
                'status' => 'published',
                'is_featured' => false,
                'is_breaking' => false,
                'is_trending' => true,
                'views' => 980,
                'published_at' => now()->subDays(3),
                'tags' => ['Netflix', 'K-Drama', 'OTT'],
            ],
            [
                'category' => 'Romantis',
                'title' => 'Film Romantis Lokal Raih Respons Positif dari Penonton',
                'excerpt' => 'Film romantis terbaru dari sineas lokal sukses menghadirkan kisah cinta sederhana namun menyentuh.',
                'content' => '
                    <p>Film romantis lokal terbaru mendapat sambutan hangat dari penonton. Ceritanya yang sederhana justru menjadi kekuatan utama karena terasa dekat dengan pengalaman banyak orang.</p>
                    <p>Penggunaan latar kota kecil dan dialog natural membuat film ini terasa hangat. Banyak penonton menyebut film ini sebagai tontonan yang cocok untuk akhir pekan.</p>
                    <p>Selain itu, soundtrack film juga mulai populer di platform musik digital.</p>
                ',
                'type' => 'article',
                'status' => 'published',
                'is_featured' => false,
                'is_breaking' => false,
                'is_trending' => false,
                'views' => 720,
                'published_at' => now()->subDays(4),
                'tags' => ['Film Indonesia', 'Soundtrack', 'Bioskop'],
            ],
            [
                'category' => 'Musik',
                'title' => 'Soundtrack Film Terbaru Viral di Platform Musik Digital',
                'excerpt' => 'Lagu tema dari film terbaru berhasil masuk daftar trending dan banyak digunakan di media sosial.',
                'content' => '
                    <p>Soundtrack film terbaru mendadak viral setelah banyak digunakan dalam konten pendek di media sosial. Lagu tersebut dinilai mampu memperkuat emosi cerita film.</p>
                    <p>Penyanyi yang membawakan lagu ini juga mendapat sorotan karena interpretasi vokalnya yang kuat.</p>
                    <p>Fenomena soundtrack viral kembali menunjukkan bahwa musik masih menjadi elemen penting dalam pemasaran film.</p>
                ',
                'type' => 'article',
                'status' => 'published',
                'is_featured' => false,
                'is_breaking' => false,
                'is_trending' => true,
                'views' => 1320,
                'published_at' => now()->subDays(5),
                'tags' => ['Soundtrack', 'Film Indonesia', 'OTT'],
            ],
            [
                'category' => 'Selebriti',
                'title' => 'Wawancara Eksklusif: Aktor Muda Bicara Tantangan Peran Baru',
                'excerpt' => 'Aktor muda berbakat membagikan proses pendalaman karakter untuk film terbarunya.',
                'content' => '
                    <p>Dalam wawancara eksklusif, seorang aktor muda berbagi cerita tentang tantangan memerankan karakter yang jauh berbeda dari kepribadiannya.</p>
                    <p>Ia mengaku menjalani riset cukup panjang, termasuk berdiskusi dengan sutradara dan membaca banyak referensi karakter.</p>
                    <p>Peran ini disebut sebagai salah satu titik penting dalam perjalanan kariernya.</p>
                ',
                'type' => 'article',
                'status' => 'published',
                'is_featured' => false,
                'is_breaking' => true,
                'is_trending' => false,
                'views' => 860,
                'published_at' => now()->subDays(6),
                'tags' => ['Wawancara Eksklusif', 'Behind The Scene', 'Film Indonesia'],
            ],
            [
                'category' => 'Aksi',
                'title' => 'Dune: Messiah Dikabarkan Mulai Memasuki Tahap Produksi',
                'excerpt' => 'Sekuel film sci-fi populer tersebut disebut mulai memasuki tahap persiapan produksi.',
                'content' => '
                    <p>Kabar mengenai kelanjutan kisah Dune kembali menarik perhatian penggemar film sci-fi. Proyek sekuel ini disebut mulai memasuki tahap persiapan produksi.</p>
                    <p>Tim kreatif dikabarkan sedang menyusun jadwal syuting dan pemilihan lokasi. Ekspektasi terhadap film ini sangat tinggi setelah kesuksesan film sebelumnya.</p>
                    <p>Meski belum banyak informasi resmi, penggemar mulai berspekulasi tentang arah cerita dan karakter baru yang akan muncul.</p>
                ',
                'type' => 'article',
                'status' => 'published',
                'is_featured' => true,
                'is_breaking' => true,
                'is_trending' => true,
                'views' => 3100,
                'published_at' => now()->subHours(8),
                'tags' => ['Box Office', 'Bioskop', 'Behind The Scene'],
            ],
            [
                'category' => 'Horor',
                'title' => 'Rumah Tua di Ujung Kota',
                'excerpt' => 'Film horor lokal tentang misteri keluarga dan rumah peninggalan yang menyimpan rahasia.',
                'content' => '
                    <p>Rumah Tua di Ujung Kota mengangkat kisah keluarga yang kembali ke rumah peninggalan orang tua mereka. Namun, kepulangan itu membuka kembali rahasia yang lama terkubur.</p>
                    <p>Film ini mengandalkan atmosfer sunyi, desain suara mencekam, dan konflik keluarga yang kuat.</p>
                    <p>Penonton horor lokal diprediksi akan menyukai pendekatan cerita yang lebih emosional ini.</p>
                ',
                'type' => 'release',
                'status' => 'published',
                'is_featured' => false,
                'is_breaking' => false,
                'is_trending' => true,
                'views' => 1560,
                'published_at' => now()->subDays(2),
                'release_date' => now()->addDays(21)->toDateString(),
                'trailer_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'director' => 'Raka Pradipta',
                'producer' => 'Maya Lestari',
                'duration' => '112 menit',
                'rating' => '17+',
                'cast' => 'Adinia Wirasti, Chicco Jerikho, Shenina Cinnamon',
                'tags' => ['Film Indonesia', 'Bioskop', 'Behind The Scene'],
            ],
            [
                'category' => 'Drama',
                'title' => 'Langit Setelah Hujan',
                'excerpt' => 'Drama keluarga tentang kehilangan, penerimaan, dan harapan baru.',
                'content' => '
                    <p>Langit Setelah Hujan adalah film drama keluarga yang menyoroti hubungan antara ayah dan anak setelah peristiwa besar yang mengubah hidup mereka.</p>
                    <p>Film ini mengedepankan dialog intim, visual hangat, dan musik yang lembut.</p>
                    <p>Kisahnya ditujukan untuk penonton yang menyukai drama emosional dengan konflik realistis.</p>
                ',
                'type' => 'release',
                'status' => 'published',
                'is_featured' => false,
                'is_breaking' => false,
                'is_trending' => false,
                'views' => 640,
                'published_at' => now()->subDays(1),
                'release_date' => now()->addDays(35)->toDateString(),
                'trailer_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'director' => 'Nadia Permata',
                'producer' => 'Bima Studio',
                'duration' => '105 menit',
                'rating' => '13+',
                'cast' => 'Reza Rahadian, Putri Marino, Ringgo Agus Rahman',
                'tags' => ['Film Indonesia', 'Festival Film', 'Soundtrack'],
            ],
        ];

        foreach ($articles as $item) {
            $category = $categories->firstWhere('name', $item['category']);

            $article = Article::query()->updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'category_id' => $category->id,
                    'user_id' => $penulis->id,

                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],

                    'image' => null,

                    'type' => $item['type'],
                    'status' => $item['status'],

                    'is_featured' => $item['is_featured'],
                    'is_breaking' => $item['is_breaking'],
                    'is_trending' => $item['is_trending'],

                    'views' => $item['views'],
                    'published_at' => $item['published_at'],

                    'release_date' => $item['release_date'] ?? null,
                    'trailer_url' => $item['trailer_url'] ?? null,
                    'director' => $item['director'] ?? null,
                    'producer' => $item['producer'] ?? null,
                    'duration' => $item['duration'] ?? null,
                    'rating' => $item['rating'] ?? null,
                    'cast' => $item['cast'] ?? null,

                    'meta_title' => $item['title'],
                    'meta_description' => $item['excerpt'],
                ]
            );

            $articleTags = collect($item['tags'])
                ->map(fn (string $tagName) => $tags->firstWhere('name', $tagName))
                ->filter()
                ->pluck('id')
                ->all();

            $article->tags()->sync($articleTags);
        }

        $firstArticle = Article::query()
            ->where('type', 'article')
            ->where('status', 'published')
            ->first();

        if ($firstArticle) {
            Comment::query()->updateOrCreate(
                [
                    'article_id' => $firstArticle->id,
                    'content' => 'Artikelnya menarik, saya jadi penasaran dengan perkembangan film ini.',
                ],
                [
                    'user_id' => null,
                    'parent_id' => null,
                    'name' => 'Rani',
                    'status' => 'approved',
                ]
            );

            $parentComment = Comment::query()
                ->where('article_id', $firstArticle->id)
                ->where('name', 'Rani')
                ->first();

            if ($parentComment) {
                Comment::query()->updateOrCreate(
                    [
                        'article_id' => $firstArticle->id,
                        'parent_id' => $parentComment->id,
                        'content' => 'Setuju, semoga kualitas produksinya makin bagus.',
                    ],
                    [
                        'user_id' => null,
                        'name' => 'Dimas',
                        'status' => 'approved',
                    ]
                );
            }

            Comment::query()->updateOrCreate(
                [
                    'article_id' => $firstArticle->id,
                    'content' => 'Komentar ini contoh pending untuk dites di Filament.',
                ],
                [
                    'user_id' => null,
                    'parent_id' => null,
                    'name' => 'Pengunjung Demo',
                    'status' => 'pending',
                ]
            );
        }
    }
}