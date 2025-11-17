<?php 
$nis = "00832008";
$nama = "Latifah";
$kelas = "XII";
$jurusan = "Rekayasa Perangkat Lunak";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <style>
        body {
            background-color: #ffe6f0; /* pink lembut */
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 80px;
            color: #333;
        }
        table {
            margin: auto;
            border-collapse: collapse;
            width: 50%;
            background-color: #fff;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        th {
            background-color: #ffb6c1;
            color: white;
            padding: 12px;
            font-size: 18px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #f2a6b3;
            text-align: left;
        }
        tr:last-child td {
            border-bottom: none;
        }
        h2 {
            color: #d63384;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<h2>🌷 Data Siswa 🌷</h2>

<table>
    <tr>
        <th>Data</th>
        <th>Keterangan</th>
    </tr>
    <tr>
        <td>Nomor Induk</td>
        <td><?= $nis; ?></td>
    </tr>
    <tr>
        <td>Nama</td>
        <td><?= $nama; ?></td>
    </tr>
    <tr>
        <td>Kelas</td>
        <td><?= $kelas; ?></td>
    </tr>
    <tr>
        <td>Jurusan</td>
        <td><?= $jurusan; ?></td>
    </tr>
</table>

</body>
</html>
