<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Film - Labtif Movie</title>

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      color: #333;
      margin: 0;
      padding: 40px 20px;
    }

    .container {
      max-width: 1100px;
      margin: auto;
    }

    .header {
      margin-bottom: 25px;
    }

    h1 {
      margin-bottom: 10px;
      font-size: 28px;
    }

    .header p {
      color: #777;
      font-size: 14px;
      line-height: 1.6;
    }

    .tambah {
      display: inline-block;
      background-color: #333;
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 5px;
      font-size: 14px;
      margin-top: 10px;
    }

    .tambah:hover {
      background-color: #555;
    }

    .table-container {
      background-color: white;
      border: 1px solid #e5e5e5;
      border-radius: 8px;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 750px;
    }

    th {
      background-color: #f0f0f0;
      font-size: 14px;
      font-weight: 600;
      color: #444;
    }

    th,
    td {
      padding: 14px;
      border-bottom: 1px solid #eee;
      text-align: center;
    }

    td {
      font-size: 14px;
    }

    tr:last-child td {
      border-bottom: none;
    }

    img {
      width: 65px;
      border-radius: 4px;
    }

    .deskripsi {
      text-align: left;
      line-height: 1.5;
      max-width: 300px;
    }

    .aksi {
      white-space: nowrap;
    }

    button {
      padding: 7px 11px;
      border: none;
      border-radius: 4px;
      font-size: 13px;
      cursor: pointer;
    }

    .edit {
      background-color: #eee;
      color: #333;
    }

    .edit:hover {
      background-color: #ddd;
    }

    .hapus {
      background-color: #fce8e8;
      color: #c0392b;
    }

    .hapus:hover {
      background-color: #f5d5d5;
    }

    form {
      display: inline;
    }
  </style>
</head>

<body>

  <div class="container">

    <div class="header">
      <h1>Data Film Labtif Movie</h1>
      <p>Kelola koleksi film Labtif Movie di sini. Tambahkan film baru, ubah informasinya, atau hapus film yang sudah tidak ditayangkan.</p>

      <a href="crud/form.php" class="tambah">+ Tambah Film</a>
    </div>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Genre</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          <?php
          // Memanggil file movie.php yang berisi class Movie.
          // require_once digunakan agar file tersebut hanya dimuat satu kali.
          // File ini diperlukan karena halaman membutuhkan class Movie
          // untuk mengambil data film dari database.
          require_once "controller/movie.php";

          // Membuat objek dari class Movie.
          // Saat objek dibuat, constructor pada class Movie akan dijalankan
          // dan membuat objek Database untuk menghubungkan aplikasi
          // dengan database.
          $movie = new Movie();

          // Memanggil method getAllMovies() dari objek Movie.
          // Method tersebut mengambil seluruh data film dari tabel movies.
          // Hasil pengambilan data disimpan ke dalam variabel $datas.
          // Data yang tersimpan biasanya berbentuk array berisi data
          // dari setiap film.
          $datas = $movie->getAllMovies();

          // Membuat variabel $i sebagai nomor urut film.
          // Nilai awalnya adalah 1 karena nomor urut dimulai dari 1.
          $i = 1;

          // Melakukan perulangan foreach untuk membaca setiap data
          // film yang terdapat di dalam variabel $datas.
          // Setiap satu data film yang sedang diproses disimpan
          // sementara ke dalam variabel $data.
          foreach ($datas as $data) {
          ?>

            <tr>
              <!-- Menampilkan nomor urut film.
                   Operator ++ digunakan untuk menaikkan nilai $i sebanyak 1
                   setelah nomor tersebut digunakan. -->
              <td><?= $i++ ?></td>

              <td>
                <!-- Menampilkan gambar cover film.
                     Nama file gambar diambil dari kolom cover pada data film.
                     Folder images/ digabungkan dengan nama file cover
                     untuk membentuk lokasi gambar yang akan ditampilkan. -->
                <img src="images/<?= $data['cover'] ?>" alt="Poster Film">
              </td>

              <!-- Menampilkan judul film yang diambil dari kolom title
                   pada data film yang sedang diproses. -->
              <td><?= $data['title'] ?></td>

              <!-- Menampilkan genre film yang diambil dari kolom genre
                   pada database. -->
              <td><?= $data['genre'] ?></td>

              <!-- Menampilkan deskripsi film yang diambil dari kolom description.
                   Class deskripsi digunakan untuk mengatur tampilan teks
                   melalui CSS. -->
              <td class="deskripsi"><?= $data['description'] ?></td>

              <td class="aksi">
                <!-- Tombol Edit mengarahkan pengguna ke halaman form.php.
                     Nilai ID film dimasukkan ke URL menggunakan parameter id.
                     Parameter tersebut digunakan halaman form.php untuk
                     mengetahui film mana yang akan diedit. -->
                <a href="crud/form.php?id=<?= $data['id'] ?>">
                  <button type="button" class="edit">Edit</button>
                </a>

                <!-- Form penghapusan data film.
                     Method POST digunakan untuk mengirimkan data ID film
                     ke file delete.php tanpa menampilkan ID pada URL.
                     Atribut onsubmit menjalankan konfirmasi JavaScript
                     sebelum form benar-benar dikirim. -->
                <form action="crud/delete.php" method="post" onsubmit="return confirm('Yakin ingin menghapus film ini?')">

                  <!-- Input hidden digunakan untuk mengirim ID film
                       yang akan dihapus ke file delete.php.
                       Input ini tidak terlihat oleh pengguna,
                       tetapi nilainya tetap ikut dikirim saat form disubmit. -->
                  <input type="hidden" name="id" value="<?= $data['id'] ?>">

                  <!-- Tombol submit untuk menjalankan proses penghapusan.
                       Ketika diklik, form akan mengirim ID film
                       ke file crud/delete.php. -->
                  <button type="submit" class="hapus">Hapus</button>
                </form>
              </td>
            </tr>

          <?php
            // Menutup blok perulangan foreach.
            // Setelah satu data film selesai ditampilkan dalam satu baris tabel,
            // PHP akan kembali ke foreach untuk memproses data film berikutnya.
            // Perulangan berhenti jika seluruh data di dalam $datas
            // sudah selesai diproses.
          }
          ?>
        </tbody>
      </table>
    </div>

  </div>

</body>

</html>