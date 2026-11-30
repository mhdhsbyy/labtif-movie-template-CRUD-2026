
<?php

// require_once digunakan untuk memasukkan file eksternal
// ke dalam program PHP.
// __DIR__ berisi lokasi direktori file ini.
// "../model/database.php" berarti mengambil file database.php
// yang berada di dalam folder model, satu tingkat di atas folder controller.
require_once __DIR__ . "/../model/database.php";


// Class Movie digunakan untuk mengelola data film
// serta menghubungkan proses pengelolaan film
// dengan class Database untuk berinteraksi dengan database.
class Movie
{
    // Attribute $db digunakan untuk menyimpan objek dari class Database.
    // Attribute ini digunakan sebagai perantara untuk menjalankan query
    // seperti mengambil, menambah, mengubah, dan menghapus data film.
    // protected berarti attribute hanya dapat diakses dari dalam class ini
    // dan class turunannya.
    protected $db;


    // Constructor merupakan method yang otomatis dijalankan
    // ketika class Movie dibuat menjadi sebuah objek.
    // Constructor digunakan untuk menginisialisasi kebutuhan objek Movie.
    function __construct()
    {
        // Membuat objek baru dari class Database
        // kemudian menyimpannya ke dalam attribute $db.
        // Dengan demikian, seluruh method di class Movie
        // dapat menggunakan objek Database untuk mengakses data.
        $this->db = new Database();
    }


    // Method getAllMovies() digunakan untuk mengambil
    // seluruh data film yang tersimpan di dalam database.
    function getAllMovies()
    {
        // Memanggil method table() untuk menentukan tabel movies.
        // Kemudian method get() digunakan untuk menjalankan query SELECT
        // dan mengambil seluruh data film dari tabel tersebut.
        // Hasilnya berupa array asosiatif yang berisi data film.
        return $this->db->table('movies')->get();
    }


    // Method getMovieById() digunakan untuk mengambil data film
    // berdasarkan ID tertentu.
    // Parameter $id berisi ID film yang ingin dicari.
    function getMovieById($id)
    {
        // Method table('movies') menentukan tabel yang akan diakses.
        // Method where(['id' => $id]) menambahkan kondisi pencarian
        // berdasarkan kolom id sesuai nilai parameter yang diterima.
        // Method get() menjalankan query dan mengembalikan data film.
        // Contoh query: SELECT * FROM movies WHERE id = 1
        return $this->db->table('movies')->where(['id' => $id])->get();
    }


    // Method addMovie() digunakan untuk menambahkan
    // data film baru ke dalam database.
    // Parameter $data berisi data film yang akan disimpan,
    // seperti title, genre, description, dan cover.
    function addMovie($data)
    {
        // Method table('movies') menentukan tabel movies
        // sebagai tempat penyimpanan data.
        // Method insert($data) digunakan untuk membentuk
        // dan menjalankan query INSERT berdasarkan array data yang diterima.
        // Hasil dari method insert() dikembalikan kepada pemanggil method ini.
        return $this->db->table('movies')->insert($data);
    }


    // Method updateMovie() digunakan untuk memperbarui
    // data film yang sudah tersimpan di dalam database.
    // Parameter $id digunakan untuk menentukan film yang akan diperbarui.
    // Parameter $data berisi nilai baru dari data film.
    function updateMovie($id, $data)
    {
        // Method table('movies') menentukan tabel yang akan diperbarui.
        // Method where(['id' => $id]) menentukan data film
        // yang akan diperbarui berdasarkan ID.
        // Method update($data) mengirimkan data baru
        // untuk menggantikan nilai kolom sebelumnya.
        // Contoh query: UPDATE movies SET title = 'Judul Baru' WHERE id = 1
        // Nilai return dari method update() dikembalikan
        // agar dapat digunakan untuk memeriksa keberhasilan proses update.
        return $this->db->table('movies')->where(['id' => $id])->update($data);
    }


    // Method deleteMovie() digunakan untuk menghapus
    // data film dari database berdasarkan ID.
    // Parameter $id berisi ID film yang ingin dihapus.
    function deleteMovie($id)
    {
        // Method table('movies') menentukan tabel yang akan digunakan.
        // Method where(['id' => $id]) menentukan data film
        // yang akan dihapus berdasarkan ID.
        // Method delete() menjalankan query DELETE
        // untuk menghapus data yang sesuai dengan kondisi tersebut.
        // Contoh query: DELETE FROM movies WHERE id = 1
        // Nilai return dari method delete() dikembalikan
        // kepada pemanggil method ini.
        return $this->db->table('movies')->where(['id' => $id])->delete();
    }
}
?>
