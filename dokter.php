<?php
// 1. Menyertakan file database.php untuk menggunakan class Database
require_once 'database.php';

// 2. Menerapkan Inheritance (Pewarisan) dengan kata kunci 'extends'
class Dokter extends Database {
    
    // Method untuk mengambil semua data dari tabel dokter
    public function tampilkanSemua() {
        $query = "SELECT * FROM dokter";
        $result = $this->conn->query($query);
        
        return $result;
    }
}

// 3. Membuat objek dari class Dokter
echo "<br>"; // Memberi jarak dari pesan sukses koneksi database.php
$dokterObj = new Dokter();
$dataDokter = $dokterObj->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dokter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f7f6;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #34495e;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>

    <h2>Daftar Dokter - Rumah Sakit</h2>

    <?php if ($dataDokter && $dataDokter->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID Dokter</th>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $dataDokter->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id_dokter']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['spesialisasi']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Belum ada data dokter di database.</p>
    <?php endif; ?>

</body>
</html>