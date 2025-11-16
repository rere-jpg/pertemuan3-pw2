<?php
require_once 'app/models/Mahasiswa.php';
require_once 'app/models/Jurusan.php';

$mahasiswaModel = new Mahasiswa();
$jurusanModel = new Jurusan();

$filter = $_GET['jurusan'] ?? null;
$sort = $_GET['sort'] ?? null;

$dataMahasiswa = $mahasiswaModel->getAllJoin($filter, $sort);
$dataJurusan = $jurusanModel->getAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Mahasiswa</title>
</head>

<body>
    <h1>Daftar Mahasiswa</h1>

    <form method="GET">
        <select name="jurusan">
            <option value="">-- Semua Jurusan --</option>
            <?php foreach ($dataJurusan as $j): ?>
                <option value="<?= $j['id'] ?>" <?= ($filter == $j['id']) ? 'selected' : '' ?>>
                    <?= $j['nama_jurusan'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="sort">
            <option value="">-- Urutkan --</option>
            <option value="m.nama ASC">Nama A-Z</option>
            <option value="m.nama DESC">Nama Z-A</option>
            <option value="m.nim ASC">NIM Asc</option>
            <option value="m.nim DESC">NIM Desc</option>
        </select>

        <button type="submit">Filter</button>
    </form>

    <?php if (empty($dataMahasiswa)): ?>
        <p>Tidak ada data mahasiswa yang ditemukan.</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
            </tr>
            <?php foreach ($dataMahasiswa as $m): ?>
                <tr>
                    <td><?= $m['nim'] ?></td>
                    <td><?= $m['nama'] ?></td>
                    <td><?= $m['nama_jurusan'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>

</html>