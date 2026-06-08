<?php

class Database {
    // Properti untuk konfigurasi database
    private $host     = "localhost";
    private $username = "root";
    private $password = ""; // Kosongkan jika menggunakan XAMPP default
    private $database = "db_rumahsakit";
    public $conn;

    // Constructor otomatis berjalan saat objek dibuat
    public function __construct() {
        // Membuat koneksi dengan MySQLi secara OOP
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Memeriksa apakah koneksi mengalami error
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }

        // Pesan sukses jika berhasil terhubung
        echo "Koneksi ke database 'db_rumahsakit' berhasil terhubung!";
    }
}

// Menginstansiasi class Database untuk menguji koneksi
$db = new Database();

?>