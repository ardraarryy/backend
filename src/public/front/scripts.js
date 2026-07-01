const allNews = [
  { id: 1, title: "Joko Anwar Ungkap Detail 'Pengabdi Setan 3', Ada Nama Baru di Cast", category: "horor", artist: "Joko Anwar, Tara Basro, Bront Palarae, Dimas Aditya, Ayu Laksmi", releaseDate: "15 November 2026", isMovie: true, review: "Joko Anwar dalam wawancara eksklusif mengungkapkan bahwa sekuel ini akan lebih mencekam. Kritikus yang sudah menonton screening awal memuji sinematografi dan akting para pemain.", poster: "https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?q=80&w=2070&auto=format", content: "Film horor garapan sutradara Joko Anwar ini dikabarkan akan menampilkan wajah baru selain Tara Basro.", uploadedAt: "15 Januari 2026", updatedAt: "20 Januari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 2, title: "Film 'Danur 4' Siap Syuting, Risa Saraswati Kembali Hadirkan Horor Mistis", category: "horor", artist: "Prilly Latuconsina, Shareefa Daanish, Risa Saraswati", releaseDate: "10 Oktober 2026", isMovie: true, review: "Sekuel keempat dari franchise Danur menjanjikan horor yang lebih mencekam dengan sentuhan mistis khas Risa Saraswati.", poster: "https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=2070&auto=format", content: "Prilly kembali berperan sebagai Risa. Film ini akan mengisahkan pengalaman horor baru yang belum pernah diceritakan sebelumnya.", uploadedAt: "20 Januari 2026", updatedAt: "25 Januari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 3, title: "Rumah Dara 2 Dikonfirmasi, Timo Tjahjanto Kembali Sutradarai", category: "horor", artist: "Raihaanun, Imelda Therinne, Samo Rafael", releaseDate: "05 Maret 2027", isMovie: true, review: "Film horor dengan rating dewasa ini kembali hadir dengan cerita yang lebih brutal dan psikologis.", poster: "https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format", content: "Timo Tjahjanto menjanjikan adegan horor yang lebih sadis dari film sebelumnya.", uploadedAt: "5 Januari 2026", updatedAt: "10 Januari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 4, title: "Wawancara Eksklusif: Horor 'Sijjin' Sukses Tembus 2 Juta Penonton", category: "horor", artist: "Angga Yunanda, Shenina Cinnamon, Ibrahim Risyad", releaseDate: null, isMovie: false, review: "Sutradara Hadrah Daeng Ratu mengungkapkan rahasia di balik kesuksesan film horor Sijjin.", poster: "https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format", content: "Film horor yang diangkat dari kisah nyata ini berhasil mencuri perhatian penonton Indonesia.", uploadedAt: "12 Februari 2026", updatedAt: "18 Februari 2026" },
  { id: 5, title: "KKN di Desa Penari Akan Dilanjut ke Sekuel Baru", category: "horor", artist: "Tissa Biani, Achmad Megantara, Aulia Sarah", releaseDate: "28 Maret 2027", isMovie: true, review: "Fenomena KKN di Desa Penari yang viral di Twitter kini diangkat ke layar lebar.", poster: "https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?q=80&w=2070&auto=format", content: "Film ini diadaptasi dari thread viral yang dibaca jutaan orang.", uploadedAt: "8 Februari 2026", updatedAt: "14 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 6, title: "Film Horor 'Munafik 3' Segera Rilis, Syamsul Yusuf Siapkan Kejutan", category: "horor", artist: "Syamsul Yusuf, Maya Karin, Nabila Huda", releaseDate: "17 Juli 2026", isMovie: true, review: "Trilogi Munafik akan ditutup dengan cerita yang lebih epik dan mencekam.", poster: "https://images.unsplash.com/photo-1535016120720-40c646be5580?q=80&w=2070&auto=format", content: "Syamsul Yusuf kembali menjadi sutradara sekaligus pemeran utama.", uploadedAt: "1 Februari 2026", updatedAt: "7 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 7, title: "Behind The Scene: Pembuatan Film Horor 'Malam Purnama'", category: "horor", artist: "Chelsea Islan, Shareefa Daanish, Miller Khan", releaseDate: null, isMovie: false, review: "Tim redaksi diajak melihat langsung proses syuting adegan paling menegangkan di film horor terbaru.", poster: "https://images.unsplash.com/photo-1594909122845-11baa439b7bf?q=80&w=2070&auto=format", content: "Sutradara Rizal Mantovani menunjukkan bagaimana efek visual dibuat.", uploadedAt: "8 Februari 2026", updatedAt: "15 Februari 2026" },
  { id: 8, title: "Review Film Horor 'Pamali': Kisah Mistis yang Bikin Merinding", category: "horor", artist: "Bianca Hello, Oka Antara, Mawar Eva de Jongh", releaseDate: null, isMovie: false, review: "Film horor yang mengangkat cerita pantangan di Indonesia ini berhasil membuat penonton bergidik.", poster: "https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format", content: "Setiap pantangan memiliki konsekuensi yang mengerikan.", uploadedAt: "14 Februari 2026", updatedAt: "20 Februari 2026" },
  { id: 9, title: "Horor 'Perempuan Tanah Jahanam' Masuk Nominasi Festival Internasional", category: "horor", artist: "Christine Hakim, Tara Basro, Marissa Anita", releaseDate: null, isMovie: false, review: "Film horor Joko Anwar ini mendapatkan apresiasi dari berbagai festival film dunia.", poster: "https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?q=80&w=2070&auto=format", content: "Pengakuan internasional terhadap kualitas film horor Indonesia.", uploadedAt: "10 Februari 2026", updatedAt: "16 Februari 2026" },
  { id: 10, title: "Wawancara: Rahasia Sukses Horor 'Sewu Dino' Tembus 3 Juta Penonton", category: "horor", artist: "Mikha Tambayong, Gritte Agatha, Yasmin Napper", releaseDate: null, isMovie: false, review: "Produser dan sutradara mengungkapkan strategi di balik kesuksesan film horor ini.", poster: "https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=2070&auto=format", content: "Film horor dengan rating tinggi ini berhasil menarik perhatian penonton.", uploadedAt: "18 Februari 2026", updatedAt: "22 Februari 2026" },
  { id: 11, title: "Reza Rahadian Kembali Main Film Drama 'Lapangan Kamboja'", category: "drama", artist: "Reza Rahadian, Christine Hakim, Putri Marino, Yoga Pratama", releaseDate: "15 Maret 2026", isMovie: true, review: "Drama ini mendapat apresiasi dari Festival Film Berlin. Pemeran utama dinilai berhasil membawakan emosi dengan sangat mendalam.", poster: "https://images.unsplash.com/photo-1500462918059-b1a0cb512f1d?q=80&w=2070&auto=format", content: "Film yang diangkat dari kisah nyata ini menjadi sorotan festival internasional.", uploadedAt: "10 Januari 2026", updatedAt: "18 Januari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 12, title: "Drama 'Ali & Ratu-Ratu Queens' Siap Masuki Produksi Season 2", category: "drama", artist: "Iqbaal Ramadhan, Marissa Anita, Nirina Zubir", releaseDate: "03 Juni 2026", isMovie: true, review: "Serial drama yang menyentuh hati ini akan kembali hadir dengan cerita yang lebih inspiratif.", poster: "https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format", content: "Petualangan Ali di New York akan berlanjut dengan konflik baru.", uploadedAt: "12 Januari 2026", updatedAt: "19 Januari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 13, title: "Ulasan Drama 'Nanti Kita Cerita Tentang Hari Ini'", category: "drama", artist: "Sheila Dara, Rachel Amanda, Rio Dewanto, Donny Damara", releaseDate: null, isMovie: false, review: "Film drama keluarga ini berhasil membuat penonton menangis dan merenung.", poster: "https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format", content: "Kisah tentang keluarga yang penuh dengan konflik dan cinta.", uploadedAt: "15 Januari 2026", updatedAt: "22 Januari 2026" },
  { id: 14, title: "Drama Sejarah 'G30S/PKI' Versi Baru Segera Diproduksi", category: "drama", artist: "Reza Rahadian, Lukman Sardi, Teuku Rifnu Wikana", releaseDate: "17 Agustus 2026", isMovie: true, review: "Film sejarah ini akan mengisahkan peristiwa G30S dari sudut pandang berbeda.", poster: "https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?q=80&w=2070&auto=format", content: "Dibuat dengan riset mendalam dan melibatkan sejarawan.", uploadedAt: "18 Januari 2026", updatedAt: "25 Januari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 15, title: "Wawancara: Shenina Cinnamon Bintangi Drama Terbaru 'Laut Memanggilku'", category: "drama", artist: "Shenina Cinnamon, Reza Rahadian, Christine Hakim", releaseDate: null, isMovie: false, review: "Shenina bercerita tentang persiapannya memerankan karakter seorang penyelam.", poster: "https://images.unsplash.com/photo-1535016120720-40c646be5580?q=80&w=2070&auto=format", content: "Ia belajar menyelam selama 2 bulan untuk mendalami perannya.", uploadedAt: "20 Januari 2026", updatedAt: "27 Januari 2026" },
  { id: 16, title: "Drama 'Budi Pekerti' Raih Penghargaan di Festival Film Asia", category: "drama", artist: "Sha Ine Febriyanti, Angga Yunanda, Prilly Latuconsina", releaseDate: null, isMovie: false, review: "Film drama karya Wregas Bhanuteja ini sukses membawa pulang piala di Busan.", poster: "https://images.unsplash.com/photo-1594909122845-11baa439b7bf?q=80&w=2070&auto=format", content: "Cerita tentang konsekuensi viral di media sosial.", uploadedAt: "22 Januari 2026", updatedAt: "28 Januari 2026" },
  { id: 17, title: "Behind The Scene Drama 'Cinta Bete' Bersama Adinia Wirasti", category: "drama", artist: "Adinia Wirasti, Chicco Jerikho, Laura Basuki", releaseDate: null, isMovie: false, review: "Eksklusif dibalik layar pembuatan film drama komedi romantis ini.", poster: "https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=2070&auto=format", content: "Chemistry antar pemain sangat terasa di lokasi syuting.", uploadedAt: "25 Januari 2026", updatedAt: "30 Januari 2026" },
  { id: 18, title: "Drama 'Yuni' Akan Dijadikan Serial, Kamila Andini Siap Sutradarai", category: "drama", artist: "Arawinda Kirana, Kevin Ardilova, Dimas Aditya", releaseDate: "30 Januari 2027", isMovie: true, review: "Film drama yang sukses di festival film akan diperluas menjadi serial.", poster: "https://images.unsplash.com/photo-1500462918059-b1a0cb512f1d?q=80&w=2070&auto=format", content: "Kisah Yuni akan dilanjutkan dengan tantangan baru.", uploadedAt: "28 Januari 2026", updatedAt: "3 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 19, title: "Ulasan Drama 'Losmen Bu Broto' yang Menghangatkan Hati", category: "drama", artist: "Maisha Kanna, Mathias Muchus, Eka Nusa Pertiwi", releaseDate: null, isMovie: false, review: "Serial drama keluarga ini berhasil merebut hati penonton dengan ceritanya yang sederhana namun bermakna.", poster: "https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format", content: "Kisah tentang pengelolaan losmen warisan keluarga.", uploadedAt: "30 Januari 2026", updatedAt: "5 Februari 2026" },
  { id: 20, title: "Drama 'Aisyah: Biarkan Kami Bersaudara' Tembus 2 Juta Penonton", category: "drama", artist: "Nirina Zubir, Reza Nangin, Indah Permatasari", releaseDate: null, isMovie: false, review: "Film drama sosial ini sukses menggerakkan hati masyarakat.", poster: "https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format", content: "Kisah tentang toleransi antar umat beragama.", uploadedAt: "3 Februari 2026", updatedAt: "8 Februari 2026" },
  { id: 21, title: "Wawancara Eksklusif dengan Nicholas Saputra", category: "romantis", artist: "Nicholas Saputra", releaseDate: null, isMovie: false, review: "Nicholas bercerita tentang persiapannya memerankan karakter baru dan pengalamannya bekerja dengan sutradara muda.", poster: "https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?q=80&w=2070&auto=format", content: "Nicholas Saputra mengaku sangat tertantang dengan peran terbarunya.", uploadedAt: "5 Februari 2026", updatedAt: "12 Februari 2026" },
  { id: 22, title: "Film Romantis 'Ipar adalah Maut' Sukses Tembus 5 Juta Penonton", category: "romantis", artist: "Michelle Ziudith, Deva Mahenra, Davina Karamoy", releaseDate: null, isMovie: false, review: "Film drama romantis tentang konflik keluarga ini menjadi fenomena di bioskop.", poster: "https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=2070&auto=format", content: "Kisah tentang cinta terlarang antara ipar yang mengguncang keluarga.", uploadedAt: "8 Februari 2026", updatedAt: "14 Februari 2026" },
  { id: 23, title: "Romantis 'Aku Jatuh Cinta' Siap Rilis di Valentine", category: "romantis", artist: "Jefri Nichol, Caitlin North Lewis, Luna Maya", releaseDate: "14 Februari 2026", isMovie: true, review: "Film romantis yang cocok ditonton bersama pasangan di hari kasih sayang.", poster: "https://images.unsplash.com/photo-1500462918059-b1a0cb512f1d?q=80&w=2070&auto=format", content: "Kisah cinta segar antara dua anak muda di tengah kesibukan kota.", uploadedAt: "10 Februari 2026", updatedAt: "15 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 24, title: "Ulasan Film 'Jatuh Cinta Seperti di Film-Film'", category: "romantis", artist: "Ringgo Agus Rahman, Nirina Zubir, Dion Wiyoko", releaseDate: null, isMovie: false, review: "Film romantis meta yang mengajak penonton merenung tentang cinta sejati.", poster: "https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format", content: "Kisah tentang seorang penulis skenario yang terjebak dalam ceritanya sendiri.", uploadedAt: "12 Februari 2026", updatedAt: "17 Februari 2026" },
  { id: 25, title: "Romantis 'Mencuri Raden Saleh' Akan Ada Sekuel?", category: "romantis", artist: "Iqbaal Ramadhan, Angga Yunanda, Rachel Amanda", releaseDate: null, isMovie: false, review: "Anggota dari film heist ini tidak menutup kemungkinan akan ada sekuel dengan kisah cinta baru.", poster: "https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format", content: "Chemistry antar pemeran utama sangat dinantikan.", uploadedAt: "14 Februari 2026", updatedAt: "19 Februari 2026" },
  { id: 26, title: "Wawancara: Prilly Latuconsina Bintangi Romantis Terbaru 'Cinta Dua Hati'", category: "romantis", artist: "Prilly Latuconsina, Rizky Nazar, Yasmin Napper", releaseDate: null, isMovie: false, review: "Prilly mengaku jatuh cinta dengan skenario film terbarunya.", poster: "https://images.unsplash.com/photo-1594909122845-11baa439b7bf?q=80&w=2070&auto=format", content: "Film tentang dilema hati yang terjepit di antara dua cinta.", uploadedAt: "16 Februari 2026", updatedAt: "21 Februari 2026" },
  { id: 27, title: "Romantis 'Cinta Itu Buta' Siap Tayang di Netflix", category: "romantis", artist: "Luna Maya, Christian Sugiono, Mikha Tambayong", releaseDate: "03 April 2026", isMovie: true, review: "Film romantis yang diadaptasi dari novel bestseller ini akan tayang secara global.", poster: "https://images.unsplash.com/photo-1535016120720-40c646be5580?q=80&w=2070&auto=format", content: "Kisah cinta yang diuji oleh keterbatasan fisik.", uploadedAt: "18 Februari 2026", updatedAt: "23 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 28, title: "Behind The Scene 'Antologi Rasa' Bersama Rio Dewanto", category: "romantis", artist: "Rio Dewanto, Laura Basuki, Jefri Nichol", releaseDate: null, isMovie: false, review: "Eksklusif dibalik layar film romantis yang diangkat dari lagu hits ini.", poster: "https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?q=80&w=2070&auto=format", content: "Proses pengambilan gambar yang penuh tantangan di beberapa kota.", uploadedAt: "20 Februari 2026", updatedAt: "25 Februari 2026" },
  { id: 29, title: "Ulasan Film Romantis 'Rudy Habibie' yang Menginspirasi", category: "romantis", artist: "Reza Rahadian, Chelsea Islan, Ernest Prakasa", releaseDate: null, isMovie: false, review: "Biopic romantis tentang cinta abadi BJ Habibie dan Ainun.", poster: "https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=2070&auto=format", content: "Kisah cinta yang menginspirasi jutaan orang Indonesia.", uploadedAt: "22 Februari 2026", updatedAt: "27 Februari 2026" },
  { id: 30, title: "Romantis 'Keluarga Cemara 2' Mulai Produksi", category: "romantis", artist: "Ringgo Agus Rahman, Nirina Zubir, Adinia Wirasti", releaseDate: "12 Desember 2026", isMovie: true, review: "Sekuel dari film keluarga yang sukses ini akan kembali hadir dengan cerita yang lebih hangat.", poster: "https://images.unsplash.com/photo-1500462918059-b1a0cb512f1d?q=80&w=2070&auto=format", content: "Kisah perjuangan keluarga dalam menghadapi tantangan baru.", uploadedAt: "24 Februari 2026", updatedAt: "1 Maret 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 31, title: "'The Raid 4' Siap Digarap, Iko Uwais Kembali Bertarung", category: "aksi", artist: "Iko Uwais, Joe Taslim, Yayan Ruhian, Cecep Arif Rahman", releaseDate: "20 Januari 2027", isMovie: true, review: "Para kritikus sudah menantikan sekuel ini. Dijanjikan aksi yang lebih brutal.", poster: "https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format", content: "Gareth Evans akan kembali menyutradarai. Iko Uwais dan Joe Taslim akan kembali beradu akting.", uploadedAt: "25 Januari 2026", updatedAt: "28 Januari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 32, title: "Dune: Messiah Mulai Syuting, Timothée Chalamet Kembali", category: "aksi", artist: "Timothée Chalamet, Zendaya, Rebecca Ferguson", releaseDate: "15 Desember 2026", isMovie: true, review: "Penggemar franchise Dune sangat antusias dengan kelanjutan cerita Paul Atreides.", poster: "https://images.unsplash.com/photo-1535016120720-40c646be5580?q=80&w=2070&auto=format", content: "Denis Villeneuve kembali menyutradarai. Kabarnya akan ada karakter baru.", uploadedAt: "1 Februari 2026", updatedAt: "14 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 33, title: "Deadpool 3 Rilis Cuplikan Baru, Hugh Jackman Comeback!", category: "aksi", artist: "Ryan Reynolds, Hugh Jackman, Emma Corrin", releaseDate: "25 Juli 2026", isMovie: true, review: "Trailer terbaru langsung viral. Chemistry keduanya kocak sekaligus epik.", poster: "https://images.unsplash.com/photo-1594909122845-11baa439b7bf?q=80&w=2070&auto=format", content: "Wolverine kembali dengan kostum klasik komiknya. Debut Deadpool di MCU.", uploadedAt: "18 Januari 2026", updatedAt: "25 Januari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 34, title: "Film Aksi 'Miracle in Cell No. 7' Versi Indonesia Siap Remake", category: "aksi", artist: "Vino G. Bastian, Mawar Eva de Jongh, Tora Sudiro", releaseDate: "08 Mei 2026", isMovie: true, review: "Remake dari film turki yang menyentuh hati dengan sentuhan aksi lokal.", poster: "https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format", content: "Kisah tentang kasih sayang seorang ayah kepada anaknya.", uploadedAt: "5 Februari 2026", updatedAt: "12 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 35, title: "Wawancara: Joe Taslim Bintangi Film Aksi Hollywood Terbaru", category: "aksi", artist: "Joe Taslim, Iko Uwais, Yayan Ruhian", releaseDate: null, isMovie: false, review: "Joe Taslim akan bermain dalam film aksi garapan sutradara ternama.", poster: "https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?q=80&w=2070&auto=format", content: "Ia berlatih bela diri selama 6 bulan untuk persiapan syuting.", uploadedAt: "8 Februari 2026", updatedAt: "15 Februari 2026" },
  { id: 36, title: "Film Aksi 'Satria Heroes' Siap Hadir dengan Jajaran Pemain Baru", category: "aksi", artist: "Rizky Nazar, Yasmin Napper, Omar Daniel", releaseDate: "14 Agustus 2026", isMovie: true, review: "Superhero lokal kembali hadir dengan cerita yang lebih seru.", poster: "https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?q=80&w=2070&auto=format", content: "Konflik baru yang lebih besar siap dihadapi para satria.", uploadedAt: "10 Februari 2026", updatedAt: "17 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 37, title: "Ulasan Film Aksi 'The Big 4' Karya Timo Tjahjanto", category: "aksi", artist: "Abimana Aryasatya, Putri Marino, Marthino Lio", releaseDate: null, isMovie: false, review: "Film aksi komedi ini sukses menjadi salah satu film Indonesia paling ditonton di Netflix.", poster: "https://images.unsplash.com/photo-1500462918059-b1a0cb512f1d?q=80&w=2070&auto=format", content: "Kisah empat pembunuh bayaran yang diburu polisi.", uploadedAt: "12 Februari 2026", updatedAt: "18 Februari 2026" },
  { id: 38, title: "Behind The Scene 'John Wick 4': Adegan Paling Brutal", category: "aksi", artist: "Keanu Reeves, Donnie Yen, Bill Skarsgård", releaseDate: null, isMovie: false, review: "Eksklusif dibalik layar pembuatan adegan aksi paling epik di John Wick 4.", poster: "https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=1925&auto=format", content: "Keanu Reeves melakukan latihan ekstrem selama berbulan-bulan.", uploadedAt: "15 Februari 2026", updatedAt: "21 Februari 2026" },
  { id: 39, title: "Film Aksi 'Mission: Impossible 8' Rilis Teaser Perdana", category: "aksi", artist: "Tom Cruise, Hayley Atwell, Pom Klementieff", releaseDate: "13 Februari 2027", isMovie: true, review: "Tom Cruise kembali melakukan aksi gila yang menegangkan.", poster: "https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=2070&auto=format", content: "Aksi mematikan di ketinggian siap memukau penonton.", uploadedAt: "18 Februari 2026", updatedAt: "24 Februari 2026", trailerUrl: "https://www.youtube.com/embed/dQw4w9WgXcQ" },
  { id: 40, title: "Wawancara: Ario Bayu Bintangi Film Aksi '23 Hari Pencarian'", category: "aksi", artist: "Ario Bayu, Titi Kamal, Donny Damara", releaseDate: null, isMovie: false, review: "Ario Bayu berperan sebagai ayah yang berusaha mencari anaknya yang hilang.", poster: "https://images.unsplash.com/photo-1535016120720-40c646be5580?q=80&w=2070&auto=format", content: "Film ini diangkat dari kisah nyata yang mengharukan.", uploadedAt: "20 Februari 2026", updatedAt: "25 Februari 2026" }
];

let currentCategory = "all";
let currentSearch = "";
let currentSlide = 0;
let slideInterval;

function navigateToDetail(news) {
  localStorage.setItem('detailNews', JSON.stringify(news));
  if (news.isMovie === true && news.releaseDate) {
    window.location.href = 'rilis.html';
  } else {
    window.location.href = 'artikel.html';
  }
}

function renderTrending() {
  const container = document.getElementById('trendingSlides');
  const dotsContainer = document.getElementById('slideDots');
  const trendingNews = allNews.slice(0, 5);
  if (!container) return;
  container.innerHTML = trendingNews.map(item => `
    <div class="trending-slide" data-id="${item.id}">
      <div class="trending-title">${item.title}</div>
      <div class="trending-desc">${item.review.substring(0, 100)}...</div>
      ${item.releaseDate ? `<div class="trending-release"><i class="fas fa-calendar"></i> Rilis: ${item.releaseDate}</div>` : ''}
      <button class="trending-btn" data-id="${item.id}">Baca Selengkapnya <i class="fas fa-arrow-right"></i></button>
    </div>
  `).join('');
  dotsContainer.innerHTML = trendingNews.map((_, i) => `<div class="dot ${i === 0 ? 'active' : ''}" data-index="${i}"></div>`).join('');
  document.querySelectorAll('.trending-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const id = parseInt(btn.dataset.id);
      const news = allNews.find(n => n.id === id);
      if (news) navigateToDetail(news);
    });
  });
  document.querySelectorAll('.dot').forEach(dot => {
    dot.addEventListener('click', (e) => {
      currentSlide = parseInt(dot.dataset.index);
      updateSlide();
      resetInterval();
    });
  });
}

function updateSlide() {
  const slides = document.querySelector('.trending-slides');
  if (slides) slides.style.transform = `translateX(-${currentSlide * 100}%)`;
  document.querySelectorAll('.dot').forEach((dot, i) => {
    dot.classList.toggle('active', i === currentSlide);
  });
}

function nextSlide() { currentSlide = (currentSlide + 1) % 5; updateSlide(); resetInterval(); }
function prevSlide() { currentSlide = (currentSlide - 1 + 5) % 5; updateSlide(); resetInterval(); }
function startAutoSlide() { slideInterval = setInterval(nextSlide, 5000); }
function resetInterval() { clearInterval(slideInterval); startAutoSlide(); }

function renderNews() {
  let filtered = [...allNews];
  if (currentCategory !== "all") {
    filtered = filtered.filter(item => item.category === currentCategory);
  }
  if (currentSearch.trim() !== "") {
    const searchTerm = currentSearch.toLowerCase().trim();
    const keywords = searchTerm.split(/\s+/);
    filtered = filtered.filter(item => {
      const searchableText = (item.title.toLowerCase() + " " + item.artist.toLowerCase() + " " + item.review.toLowerCase() + " " + item.content.toLowerCase());
      return keywords.some(keyword => searchableText.includes(keyword));
    });
  }
  const grid = document.getElementById('newsGrid');
  if (!grid) return;
  if (filtered.length === 0) {
    let message = "Tidak ada berita ditemukan";
    if (currentSearch) message = `Tidak ada berita dengan kata "${currentSearch}"`;
    else if (currentCategory !== "all") {
      const categoryNames = { horor: "Horor", drama: "Drama", romantis: "Romantis", aksi: "Aksi" };
      message = `Tidak ada berita untuk kategori ${categoryNames[currentCategory] || currentCategory}`;
    }
    grid.innerHTML = `<div style="grid-column:1/-1; text-align:center; padding:60px; background:rgba(255,255,255,0.1); backdrop-filter:blur(10px); border-radius:24px; border:1px solid rgba(255,255,255,0.2); color:white;"><i class="fas fa-film" style="font-size:2rem; margin-bottom:10px; display:block; opacity:0.5;"></i>${message}</div>`;
    return;
  }
  grid.innerHTML = filtered.map(item => `
    <div class="news-card" data-id="${item.id}">
      <img class="news-img" src="${item.poster}" onerror="this.src='https://picsum.photos/id/1/500/400'">
      <div class="news-content">
        <span class="news-category">${item.category.toUpperCase()}</span>
        <div class="news-title">${item.title}</div>
        <div class="news-dates"><span><i class="far fa-calendar-alt"></i> ${item.uploadedAt}</span><span><i class="fas fa-sync-alt"></i> ${item.updatedAt}</span></div>
        ${item.releaseDate ? `<div><span class="release-badge"><i class="fas fa-ticket-alt"></i> Akan Tayang: ${item.releaseDate}</span></div>` : ''}
        <div class="news-artist"><span><i class="fas fa-users"></i> Pemain:</span> ${item.artist.substring(0, 60)}${item.artist.length > 60 ? '...' : ''}</div>
        <div class="news-desc">${item.review.substring(0, 80)}${item.review.length > 80 ? '...' : ''}</div>
      </div>
    </div>
  `).join('');
  document.querySelectorAll('.news-card').forEach(card => {
    card.addEventListener('click', () => {
      const id = parseInt(card.dataset.id);
      const news = allNews.find(n => n.id === id);
      if (news) navigateToDetail(news);
    });
  });
}

function extractKeywords() {
  const keywords = new Set();
  allNews.forEach(berita => {
    const titleWords = berita.title.split(/\s+/);
    titleWords.forEach(word => {
      const cleanWord = word.replace(/[',"?!.:;()\-]/g, '');
      if (cleanWord.length >= 4 && cleanWord.length <= 20 && !['dengan', 'dari', 'untuk', 'akan', 'yang', 'dan', 'ini', 'itu', 'dia', 'mereka', 'telah', 'adalah', 'sebuah', 'sebagai', 'kembali', 'siap', 'film', 'baru', 'main', 'bintangi', 'ungkap', 'detail', 'hadir', 'masuk', 'tembus'].includes(cleanWord.toLowerCase())) {
        keywords.add(cleanWord);
      }
    });
    const artists = berita.artist.split(',');
    artists.forEach(artist => {
      const cleanArtist = artist.trim();
      if (cleanArtist.length >= 4 && cleanArtist.length <= 25) keywords.add(cleanArtist);
    });
  });
  const keywordArray = Array.from(keywords);
  const keywordFrequency = {};
  keywordArray.forEach(keyword => {
    let count = 0;
    allNews.forEach(berita => {
      if (berita.title.toLowerCase().includes(keyword.toLowerCase()) || berita.artist.toLowerCase().includes(keyword.toLowerCase())) count++;
    });
    keywordFrequency[keyword] = count;
  });
  const sortedKeywords = keywordArray.sort((a, b) => keywordFrequency[b] - keywordFrequency[a]);
  return sortedKeywords.slice(0, 15);
}

function renderTags() {
  const tagsDiv = document.getElementById('tagsList');
  if (!tagsDiv) return;
  let autoTags = extractKeywords();
  if (autoTags.length === 0) autoTags = ['Pengabdi Setan 3', 'Reza Rahadian', 'Joko Anwar', 'The Raid 4', 'Dune Messiah', 'Deadpool 3', 'KKN Desa Penari', 'Iko Uwais', 'Joe Taslim', 'Nicholas Saputra'];
  tagsDiv.innerHTML = autoTags.map(tag => `<div class="tag" data-tag="${tag}">#${tag}</div>`).join('');
  document.querySelectorAll('.tag').forEach(tag => {
    tag.addEventListener('click', () => {
      currentSearch = tag.textContent.replace('#', '');
      currentCategory = "all";
      const searchInput = document.getElementById('searchInput');
      if (searchInput) searchInput.value = currentSearch;
      updateUI();
      renderNews();
    });
  });
}

function updateUI() {
  const dropbtn = document.getElementById('dropbtn');
  const menu = document.getElementById('dropdownMenu');
  if (dropbtn) {
    const categoryNames = { all: "Semua Berita", horor: "Horor", drama: "Drama", romantis: "Romantis", aksi: "Aksi" };
    dropbtn.innerHTML = `<i class="fas fa-film"></i> ${categoryNames[currentCategory]} <i class="fas fa-chevron-down"></i>`;
  }
  if (menu) {
    menu.querySelectorAll('a').forEach(link => {
      const cat = link.getAttribute('data-cat');
      if (cat === currentCategory) link.classList.add('active-cat');
      else link.classList.remove('active-cat');
    });
  }
  const searchInput = document.getElementById('searchInput');
  if (searchInput && searchInput.value !== currentSearch) searchInput.value = currentSearch;
}

function initDropdown() {
  const dropbtn = document.getElementById('dropbtn');
  const menu = document.getElementById('dropdownMenu');
  if (!dropbtn || !menu) return;
  dropbtn.addEventListener('click', (e) => { e.stopPropagation(); menu.classList.toggle('show'); });
  document.addEventListener('click', (e) => { if (!dropbtn.contains(e.target) && !menu.contains(e.target)) menu.classList.remove('show'); });
  menu.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      currentCategory = link.getAttribute('data-cat');
      currentSearch = "";
      updateUI();
      renderNews();
      menu.classList.remove('show');
    });
  });
}

function initSearch() {
  const searchInput = document.getElementById('searchInput');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      currentSearch = e.target.value;
      currentCategory = "all";
      updateUI();
      renderNews();
    });
  }
}

function initProfileButton() {
  const profileBtn = document.getElementById('profileBtn');
  if (profileBtn) {
    profileBtn.addEventListener('click', () => {
      const currentUser = localStorage.getItem('ardra_currentUser');
      if (currentUser) {
        window.location.href = 'profile.html';
      } else {
        window.location.href = 'signup.html';
      }
    });
  }
}

function updateProfileDisplay() {
  const currentUser = localStorage.getItem('ardra_currentUser');
  const profileNameSpan = document.getElementById('profileName');
  if (currentUser) {
    const user = JSON.parse(currentUser);
    profileNameSpan.innerHTML = user.fullname || user.username;
  } else {
    profileNameSpan.innerHTML = 'Daftar/Masuk';
  }
}

function disableInfoCardClicks() {
  const infoCards = document.querySelectorAll('.info-card');
  infoCards.forEach(card => {
    card.style.pointerEvents = 'none';
    card.style.cursor = 'default';
  });
}

if (!localStorage.getItem('ardra_users')) {
  localStorage.setItem('ardra_users', JSON.stringify([{
    fullname: 'Administrator', username: 'admin', email: 'admin@ardra.com',
    phone: '08123456789', password: 'admin123', avatar: '👤', createdAt: new Date().toISOString()
  }]));
}

document.addEventListener('DOMContentLoaded', () => {
  renderNews();
  renderTrending();
  renderTags();
  initDropdown();
  initSearch();
  initProfileButton();
  updateProfileDisplay();
  startAutoSlide();
  disableInfoCardClicks();
  
  const prevBtn = document.querySelector('.prev-slide');
  const nextBtn = document.querySelector('.next-slide');
  if (prevBtn) prevBtn.addEventListener('click', prevSlide);
  if (nextBtn) nextBtn.addEventListener('click', nextSlide);
});