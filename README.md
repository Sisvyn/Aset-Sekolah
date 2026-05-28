# Aset-Sekolah
📚 PHP Aset Sekolah

Web sederhana berbasis PHP untuk mengelola data aset sekolah seperti meja, kursi, komputer, proyektor, dan perlengkapan lainnya.

✨ Fitur

- Menambah data aset
- Mengedit data aset
- Menghapus data aset
- Menampilkan daftar aset
- Menyimpan informasi:
  - Nama benda
  - Jumlah
  - Kondisi kualitas
- Tampilan sederhana dan mudah digunakan

🗃️ File

- PHP
- MySQL
- CSS
- JAVASCRIPT

📂 Struktur Data

id| INT| ID aset
Nama Field| Tipe Data| Keterangan
nama_benda| VARCHAR| Nama barang/aset
jumlah| INT| Jumlah barang
kondisi| VARCHAR| Kondisi barang

📋 Contoh Data

Nama Benda| Jumlah| Kondisi
Kursi| 50| Baik
Meja| 30| Sangat Baik
Komputer| 15| Rusak Ringan
Proyektor| 5| Baik

🗄️ Contoh SQL Database

CREATE TABLE aset (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_benda VARCHAR(100),
    jumlah INT,
    kondisi VARCHAR(50)
);

📄 License

Free to use untuk pembelajaran dan pengembangan.
