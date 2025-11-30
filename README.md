# Simulasi CRUD dengan Kriptografi Stream Cipher XOR

Repository ini berisi source code aplikasi web sederhana untuk memenuhi tugas mata kuliah **Kriptografi dan Steganografi (IF502)**. Aplikasi ini mensimulasikan proses enkripsi dan dekripsi data pada database MySQL menggunakan algoritma simetris Stream Cipher XOR.

## 👤 Identitas Mahasiswa

| Atribut | Detail |
| :--- | :--- |
| **Nama** | Ahmad Haziq Mu'izzaddin Wafiq |
| **NIM** | 230401010151 |
| **Kelas** | IF502 |
| **Prodi** | PJJ Informatika |

## 📸 Preview Aplikasi

Berikut adalah tampilan antarmuka aplikasi (Form Input & Tabel Data Terenkripsi):

![Tampilan Aplikasi CRUD Kriptografi](screenshot.png)

## 🚀 Fitur Aplikasi

Aplikasi ini memiliki fitur CRUD (*Create, Read, Update, Delete*) dengan integrasi kriptografi:

1.  **Create (Input Data):**
    * User menginput teks biasa (Plaintext).
    * Sistem melakukan operasi **XOR** dengan kunci rahasia.
    * Hasil XOR di-encode ke **Base64** agar aman disimpan di database MySQL.
2.  **Read (Tampil Data):**
    * Sistem mengambil data terenkripsi (Ciphertext) dari database.
    * Data di-decode dari Base64 lalu didekripsi kembali menggunakan kunci XOR yang sama.
    * Menampilkan Plaintext yang bisa dibaca user.
3.  **Update (Edit Data):**
    * Saat form edit dibuka, data lama didekripsi otomatis.
    * Saat disimpan, data baru dienkripsi ulang.
4.  **Delete:** Menghapus data dari database.

## 🛠️ Teknologi yang Digunakan

* **Bahasa Pemrograman:** PHP (Native/Procedural)
* **Database:** MySQL
* **Styling:** Tailwind CSS (via CDN)
* **Server Lokal:** XAMPP / Laragon

## ⚙️ Cara Menjalankan (Instalasi)

1.  **Clone atau Download** repository ini.
2.  Pastikan Anda memiliki web server lokal (Laragon/XAMPP) yang aktif.
3.  **Setup Database:**
    * Buka phpMyAdmin atau HeidiSQL.
    * Buat database baru dengan nama `db_tugas_kriptografi`.
    * Import file `database.sql` yang ada di dalam folder repository ini.
4.  **Setup Project:**
    * Pindahkan folder project ke direktori server (`htdocs` untuk XAMPP atau `www` untuk Laragon).
5.  **Jalankan:**
    * Buka browser dan akses `http://localhost/nama-folder-project`.

## 🧠 Penjelasan Teknis Algoritma

Algoritma yang digunakan adalah **Stream Cipher XOR**. Prinsip kerjanya memanfaatkan sifat *reversible* dari operasi logika XOR ($\oplus$).

**Rumus:**
* **Enkripsi:** $C = P \oplus K$
* **Dekripsi:** $P = C \oplus K$

Dimana:
* $P$ = Plaintext (Pesan Asli)
* $C$ = Ciphertext (Pesan Terenkripsi)
* $K$ = Key (Kunci)

**Implementasi Kode:**
Dalam aplikasi ini, kunci (`rahasia123`) diulang (looping) sepanjang karakter pesan menggunakan operasi modulus (`%`) untuk memastikan setiap karakter pesan memiliki pasangan kunci untuk di-XOR.

```php
// Cuplikan fungsi XOR pada kode
function xor_cipher($string, $key) {
    $hasil = '';
    $len = strlen($key);
    for ($i = 0; $i < strlen($string); $i++) {
        $hasil .= $string[$i] ^ $key[$i % $len];
    }
    return $hasil;
}