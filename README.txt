# 💖 Love Adventure — Petualangan Menuju Hatimu

> Sebuah game web kecil yang dibuat bukan hanya dengan kode, tetapi juga dengan kenangan, doa, dan rasa sayang.

**Love Adventure** adalah game petualangan romantis berbasis PHP, HTML, CSS, dan JavaScript. Di dalamnya, seseorang yang spesial akan diajak melewati beberapa tempat penuh makna, menjawab kuis kenangan, membuka surat cinta, menyelesaikan teka-teki, memilih bintang harapan, menangkap hati kecil, lalu sampai di sebuah akhir manis: **Istana Hati**.

Proyek ini cocok untuk hadiah ulang tahun, anniversary, permintaan maaf, kejutan pasangan, atau sekadar cara sederhana untuk berkata:

> “Aku ingat perjalanan kita, dan aku masih ingin melanjutkannya bersamamu.”

---

## ✨ Fitur Utama

- 🎂 **Opening romantis** dengan efek teks berjalan.
- 🌷 **Kuis kenangan** yang bisa kamu ubah sesuai cerita kalian.
- 💌 **Surat cinta interaktif** yang terbuka satu per satu.
- 🌉 **Teka-teki cinta** dengan sistem jawaban dan petunjuk.
- 🌙 **Bintang harapan** berisi doa-doa manis untuk orang tersayang.
- 💖 **Mini game tangkap hati** sebelum membuka kejutan terakhir.
- 🏰 **Final message** berisi ucapan ulang tahun dan pesan pribadi.
- 🎵 **Musik latar romantis** dari file `audio/lagu.mp3`.
- 🖼️ **Foto kenangan** dari file `foto.jpg`.
- 💾 **Progress tersimpan otomatis** di browser menggunakan `localStorage`.
- 🎉 **Animasi hati dan confetti** untuk membuat suasana lebih hidup.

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

Kalau halaman sudah terbuka, biarkan petualangan kecil itu mulai menyapa seseorang yang kamu sayangi. 💕

---

## 🛠️ Bagian yang Bisa Kamu Ubah

Semua pengaturan utama ada di bagian atas file `index.php`.

### 1. Nama pasangan dan nama pengirim

```php
$namaPacar = "Indah";
$namaKamu = "Muhammad Akbar Akhmad";
```

Ubah sesuai nama orang yang ingin kamu beri kejutan dan namamu sendiri.

---

### 2. Judul game

```php
$gameTitle = "Petualangan Menuju Hatimu";
```

Kamu bisa menggantinya menjadi judul yang lebih personal, misalnya:

```php
$gameTitle = "Misi Kecil Untuk Senyummu";
```

---

### 3. Teks pembuka

```php
$openingText = "Di hari spesial ini, sebuah dunia kecil terbuka hanya untukmu...";
```

Bagian ini akan muncul di awal game dengan efek mengetik. Buatlah seolah-olah game ini sedang membuka pintu ke cerita kalian berdua.

---

### 4. Kuis kenangan

Edit array `$quiz` untuk mengganti pertanyaan, pilihan jawaban, jawaban benar, dan petunjuk.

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

Gunakan pertanyaan yang hanya kalian berdua tahu. Semakin personal, semakin terasa hangat.

---

### 5. Surat cinta

Edit array `$letters` untuk mengubah isi surat yang akan dibuka di **Hutan Pesan**.

```php
$letters = [
    [
        "title" => "Surat Senyum",
        "icon" => "💌",
        "message" => "Aku suka caramu membuat hari biasa terasa lebih hangat."
    ]
];
```

Isi surat bisa berupa ucapan terima kasih, permintaan maaf, rasa rindu, atau janji sederhana yang ingin kamu jaga.

---

### 6. Teka-teki cinta

Edit array `$riddles` untuk mengatur pertanyaan, daftar jawaban yang diterima, dan hint.

```php
$riddles = [
    [
        "question" => "Aku punya 5 huruf. Aku sederhana, tapi bisa membuat hati hangat. Aku sering kamu dengar dariku. Apakah aku?",
        "answers" => ["cinta"],
        "hint" => "Awal hurufnya C."
    ]
];
```

Jawaban akan dinormalisasi oleh sistem, sehingga huruf besar/kecil dan tanda baca tidak terlalu berpengaruh.

---

### 7. Bintang harapan

Edit array `$wishes` untuk mengubah doa yang akan dipilih pemain di **Danau Bintang**.

```php
$wishes = [
    [
        "name" => "Bintang Bahagia",
        "icon" => "⭐",
        "message" => "Semoga kamu selalu menemukan alasan untuk tersenyum setiap hari."
    ]
];
```

Pemain perlu memilih 3 bintang sebelum lanjut ke misi berikutnya.

---

### 8. Pesan terakhir

```php
$finalMessage = "Selamat ulang tahun, sayang...";
```

Ini adalah bagian paling penting. Tulis pelan-pelan. Bayangkan dia sedang membaca pesan itu sambil tersenyum.

---

## 🖼️ Mengganti Foto

File foto utama adalah:

```text
foto.jpg
```

Untuk menggantinya:

1. Siapkan foto favorit kalian.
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

1. Siapkan lagu romantis pilihanmu.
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

## 🧭 Alur Petualangan

1. **Gerbang Kenangan**  
   Pemain membaca pembuka dan mulai petualangan.

2. **Taman Pertemuan**  
   Pemain menjawab kuis tentang kenangan kalian.

3. **Hutan Pesan**  
   Pemain membuka beberapa surat cinta.

4. **Jembatan Cinta**  
   Pemain menjawab teka-teki romantis.

5. **Danau Bintang**  
   Pemain memilih 3 doa atau harapan.

6. **Misi Tangkap Hati**  
   Pemain menangkap hati kecil sampai target terpenuhi.

7. **Istana Hati**  
   Pesan terakhir, foto, dan kejutan utama terbuka.

---

## 💾 Tentang Penyimpanan Progress

Game ini menyimpan progress di browser menggunakan `localStorage` dengan key berdasarkan versi game.

```js
const storageKey = "love-adventure-state-" + game.version;
```

Artinya, kalau halaman ditutup lalu dibuka lagi di browser yang sama, progress masih bisa dilanjutkan.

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

## 💡 Tips Membuatnya Lebih Personal

- Ganti pertanyaan kuis dengan momen nyata kalian.
- Isi surat dengan kalimat yang terdengar seperti dirimu sendiri.
- Pakai foto yang punya cerita, bukan sekadar foto bagus.
- Pilih lagu yang pernah kalian dengar bersama.
- Tambahkan inside joke kecil agar dia merasa game ini benar-benar dibuat khusus untuknya.
- Tulis `finalMessage` dengan jujur. Tidak harus puitis, yang penting tulus.

---

## ⚠️ Catatan Kecil

- Game ini dirancang untuk berjalan di server lokal seperti XAMPP atau hosting yang mendukung PHP.
- Jangan menghapus folder `audio/` dan `assets/` karena file di dalamnya digunakan oleh halaman utama.
- Jika gambar atau musik tidak muncul, periksa kembali nama file dan lokasi foldernya.
- Jika progress terasa tidak berubah setelah edit data, klik **Mulai Ulang** atau bersihkan `localStorage` browser.

---

## 🌹 Penutup

Kode ini mungkin sederhana, tapi maksudnya tidak pernah sederhana.

Di balik setiap tombol, scene, surat, dan hati yang dikumpulkan, ada satu pesan yang ingin disampaikan:

> “Aku membuat ini karena kamu berarti.”

Semoga game kecil ini bisa menjadi cara manis untuk membuat seseorang merasa dipilih, dihargai, dan dicintai. 💖

---

Dibuat dengan hati,  
untuk seseorang yang pantas menerima banyak bahagia.
