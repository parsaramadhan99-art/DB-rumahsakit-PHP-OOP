<?php
// 1. Menyertakan file database.php agar bisa menggunakan class Database
require_once 'database.php';

// 2. Menerapkan Inheritance (Pewarisan) menggunakan kata kunci 'extends'
class Pasien extends Database {
    
    // Method untuk mengambil semua data dari tabel pasien
    public function tampilkanSemua() {
        $query = "SELECT * FROM pasien";
        $result = $this->conn->query($query);
        
        return $result;
    }
}

// 3. Membuat objek dari class Pasien
// Saat objek ini dibuat, constructor milik class Database akan otomatis berjalan
echo "<br>"; // Memberi jarak dari pesan sukses koneksi
$pasienObj = new Pasien();
$dataPasien = $pasienObj->tampilkanSemua();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pasien</title>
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
            background-color: #2c3e50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>

    <h2>Daftar Pasien - Rumah Sakit</h2>

    <?php if ($dataPasien && $dataPasien->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Jenis Kelamin</th>
                    <th>Jenis Layanan</th>
                    <th>Tanggal Lahir</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $dataPasien->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['no_rm']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['alamat']); ?></td>
                        <td><?= htmlspecialchars($row['nohp']); ?></td>
                        <td><?= $row['jeniskel'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                        <td><?= htmlspecialchars($row['jenis_layanan']); ?></td>
                        <td><?= htmlspecialchars($row['tgl_lahir']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Belum ada data pasien di database.</p>
    <?php endif; ?>

</body>
</html>