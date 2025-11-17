<!DOCTYPE html>
<html>
<head>
    <title>Data Diri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffe6f2; /* pink muda */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background: #ffffff;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.3); 
            border: 2px solid #ffb6d9;
        }
        h2 {
            color: #ff4da6;
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px 8px;
            border: 1px solid #ffb6d9;
        }
        th {
            background-color: #ffb6d9;
            color: white;
        }
        td {
            background-color: #ffe6f2;
            color: #444;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🌸 Data Diri 🌸</h2>

    <table>
        <tr>
            <th>Keterangan</th>
            <th>Isi</th>
        </tr>

        <?php 
        $nama   = "Latifah";
        $alamat = "KP. Pasir Guling";
        $ttl    = "Garut, 31 Januari 2008";
        $notelp = "083123545";

        echo "
            <tr>
                <td>Nama</td>
                <td>$nama</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>$alamat</td>
            </tr>
            <tr>
                <td>TTL</td>
                <td>$ttl</td>
            </tr>
            <tr>
                <td>No. Telpon</td>
                <td>$notelp</td>
            </tr>
        ";
        ?>
    </table>
</div>

</body>
</html>
