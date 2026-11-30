
<?php

// konstanta untuk mengkonfigurasi koneksi ke database
// define() digunakan untuk membuat konstanta yang nilainya tidak dapat diubah selama program berjalan.
// Konstanta ini digunakan sebagai konfigurasi koneksi database
// agar tidak perlu menuliskan informasi koneksi berulang kali.
define('DB_HOST', 'localhost'); // Alamat server database.
define('DB_USER', 'root');      // Username database.
define('DB_PASS', '');          // Password database, kosong.
define('DB_NAME', 'labtif_movie'); // Nama database yang digunakan.


class Database
{
    // Attribute $mysqli digunakan untuk menyimpan objek koneksi database.
    // Objek ini nantinya digunakan untuk menjalankan query SQL
    // serta berinteraksi dengan database.
    protected $mysqli;

    // Attribute $query digunakan untuk menyimpan query SQL
    // yang sedang dibentuk atau akan dijalankan.
    // Query dapat dibentuk secara bertahap melalui method table(), where(),
    // insert(), update(), maupun delete().
    protected $query;


    // Constructor merupakan method yang otomatis dijalankan
    // ketika class Database dibuat menjadi sebuah objek.
    // Constructor ini digunakan untuk membuat koneksi ke database.
    function __construct()
    {
        // Membuat koneksi ke database menggunakan class mysqli.
        // Parameter yang digunakan berasal dari konstanta konfigurasi:
        // DB_HOST = alamat server database
        // DB_USER = username database
        // DB_PASS = password database
        // DB_NAME = nama database yang akan dihubungkan
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // connect_errno digunakan untuk memeriksa apakah
        // terjadi kesalahan ketika proses koneksi database.
        // Jika nilainya bukan 0, berarti koneksi mengalami kegagalan.
        if ($this->mysqli->connect_errno) {

            // Menampilkan pesan koneksi gagal beserta keterangan
            // kesalahan yang diberikan oleh MySQL.
            // connect_error berisi informasi penyebab kegagalan koneksi.
            echo "Koneksi Gagal: " . $this->mysqli->connect_error;
        }
    }


    // Method table() digunakan untuk menentukan tabel database
    // yang akan digunakan dalam query.
    // Parameter $table berisi nama tabel yang ingin diakses.
    function table($table)
    {
        // Membentuk query SELECT untuk mengambil seluruh kolom
        // dan data dari tabel yang ditentukan.
        // Contoh: table('movies') menghasilkan SELECT * FROM movies.
        $this->query = "SELECT * FROM $table";

        // Mengembalikan objek Database itu sendiri.
        // return $this memungkinkan method lain dipanggil secara berantai
        // atau dikenal sebagai method chaining.
        // Contoh: ->table('movies')->where(['id' => 1])->get()
        return $this;
    }


    // Method where() digunakan untuk menambahkan kondisi WHERE
    // pada query SQL yang telah dibentuk sebelumnya.
    // Parameter $arr merupakan array asosiatif yang berisi
    // nama kolom dan nilai yang akan digunakan sebagai kondisi.
    // Contoh: ['id' => 1]
    public function where($arr = array())
    {
        // Membuat variabel $sql yang berisi perintah WHERE.
        // Kondisi kolom dan nilai akan ditambahkan setelahnya.
        $sql = ' WHERE ';

        // Memeriksa apakah array hanya memiliki satu elemen.
        // count() digunakan untuk menghitung jumlah elemen di dalam array.
        if (count($arr) == 1) {

            // foreach digunakan untuk mengambil key dan value dari array.
            // $key berisi nama kolom.
            // $value berisi nilai yang akan dicocokkan.
            foreach ($arr as $key => $value) {

                // Menambahkan kondisi kolom = nilai ke dalam query.
                // Contoh: WHERE id = 1
                $sql .= $key . ' = ' . $value;
            }

        } else {

            // Jika array memiliki lebih dari satu elemen,
            // maka setiap kondisi akan ditambahkan menggunakan AND.
            // AND digunakan agar seluruh kondisi harus terpenuhi.
            foreach ($arr as $key => $value) {

                // Menambahkan kondisi ke dalam query.
                // Contoh: WHERE title = 'Avengers' AND genre = 'Action' AND
                $sql .= $key . " = '" . $value . "' AND ";
            }

            // substr() digunakan untuk memotong string.
            // -5 berarti menghapus 5 karakter terakhir.
            // Bagian ini menghapus teks AND beserta spasi di akhir query
            // agar query tidak berakhir dengan AND.
            $sql = substr($sql, 0, -5);
        }

        // Menggabungkan query WHERE yang telah dibuat
        // dengan query sebelumnya yang tersimpan di attribute $query.
        // Contoh: SELECT * FROM movies WHERE id = 1
        $this->query .= $sql;

        // Mengembalikan objek Database agar method dapat
        // dipanggil secara berantai dengan method lainnya.
        return $this;
    }


    // Method get() digunakan untuk menjalankan query SELECT
    // dan mengambil data dari database.
    function get()
    {
        // Menjalankan query SQL yang tersimpan di attribute $query
        // menggunakan method query() milik mysqli.
        // Hasil query disimpan ke dalam variabel $result.
        $result = $this->mysqli->query($this->query);

        // Memeriksa apakah query gagal dijalankan.
        // Jika $result bernilai false, berarti terjadi kesalahan query.
        if (!$result) {

            // die() digunakan untuk menghentikan program.
            // Pesan yang ditampilkan berisi keterangan kegagalan query
            // dari MySQL melalui attribute error.
            die("Query gagal: " . $this->mysqli->error);
        }

        // fetch_all() digunakan untuk mengambil seluruh baris hasil query.
        // MYSQLI_ASSOC membuat hasil data berbentuk array asosiatif,
        // sehingga setiap nilai dapat diakses berdasarkan nama kolom.
        // Contoh: $data[0]['title']
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    // Method insert() digunakan untuk menambahkan data baru
    // ke dalam tabel database.
    // Parameter $arr berisi nama kolom dan nilai yang akan disimpan.
    // Contoh: ['title' => 'Avengers', 'genre' => 'Action']
    public function insert($arr = array())
    {
        // Mengubah query SELECT yang sebelumnya dibentuk oleh table()
        // menjadi query INSERT.
        // SELECT * FROM movies diubah menjadi INSERT INTO movies.
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        // Variabel $columns digunakan untuk menampung
        // nama-nama kolom yang akan dimasukkan ke database.
        $columns = '';

        // Variabel $vals digunakan untuk menampung
        // nilai-nilai data yang akan dimasukkan ke database.
        $vals = '';

        // Melakukan perulangan pada array data yang diterima.
        // $key berisi nama kolom, sedangkan $value berisi nilai data.
        foreach ($arr as $key => $value) {

            // Menambahkan nama kolom ke variabel $columns.
            // Setiap nama kolom dipisahkan dengan koma dan spasi.
            // Contoh: title, genre, description, cover,
            $columns .= $key . ", ";

            // Menambahkan nilai data ke variabel $vals.
            // Setiap nilai dibungkus tanda petik satu
            // dan dipisahkan dengan koma dan spasi.
            // Contoh: 'Avengers', 'Action', 'Film superhero', 'poster.jpg',
            $vals .= "'" . $value . "', ";
        }

        // Menggabungkan query INSERT dengan daftar kolom dan nilai.
        // substr() digunakan untuk menghapus 2 karakter terakhir
        // berupa koma dan spasi pada $columns maupun $vals.
        // Query yang dihasilkan misalnya:
        // INSERT INTO movies (title, genre) VALUES ('Avengers', 'Action')
        $this->query .= " (" . substr($columns, 0, -2) . ") VALUES (" . substr($vals, 0, -2) . ")";

        // prepare() digunakan untuk mempersiapkan query SQL
        // sebelum dijalankan.
        // Jika proses prepare gagal, maka die() akan menghentikan program
        // dan menampilkan pesan error dari MySQL.
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        // execute() digunakan untuk menjalankan query yang telah disiapkan.
        // Jika query berhasil dijalankan, method mengembalikan true.
        if ($q->execute()) {
            return true;
        }
    }


    // Method update() digunakan untuk memperbarui data
    // yang sudah ada di dalam tabel database.
    // Parameter $arr berisi kolom dan nilai baru yang ingin diperbarui.
    function update($arr = array())
    {
        // Karena pemanggilan method dilakukan menggunakan:
        // ->table()->where()->update()
        // maka query awal yang terbentuk adalah SELECT * FROM ... WHERE ...
        // Pada bagian ini SELECT * FROM diganti menjadi UPDATE
        // untuk membentuk query pembaruan data.
        $this->query = str_replace('SELECT * FROM', 'UPDATE', $this->query);

        // explode() digunakan untuk memisahkan query menjadi dua bagian
        // berdasarkan kata WHERE.
        // $part[0] berisi query sebelum WHERE (nama tabel).
        // $part[1] berisi query kondisi setelah WHERE.
        // Contoh:
        // UPDATE movies WHERE id = 1
        // part[0] = UPDATE movies
        // part[1] = id = 1
        $part = explode(' WHERE ', $this->query);

        // Variabel $val digunakan untuk menampung
        // kolom dan nilai yang akan diperbarui.
        $val = '';

        // Melakukan perulangan terhadap array data update.
        foreach ($arr as $key => $value) {

            // Membentuk pasangan kolom dan nilai untuk query UPDATE.
            // Setiap pasangan dipisahkan dengan koma dan spasi.
            // Contoh: title = 'Avengers', genre = 'Action',
            $val .= $key . " = '" . $value . "', ";
        }

        // Merangkai kembali query UPDATE.
        // part[0] berisi UPDATE dan nama tabel.
        // SET digunakan untuk menentukan kolom yang akan diperbarui.
        // substr($val, 0, -2) menghapus koma dan spasi terakhir.
        // part[1] berisi kondisi WHERE untuk menentukan data yang diperbarui.
        // Contoh hasil query:
        // UPDATE movies SET title = 'Avengers', genre = 'Action' WHERE id = 1
        $this->query = $part[0] . " SET " . substr($val, 0, -2) . " WHERE " . $part[1];

        // prepare() digunakan untuk mempersiapkan query UPDATE
        // sebelum dijalankan ke database.
        // Jika prepare gagal, program akan dihentikan
        // dan pesan error dari MySQL ditampilkan.
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        // execute() digunakan untuk menjalankan query UPDATE.
        // Jika query berhasil dijalankan, method mengembalikan true.
        if ($q->execute()) {
            return true;
        }

        // Baris berikut merupakan komentar yang sebelumnya digunakan
        // untuk keperluan debugging atau melihat proses pembentukan query.
        // Jika diaktifkan, echo dapat digunakan untuk menampilkan
        // query dan bagian-bagian string yang membentuk query UPDATE.
        // echo $this->query . "<br>";
        // echo $part[0] . "<br>";
        // echo $part[1] . "<br>";
        // echo $val . "<br>";
    }


    // DELETE FROM table WHERE ....
    // Method delete() digunakan untuk menghapus data
    // dari tabel database berdasarkan query yang telah dibentuk.
    // Biasanya dipanggil menggunakan:
    // ->table('movies')->where(['id' => 1])->delete()
    function delete()
    {
        // Mengubah query SELECT * yang sebelumnya dibentuk oleh table()
        // menjadi query DELETE.
        // Contoh:
        // SELECT * FROM movies WHERE id = 1
        // diubah menjadi:
        // DELETE FROM movies WHERE id = 1
        $this->query = str_replace('SELECT *', 'DELETE', $this->query);

        // prepare() digunakan untuk mempersiapkan query DELETE
        // sebelum dijalankan.
        // Jika prepare gagal, program dihentikan dan error ditampilkan.
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        // execute() menjalankan query DELETE yang telah disiapkan.
        // Data pada tabel akan dihapus sesuai kondisi WHERE.
        $q->execute();
    }
}
