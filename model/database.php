<?php

// konstanta untuk mengkonfigurasi koneksi ke database
define('DB_HOST', 'localhost'); // Alamat server database.
define('DB_USER', 'root');      // Username database.
define('DB_PASS', '');          // Password database, kosong.
define('DB_NAME', 'labtif_movie'); // Nama database yang digunakan.


class Database
{
    protected $mysqli; // attribute untuk menyimpan koneksi ke database
    protected $query; // attribute untuk menyimpan query

    // constructor untuk membuat koneksi
    function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($this->mysqli->connect_errno) {
            echo "Koneksi Gagal: " . $this->mysqli->connect_error;
        }
    }

    // method untuk menampilkan semua data dalam table
    function table($table)
    {
        $this->query = "SELECT * FROM $table";
        return $this;
    }

    // methode untuk membuat query WHERE
    public function where($arr = array())
    {
        $sql = ' WHERE ';

        if (count($arr) == 1) {
            foreach ($arr as $key => $value) {
                $sql .= $key . ' = ' . $value;
            }
        } else {
            foreach ($arr as $key => $value) {
                $sql .= $key . " = '" . $value . "' AND ";
            }
            $sql = substr($sql, 0, -5);
        }
        $this->query .= $sql;
        return $this;
    }

    // methode untuk menjalankan query
    function get()
    {
        $result = $this->mysqli->query($this->query);
        if (!$result) {
            die("Query gagal: " . $this->mysqli->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // method untuk membuat query insert (tambah data)
    public function insert($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        $columns = '';
        $vals = '';

        foreach ($arr as $key => $value) {
            $columns .= $key . ", ";
            $vals .= "'" . $value . "', ";
        }

        $this->query .= " (" . substr($columns, 0, -2) . ") VALUES (" . substr($vals, 0, -2) . ")";
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        if ($q->execute()) {
            return true;
        }
    }
}
