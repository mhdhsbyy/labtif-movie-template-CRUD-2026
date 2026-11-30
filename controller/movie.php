<?php
require_once __DIR__ . "/../model/database.php";
class Movie
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    // method untuk mengambil seluruh data movie dalam table movies
    function getAllMovies()
    {
        return $this->db->table('movies')->get();
    }

    // method untuk mengambil data movie berdasarkan id dalam table movies
    function getMovieById($id)
    {
        return $this->db->table('movies')->where(['id' => $id])->get();
    }

    // method untuk menambah data pada table movies
    function addMovie($data)
    {
        return $this->db->table('movies')->insert($data);
    }

    // method untuk mengupdate data pada table movies berdasarkan id

    // method untuk menghapus data pada table movies berdasarkan id
    
}
?>
