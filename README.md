# KantongKu

Aplikasi pencatat dan analisis keuangan pribadi berbasis web yang dibangun dengan **Laravel** dan **Google Gemini AI**. Dirancang untuk mempermudah pencatatan arus kas harian menggunakan bahasa sehari-hari, pemindaian foto struk belanja, pengelolaan multi-dompet, pemantauan anggaran bulanan, serta konsultasi keuangan berbasis AI.

---

## Fitur Utama

- **Catat Transaksi dengan Bahasa Santai (AI Natural Language Parser)**
  Mencatat pemasukan, pengeluaran, maupun transfer antar-dompet cukup dari satu kalimat bebas. Mendukung variasi nominal percakapan Indonesia (`goceng`, `ceban`, `cepek`, `rb`, `jt`), ekstraksi banyak item sekaligus, deteksi tanggal relatif (`hari ini`, `kemarin`), serta klasifikasi kategori otomatis.
- **Scan Struk & Foto Nota (Multimodal AI)**
  Unggah atau tempel (*paste*) gambar struk belanja (`JPG`, `PNG`, `WebP`) untuk membaca item, nominal, dan kategorinya secara otomatis ke dalam riwayat transaksi.
- **Tanya AI (AI Financial Insight)**
  Asisten tanya-jawab keuangan yang menganalisis kondisi kas pengguna secara kontekstual berdasarkan saldo dompet aktual, perbandingan pengeluaran bulan berjalan dengan bulan lalu, dan sisa anggaran tiap kategori.
- **Manajemen Multi-Dompet & Transfer**
  Mendukung berbagai sumber dana (Tunai, Rekening Bank, E-Wallet) dengan kalkulasi saldo otomatis per dompet serta pencatatan transfer antar-dompet tanpa mendistorsi total pengeluaran.
- **Anggaran Bulanan & Peringatan Otomatis**
  Pengaturan batas pengeluaran per kategori lengkap dengan *progress bar* dan notifikasi otomatis saat pemakaian mencapai 80% atau melewati batas.
- **Ringkasan Visual, Filter & Keamanan Data**
  Dilengkapi grafik tren pengeluaran harian (*sparkline*), rincian per kategori, filter periode/dompet/pencarian, *soft delete* dengan fitur **Urungkan (Undo)**, isolasi data per akun pengguna, serta *rate limiting* pada endpoint AI.

---

## Tech Stack

- **Backend:** PHP 8.2+, Laravel
- **AI Integration:** Google Gemini API (`generateContent` teks & multimodal gambar)
- **Frontend:** Blade Template, Vanilla JavaScript, Custom CSS (Responsive & Dark/Light Mode)
- **Database:** MySQL / SQLite (Eloquent ORM & Migrations)
- **Testing:** PHPUnit / Laravel Feature & Unit Tests

---

## Struktur Modul Utama

- `app/Services/ExpenseParserService.php` — Pemrosesan input teks alami & gambar struk menjadi data transaksi terstruktur.
- `app/Services/ExpenseInsightService.php` & `app/Ai/Agents/ExpenseInsightAgent.php` — Penyusunan konteks data keuangan pengguna dan generasi jawaban analisis AI.
- `app/Http/Controllers/ExpenseChatController.php` — Pengelolaan endpoint transaksi AI, scan struk, input manual, Tanya AI, serta *soft delete/restore*.
- `app/Http/Controllers/DompetController.php` & `app/Http/Controllers/AnggaranController.php` — Pengelolaan sumber dana dan batas anggaran bulanan.
- `tests/Feature/TransaksiFondasiTest.php` — Pengujian otomatis untuk autentikasi, isolasi data, kalkulasi saldo, scan struk multimodal, Tanya AI, dan *rate limit*.
