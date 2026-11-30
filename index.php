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
          require_once "controller/movie.php";
          $movie = new Movie();
          $datas = $movie->getAllMovies();
          $i = 1;
          foreach ($datas as $data) {
          ?>
            <tr>
              <td><?= $i++ ?></td>
              <td>
                <img src="images/<?= $data['cover'] ?>" alt="Poster Film">
              </td>
              <td><?= $data['title'] ?></td>
              <td><?= $data['genre'] ?></td>
              <td class="deskripsi"><?= $data['description'] ?></td>
              <td class="aksi">

                <!-- modifikasi href="" tombol edit agar mengarah ke tombol file form.php -->
                <!-- dan mengirimkan id data movie -->
                <a href="">
                  <button type="button" class="edit">Edit</button>
                </a>

                <!-- modifikasi action="" form hapus agar mengarah ke file delete.php -->
                <!-- dan tambahkan properti onsumbit="" untuk menampilkan alert confirm box -->
                <form action="" method="post">

                  <!-- modifikasi value="" agar mengirimkan id data movie -->
                  <input type="hidden" name="id" value="">

                  <!-- beri type"submit" agar bisa mengirimkan id -->
                  <button type="" class="hapus">Hapus</button>
                </form>
              </td>
            </tr>

          <?php
          }
          ?>
        </tbody>
      </table>
    </div>

  </div>

</body>

</html>