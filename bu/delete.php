<?php

// Memanggil file movie.php yang berada di folder controller.
// File tersebut berisi class Movie yang digunakan untuk
// mengelola operasi data film, termasuk menghapus data film.
//
// __DIR__ menghasilkan path direktori dari file PHP saat ini.
// ../ digunakan untuk naik satu tingkat direktori,
// kemudian masuk ke folder controller.
//
// require_once memastikan file hanya dimuat satu kali,
// sehingga class Movie tidak dimuat berulang.
require_once __DIR__ . "/../controller/movie.php";

// Membuat objek Movie.
//
// Dengan membuat objek ini, method yang terdapat di dalam class Movie
// dapat digunakan untuk melakukan operasi terhadap data film.
//
// Constructor Movie akan dijalankan dan membuat objek Database
// yang digunakan untuk mengakses database.
$movie = new Movie();

// Memeriksa apakah ID film dikirim melalui metode POST.
//
// $_POST digunakan untuk mengambil data yang dikirim
// melalui form HTML dengan method="post".
//
// isset($_POST['id']) digunakan untuk mengecek apakah
// variabel id tersedia di dalam data POST.
//
// Jika ID tersedia, maka proses penghapusan film akan dijalankan.
// Jika ID tidak tersedia, maka program akan menjalankan bagian else.
if (isset($_POST['id'])) {

    // Mengambil ID film yang dikirim melalui form menggunakan POST.
    // Nilai ID berasal dari input hidden pada form hapus
    // yang memiliki name="id".
    //
    // ID ini digunakan sebagai penanda film mana yang akan dihapus
    // dari database, sehingga tidak semua data film terhapus.
    $id = $_POST['id'];

    // Memanggil method deleteMovie() dari objek Movie
    // dengan mengirimkan ID film sebagai argumen.
    //
    // Method deleteMovie() akan meneruskan ID tersebut ke Database
    // untuk menjalankan query penghapusan data film
    // berdasarkan ID yang sesuai.
    $movie->deleteMovie($id);

    // Menampilkan pesan pemberitahuan menggunakan JavaScript alert.
    // Pesan ini memberitahu pengguna bahwa data film berhasil dihapus.
    //
    // window.location.href digunakan untuk mengarahkan pengguna
    // kembali ke halaman index.php setelah alert ditampilkan
    // dan pengguna menekan tombol OK.
    echo "<script>
        alert('Data film berhasil dihapus');
        window.location.href='../index.php';
    </script>";

} else {

    // Bagian else dijalankan apabila ID film tidak ditemukan
    // atau tidak dikirim melalui metode POST.
    //
    // Kondisi ini terjadi apabila isset($_POST['id']) bernilai false,
    // sehingga proses penghapusan tidak dijalankan.

    // Menampilkan pesan pemberitahuan bahwa ID film tidak ditemukan.
    // Setelah pengguna menekan tombol OK pada alert,
    // halaman akan diarahkan kembali ke index.php.
    echo "<script>
        alert('ID film tidak ditemukan');
        window.location.href='../index.php';
    </script>";
}
?>