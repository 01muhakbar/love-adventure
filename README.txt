LOVE ADVENTURE - Game Petualangan Romantis Spesial Ulang Tahun

STRUKTUR:
love-adventure/
  index.php
  foto.jpg
  lagu.mp3
  assets/
    bg-taman.jpg
    bg-hutan.jpg
    bg-danau.jpg
    bg-istana.jpg

CARA MENJALANKAN DI XAMPP:
1. Copy folder love-adventure ke:
   C:\xampp\htdocs\
2. Jalankan XAMPP Control Panel.
3. Klik Start pada Apache.
4. Buka browser:
   http://localhost/love-adventure/

YANG PERLU DIGANTI:
1. Buka index.php.
2. Edit bagian paling atas:
   - $namaPacar
   - $namaKamu
   - $quiz
   - $letters
   - $riddles
   - $wishes
   - $finalMessage
   - $giftHint

FOTO DAN LAGU:
- Ganti foto.jpg dengan foto kalian.
- Ganti lagu.mp3 dengan lagu pilihanmu.
- Nama file harus tetap sama agar langsung terbaca.

BACKGROUND:
- Kamu bisa mengganti file di folder assets:
  bg-taman.jpg
  bg-hutan.jpg
  bg-danau.jpg
  bg-istana.jpg

CATATAN:
- Game menyimpan progress di localStorage browser.
- Tombol "Mulai Ulang" akan menghapus progress dan mengulang dari awal.
