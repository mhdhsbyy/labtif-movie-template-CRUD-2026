<?php

require_once __DIR__ . "/../model/database.php";

class Movie
{
    protected $db; // attribute untuk menyimpan objek dari class database untuk berinteraksi dengan database

    // constructor dijalankan otomatis ketika objek movie dibuat
    function __construct()
    {
        $this->db = new Database();
    }

    // method untuk mengambil seluruh data film dari database
    function getAllMovies()
    {
        return $this->db->table('movies')->get();
    }

    // method untuk mengambil data film berdasarkan ID
    function getMovieById($id)
    {
        return $this->db->table('movies')->where(['id' => $id])->get();
    }

    // method untuk menambahkan data film baru ke database
    function addMovie($data)
    {
        return $this->db->table('movies')->insert($data);
    }
}
