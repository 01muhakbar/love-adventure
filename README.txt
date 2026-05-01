# 💖 Love Adventure untuk Indah

> Untuk Indah, seseorang yang namanya tidak hanya tertulis di variabel kode, tapi juga di alasan kenapa project kecil ini dibuat.

**Love Adventure untuk Indah** adalah game web romantis berbasis **PHP, HTML, CSS, dan JavaScript**. Project ini dibuat sebagai petualangan kecil yang membawa Indah melewati kenangan, surat cinta, teka-teki, doa, dan kejutan terakhir yang tersimpan di **Istana Hati**.

Ini bukan sekadar halaman web.
Ini adalah cara sederhana untuk berkata:

> “Indah, kamu adalah bagian paling manis dari ceritaku.”

---

## 🌷 Tentang Project Ini

Project ini dibuat khusus untuk **Indah**. Di dalamnya, Indah akan diajak masuk ke dunia kecil yang penuh warna, musik, foto, pesan rahasia, dan momen-momen romantis.

Setiap scene punya makna:

- **Gerbang Kenangan** sebagai awal perjalanan.
- **Taman Pertemuan** sebagai tempat mengingat momen pertama.
- **Hutan Pesan** sebagai tempat surat-surat kecil dibuka.
- **Jembatan Cinta** sebagai tempat teka-teki hati dijawab.
- **Danau Bintang** sebagai tempat doa-doa baik dipilih.
- **Misi Tangkap Hati** sebagai permainan kecil sebelum kejutan terakhir.
- **Istana Hati** sebagai tempat pesan utama untuk Indah terbuka.

Semua bagian dibuat agar Indah merasa bahwa game ini memang bukan untuk siapa-siapa, melainkan untuk dirinya.

---

## ✨ Fitur Utama

- 🎂 Opening romantis dengan efek teks berjalan.
- 🌷 Kuis kenangan yang dibuat personal untuk Indah.
- 💌 Surat cinta interaktif yang bisa dibuka satu per satu.
- 🌉 Teka-teki cinta dengan jawaban dan petunjuk.
- 🌙 Bintang harapan berisi doa-doa baik untuk Indah.
- 💖 Mini game tangkap hati sebelum membuka kejutan akhir.
- 🏰 Pesan terakhir berisi ucapan ulang tahun dan rasa sayang.
- 🎵 Musik latar romantis dari file `audio/lagu.mp3`.
- 🖼️ Foto spesial dari file `foto.jpg`.
- 💾 Progress tersimpan otomatis di browser menggunakan `localStorage`.
- 🎉 Animasi hati dan confetti agar suasana terasa lebih hidup.

---

## 🗂️ Struktur Folder

```text
love-adventure/
├── index.php
├── foto.jpg
├── README.md
├── README.txt
├── .htaccess
├── audio/
│   └── lagu.mp3
└── assets/
    ├── bg-gerbang-kenangan.png
    ├── bg-taman-pertemuan.png
    ├── bg-hutan-pesan.png
    ├── bg-jembatan-cinta.png
    ├── bg-danau-bintang.png
    └── bg-istana-cinta.png
```

---

## 🚀 Cara Menjalankan

### Menggunakan XAMPP

1. Ekstrak folder `love-adventure`.
2. Pindahkan folder tersebut ke:

```text
C:\xampp\htdocs\
```

3. Buka **XAMPP Control Panel**.
4. Jalankan **Apache**.
5. Buka browser, lalu akses:

```text
http://localhost/love-adventure/
```

Setelah halaman terbuka, biarkan petualangan kecil ini menyapa Indah pelan-pelan. 💕

---

## 🛠️ Konfigurasi Utama

Semua pengaturan utama ada di bagian atas file `index.php`.

### 1. Nama Indah dan nama pembuat

```php
$namaPacar = "Indah";
$namaKamu = "Muhammad Akbar Akhmad";
```

Bagian ini menentukan nama yang akan muncul di game. Karena project ini dibuat khusus untuk Indah, nama `Indah` menjadi pusat dari cerita kecil ini.

---

### 2. Judul game

```php
$gameTitle = "Petualangan Menuju Hatimu";
```

Judul ini menggambarkan inti project: sebuah perjalanan kecil yang ujungnya bukan sekadar menang game, tapi sampai ke hati Indah.

---

### 3. Teks pembuka

```php
$openingText = "Di hari spesial ini, sebuah dunia kecil terbuka hanya untukmu...";
```

Teks ini akan muncul di awal game dengan efek mengetik. Bagian ini seperti pintu pertama sebelum Indah masuk ke cerita yang sudah disiapkan untuknya.

---

## 🌷 Kuis Kenangan

Bagian kuis ada pada array `$quiz`.

```php
$quiz = [
    [
        "question" => "Di mana pertama kali aku nembak kamu?",
        "choices" => ["Pantai", "Bioskop", "Malino", "Taman"],
        "correct" => "Malino",
        "hint" => "Tempat sederhana, tapi jadi awal cerita yang manis."
    ]
];
```

Kuis ini dibuat agar Indah tidak hanya bermain, tapi juga mengingat kembali momen-momen yang pernah menjadi bagian dari perjalanan kalian.

---

## 💌 Surat untuk Indah

Surat cinta berada di array `$letters`.

```php
$letters = [
    [
        "title" => "Surat Senyum",
        "icon" => "💌",
        "message" => "Aku suka caramu membuat hari biasa terasa lebih hangat."
    ]
];
```

Setiap surat adalah potongan kecil dari perasaan yang mungkin tidak selalu sempat terucap langsung. Di sini, kata-kata diberi tempat agar Indah bisa membacanya satu per satu.

---

## 🌉 Teka-teki Cinta

Teka-teki berada di array `$riddles`.

```php
$riddles = [
    [
        "question" => "Aku punya 5 huruf. Aku sederhana, tapi bisa membuat hati hangat. Aku sering kamu dengar dariku. Apakah aku?",
        "answers" => ["cinta"],
        "hint" => "Awal hurufnya C."
    ]
];
```

Jawaban akan dinormalisasi oleh sistem, jadi huruf besar/kecil dan tanda baca tidak terlalu berpengaruh. Yang penting, Indah bisa sampai ke jawaban yang benar dengan senyum kecil di wajahnya.

---

## 🌙 Bintang Harapan untuk Indah

Doa dan harapan berada di array `$wishes`.

```php
$wishes = [
    [
        "name" => "Bintang Bahagia",
        "icon" => "⭐",
        "message" => "Semoga kamu selalu menemukan alasan untuk tersenyum setiap hari."
    ]
];
```

Di bagian ini, Indah akan memilih beberapa bintang. Setiap bintang membawa doa baik: bahagia, sehat, kuat, dimudahkan langkahnya, dan selalu merasa dicintai.

---

## 🏰 Pesan Terakhir

Pesan utama berada di variabel `$finalMessage`.

```php
$finalMessage = "Selamat ulang tahun, sayang...";
```

Ini adalah bagian paling penting dari seluruh project. Setelah semua scene dilewati, Indah akan sampai di akhir perjalanan dan membaca pesan yang memang disiapkan khusus untuknya.

Bagian ini bisa kamu ubah menjadi lebih panjang, lebih personal, atau lebih sederhana. Yang penting, tulis dengan jujur.

---

## 🖼️ Mengganti Foto

File foto utama adalah:

```text
foto.jpg
```

Untuk menggantinya:

1. Siapkan foto terbaik atau foto yang punya kenangan dengan Indah.
2. Ubah nama file menjadi `foto.jpg`.
3. Timpa file lama di folder utama `love-adventure`.

Pastikan formatnya benar-benar `.jpg` agar langsung terbaca oleh game.

---

## 🎵 Mengganti Musik

Musik latar berada di:

```text
audio/lagu.mp3
```

Untuk menggantinya:

1. Siapkan lagu romantis yang punya makna untuk kalian.
2. Ubah nama file menjadi `lagu.mp3`.
3. Simpan di folder `audio/`.

Catatan: beberapa browser tidak mengizinkan musik otomatis menyala sebelum pengguna menyentuh halaman. Karena itu, game menyediakan tombol musik agar lagu bisa diputar setelah interaksi pertama.

---

## 🌄 Mengganti Background

Background tiap scene berada di folder `assets/`.

| Scene | File |
|---|---|
| Gerbang Kenangan | `assets/bg-gerbang-kenangan.png` |
| Taman Pertemuan | `assets/bg-taman-pertemuan.png` |
| Hutan Pesan | `assets/bg-hutan-pesan.png` |
| Jembatan Cinta | `assets/bg-jembatan-cinta.png` |
| Danau Bintang | `assets/bg-danau-bintang.png` |
| Istana Cinta | `assets/bg-istana-cinta.png` |

Kamu bisa mengganti file-file tersebut dengan gambar lain, asal nama filenya tetap sama. Kalau ingin mengubah nama file, sesuaikan juga bagian `backgrounds` di `index.php`.

---

## 💾 Penyimpanan Progress

Game ini menyimpan progress di browser menggunakan `localStorage`.

```js
const storageKey = "love-adventure-state-" + game.version;
```

Artinya, kalau halaman ditutup lalu dibuka lagi di browser yang sama, progress Indah masih bisa dilanjutkan.

Untuk mengulang dari awal, klik tombol:

```text
Mulai Ulang
```

---

## 🧩 Teknologi yang Digunakan

- **PHP** untuk menyimpan konfigurasi game dan mengirim data ke JavaScript.
- **HTML** untuk struktur halaman.
- **CSS** untuk tampilan romantis, animasi, dan responsivitas.
- **JavaScript** untuk logika game, scene, musik, progress, mini game, dan interaksi.
- **localStorage** untuk menyimpan progress pemain di browser.

---

## 💡 Tips agar Lebih Spesial untuk Indah

- Pakai pertanyaan kuis yang hanya kalian berdua tahu.
- Tambahkan kalimat yang sering kamu ucapkan ke Indah.
- Gunakan foto yang punya cerita, bukan hanya foto yang bagus.
- Pilih lagu yang pernah kalian dengar bersama.
- Sisipkan inside joke kecil agar Indah merasa game ini benar-benar dibuat untuknya.
- Tulis pesan akhir dengan bahasa yang paling mirip dirimu sendiri.

---

## ⚠️ Catatan Kecil

- Game ini dirancang untuk berjalan di server lokal seperti XAMPP atau hosting yang mendukung PHP.
- Jangan menghapus folder `audio/` dan `assets/` karena file di dalamnya digunakan oleh halaman utama.
- Jika gambar atau musik tidak muncul, periksa kembali nama file dan lokasi foldernya.
- Jika progress terasa tidak berubah setelah edit data, klik **Mulai Ulang** atau bersihkan `localStorage` browser.

---

## 🌹 Penutup untuk Indah

Indah,

Kalau suatu hari kamu membuka project ini, semoga kamu tahu bahwa setiap baris kode di dalamnya punya satu tujuan sederhana: membuatmu tersenyum.

Game ini mungkin kecil. Fiturnya mungkin sederhana. Tapi rasa yang ingin disampaikan di dalamnya tidak kecil sama sekali.

> “Untuk Indah, terima kasih sudah menjadi alasan di balik petualangan ini. Semoga kamu selalu merasa dipilih, dihargai, dan dicintai.”

---

Dibuat dengan hati,  
oleh **Muhammad Akbar Akhmad**,  
untuk **Indah**, seseorang yang terkhusus. 💖
