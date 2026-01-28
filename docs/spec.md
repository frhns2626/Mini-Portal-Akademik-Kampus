1. Persiapkan Database (Migration & Seeder )
   buatlah struktur databae untuk tabel courses (Mata kuliah), pastikan anda menjalankan perintah migrasi dan mengisi data awal (seeder) agar aplikasi bisa diuju

spesifikasi tabel courses

- id (UUID)
  -course_code(string, unique) - contoh: : "CS101"
- name (string) contoh 3
- lecturer (string) - nama dosen pengampu
- description (text)
- category (string) - contoh: "Wajib", "Perminatan"

Tugas: Buatlah sebuah seeder yang mengisi tabel tersebut dengan minimal 15 data dummy mata kuliah yang bervariasi.

2. Fitur Utama (Halaman Daftar Mata Kuliah)
   Buatlah satu halaman utama yang merender data secara server side rendering(SSR) menggunakan laravel blade

- Tampilan: Tampilkan daftar mata kuliah dalam bentuk Card atau table yang responsif menggunakan TAilwindcss
- informasi: setiap card/baris harus menampilkan Kode, Nama MK, SKS, dan dosen
- Layouting: Gunakan Sistem @extends atau blade component untuk membungkus layout utama(Navbar, content, Footer)

3. fitur interaktif (API & Javscript)
   Tambahkan fitur pencarian (Search Bar) di bagian atas daftar mata kuliah dengan ketentuan
   -pencarian real-time : Saaat user mengetik nama mata kuliah, daftar dibawahnya otomatis terfilter tanpa melakukan refresh halaman (Full page reloed)

- mekanisme 1 : buatlah API Endpoint di routes/api.php yang mengembalikan data JSON berdasarkan query pencarian. 2. Gunakan JS (Fetch API atau axios)untuk menanggapi api tersebut. 3. update DOM secara dinamis menggunakan data dari API

4. standar styling (TAilwindcss)
   tampilan akan dinilai dari segi kerapihan dan fungsionalitas
   -gunakan layouting yang responsif (mobile friendly)
   -berikan state visual pada tombol atau input (contoh hover, focus, active)

- implementasikan pagination (boleh SSR maupun API) dan pastikan styling nya menyatu dengan tailwindcss

5. APLIKASI HARUS BERJALAN DI LARAVEL
6. Berikan instruksi di file readme.md tentang cara menjalankan
