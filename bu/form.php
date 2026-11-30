
<?php
// Memanggil file movie.php yang berada di folder controller.
// File tersebut berisi class Movie yang digunakan untuk
// mengelola data film, seperti mengambil, menambah,
// memperbarui, dan menghapus data film.
//
// __DIR__ menghasilkan path direktori file yang sedang dijalankan.
// ../ digunakan untuk naik satu tingkat direktori.
// require_once memastikan file hanya dimuat satu kali.
require_once __DIR__ . "/../controller/movie.php";

// Membuat objek Movie agar dapat menggunakan method
// yang tersedia di dalam class Movie.
//
// Constructor Movie akan dijalankan saat objek dibuat,
// termasuk membuat objek Database untuk koneksi database.
$movie = new Movie();

// Mengecek apakah terdapat ID pada URL.
//
// $_GET digunakan untuk mengambil data yang dikirim
// melalui URL dengan metode GET.
//
// isset() mengecek apakah parameter id tersedia.
// Operator ternary (? :) menentukan nilai $id:
//
// Jika id tersedia, maka nilai id dari URL disimpan.
// Jika id tidak tersedia, maka $id diisi null.
//
// Contoh:
// form.php       -> $id bernilai null
// form.php?id=5  -> $id bernilai 5
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Menentukan mode form yang digunakan.
//
// empty($id) mengecek apakah nilai $id kosong.
// Operator ! (negasi) membalik hasil pengecekan empty().
//
// Jika $id kosong, $isEdit bernilai false,
// yang berarti form digunakan untuk menambah film.
//
// Jika $id berisi ID film, $isEdit bernilai true,
// yang berarti form digunakan untuk mengedit film.
$isEdit = !empty($id);

// Menyiapkan variabel $film untuk menyimpan data film.
//
// Nilai null digunakan sebagai nilai awal karena
// pada mode tambah belum ada data film yang diambil.
//
// Pada mode edit, variabel ini nantinya diisi dengan
// data film yang diperoleh dari database.
$film = null;

// Mengecek apakah form sedang digunakan untuk mengedit film.
//
// Jika $isEdit bernilai true, maka proses pengambilan
// data film berdasarkan ID akan dijalankan.
if ($isEdit) {

    // Memanggil method getMovieById() dari objek Movie
    // untuk mengambil data film berdasarkan ID yang terdapat pada URL.
    //
    // Nilai $id dikirim sebagai argumen ke method tersebut.
    // Hasil pengambilan data dari database disimpan
    // ke dalam variabel $result.
    $result = $movie->getMovieById($id);

    // Mengambil data film pertama dari array hasil pencarian.
    //
    // $result[0] berarti mengambil elemen pertama pada array $result.
    // Data film tersebut kemudian disimpan ke variabel $film.
    //
    // Data $film nantinya digunakan untuk mengisi input form
    // dan menampilkan poster film yang sudah tersimpan.
    $film = $result[0];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Edit Film' : 'Tambah Film' ?> - Labtif Movie</title>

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
            max-width: 650px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
        }

        h1 {
            margin-top: 0;
            font-size: 26px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #888;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button,
        .kembali {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .simpan {
            background-color: #333;
            color: white;
        }

        .simpan:hover {
            background-color: #555;
        }

        .kembali {
            background-color: #eee;
            color: #333;
        }

        .kembali:hover {
            background-color: #ddd;
        }

        .poster-preview {
            width: 130px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1><?= $isEdit ? 'Edit Film' : 'Tambah Film' ?></h1>

        <p class="subtitle">
            <?= $isEdit
                ? 'Perbarui informasi film yang sudah tersedia di koleksi Labtif Movie.'
                : 'Masukkan informasi film baru untuk menambahkan film ke koleksi Labtif Movie.' ?>
        </p>

        <form method="post" enctype="multipart/form-data">

            <div class="form-group">
                <label for="title">Judul Film</label>
                <input type="text" id="title" name="title"
                    placeholder="Masukkan judul film"
                    value="<?= htmlspecialchars($film['title'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="genre">Genre</label>
                <input type="text" id="genre" name="genre"
                    placeholder="Masukkan genre film"
                    value="<?= htmlspecialchars($film['genre'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description"
                    placeholder="Masukkan deskripsi film"
                required><?= htmlspecialchars($film['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="cover">Poster Film</label>

            <?php if ($isEdit): ?>
                <?php
                // Memeriksa apakah form sedang berada dalam mode edit.
                // Jika $isEdit bernilai true, kode di dalam kondisi ini
                // dijalankan untuk menampilkan poster film yang sudah tersimpan.
                // Jika false, bagian ini dilewati karena film baru
                // belum memiliki poster.
                ?>
                <p>Poster saat ini:</p>
                <img src="../images/<?= htmlspecialchars($film['cover']) ?>"
                    alt="Poster film"
                    class="poster-preview">

                <p class="subtitle">Kosongkan jika tidak ingin mengganti poster.</p>
            <?php endif; ?>

                <input type="file" id="cover" name="cover"
                    accept="image/*" <?= $isEdit ? '' : 'required' ?>>
            </div>

            <div class="button-group">
                <button type="submit"
                    name="<?= $isEdit ? 'update' : 'submit' ?>"
                    class="simpan">
                    <?= $isEdit ? 'Update Film' : 'Simpan Film' ?>
                </button>

                <a href="../index.php" class="kembali">Kembali</a>
            </div>

        </form>

        <?php
        // Logic tambah data ASLI (tidak diubah)
        // Membuat objek Movie agar dapat menggunakan method
        // yang tersedia di dalam class Movie.
        $movie = new Movie();

        // Memeriksa apakah tombol submit pada form telah dikirim.
        // isset() digunakan untuk mengecek apakah variabel tersebut tersedia.
        if (isset($_POST['submit'])) {

            // Mengambil nilai judul film dari form menggunakan metode POST.
            $title = $_POST['title'];

            // Mengambil nilai genre film dari form menggunakan metode POST.
            $genre = $_POST['genre'];

            // Mengambil nilai deskripsi film dari form menggunakan metode POST.
            $description = $_POST['description'];

            // Mengambil nama file cover yang diunggah melalui form.
            // $_FILES digunakan untuk mengakses informasi file yang diupload.
            // ['name'] berisi nama asli file.
            $cover = $_FILES['cover']['name'];

            // Menentukan lokasi penyimpanan file cover.
            // ../ digunakan untuk naik satu folder.
            // images/ merupakan folder tempat gambar akan disimpan.
            // basename() mengambil nama file dari suatu path.
            $path = "../images/" . basename($cover);

            // Memindahkan file yang diupload dari lokasi sementara
            // ke folder images yang telah ditentukan pada variabel $path.
            // tmp_name berisi lokasi sementara file yang diupload.
            move_uploaded_file($_FILES['cover']['tmp_name'], $path);

            // Membuat array asosiatif yang berisi data film.
            // Data ini nantinya akan dikirim ke method addMovie()
            // untuk disimpan ke database.
            $data = [
                // Menyimpan judul film ke dalam array dengan key title.
                'title' => $title,

                // Menyimpan genre film ke dalam array dengan key genre.
                'genre' => $genre,

                // Menyimpan deskripsi film ke dalam array dengan key description.
                'description' => $description,

                // Menyimpan nama file cover ke dalam array dengan key cover.
                'cover' => $cover
            ];

            // Memanggil method addMovie() dari objek $movie
            // untuk menyimpan data film ke database.
            // Jika proses penyimpanan berhasil dan mengembalikan true,
            // maka kode di dalam if akan dijalankan.
            if ($movie->addMovie($data)) {

                // Menampilkan alert (popup) bahwa data berhasil disimpan.
                // window.location.href digunakan untuk mengarahkan
                // pengguna kembali ke halaman index.php.
                echo "<script>alert('Data berhasil disimpan'); window.location.href='../index.php';</script>";
            }
        }

        // Logic edit data
        // Memeriksa apakah tombol Update Film dikirim melalui form.
        // name="update" pada tombol submit akan menghasilkan
        // $_POST['update'] ketika tombol tersebut diklik.
        if (isset($_POST['update'])) {

            // Mengambil judul film dari input form yang dikirim
            // menggunakan metode POST.
            $title = $_POST['title'];

            // Mengambil genre film dari input form.
            $genre = $_POST['genre'];

            // Mengambil deskripsi film dari textarea.
            $description = $_POST['description'];

            // Menggunakan cover lama jika pengguna tidak mengupload cover baru.
            // $film['cover'] berisi nama file poster lama yang sebelumnya
            // diambil dari database berdasarkan ID film.
            // Nilai ini menjadi nilai awal cover sebelum diperiksa
            // apakah pengguna memilih file baru.
            $cover = $film['cover'];

            // Memeriksa apakah pengguna mengupload cover baru.
            // !empty() memastikan nama file tidak kosong.
            // Jika nama file tersedia, berarti pengguna memilih
            // file baru untuk menggantikan poster sebelumnya.
            if (!empty($_FILES['cover']['name'])) {

                // Mengambil nama file cover baru yang diupload.
                // Nama file ini akan digunakan untuk disimpan
                // pada kolom cover di database.
                $cover = $_FILES['cover']['name'];

                // Menentukan lokasi penyimpanan cover baru.
                // ../ digunakan untuk naik satu tingkat direktori.
                // images/ adalah folder tempat poster disimpan.
                // basename() mengambil nama file dari path.
                $path = "../images/" . basename($cover);

                // Memindahkan file cover baru dari lokasi sementara upload
                // ke folder images sesuai lokasi pada variabel $path.
                // tmp_name berisi lokasi sementara file yang diupload PHP.
                move_uploaded_file($_FILES['cover']['tmp_name'], $path);
            }

            // Membuat array asosiatif yang berisi data film terbaru.
            // Array ini akan digunakan sebagai parameter
            // untuk method updateMovie().
            //
            // Key array disesuaikan dengan nama kolom database,
            // sedangkan value berisi nilai terbaru dari form
            // atau nama cover lama jika cover tidak diganti.
            $data = [
                // Menyimpan judul film terbaru.
                'title' => $title,

                // Menyimpan genre film terbaru.
                'genre' => $genre,

                // Menyimpan deskripsi film terbaru.
                'description' => $description,

                // Menyimpan nama file cover baru atau cover lama.
                'cover' => $cover
            ];

            // Memanggil method updateMovie() dari objek Movie
            // untuk memperbarui data film di database.
            //
            // Parameter pertama ($id) menentukan film yang akan diperbarui.
            // Parameter kedua ($data) berisi seluruh data film yang baru.
            //
            // Jika method updateMovie() berhasil dan mengembalikan true,
            // maka kode di dalam if akan dijalankan.
            if ($movie->updateMovie($id, $data)) {

                // Menampilkan popup bahwa data film berhasil diperbarui.
                // window.location.href mengarahkan pengguna kembali
                // ke halaman index.php setelah alert ditampilkan.
                echo "<script>alert('Data berhasil diperbarui'); window.location.href='../index.php';</script>";
            }
        }
        ?>

    </div>

</body>

</html>
