<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Komentar Anda</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #d3e6ff, #fde2ff);
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 520px;
            background: rgba(255, 255, 255, 0.75);
            padding: 30px;
            border-radius: 22px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.1);
            backdrop-filter: blur(12px);
            animation: fadeIn 0.6s ease;
        }

        h1 {
            text-align: center;
            color: #444;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 15px;
            overflow: hidden;
        }

        table td {
            padding: 14px;
            font-size: 15px;
            color: #444;
            border-bottom: 1px solid #e8e8e8;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table td:first-child {
            width: 30%;
            font-weight: 600;
            color: #6a4c93;
        }

        a {
            display: block;
            margin-top: 25px;
            padding: 12px;
            background: #8E7AB5;
            text-align: center;
            border-radius: 12px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        a:hover {
            background: #6e5aa1;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container">
    <?php
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $komentar = $_POST['komentar'];
    ?>

    <h1>🌟 Data Komentar Anda 🌟</h1>

    <table>
        <tr>
            <td>Nama</td>
            <td><?php echo $nama; ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?php echo $email; ?></td>
        </tr>
        <tr>
            <td>Komentar</td>
            <td><?php echo $komentar; ?></td>
        </tr>
    </table>

    <a href="inputdata.php">Kembali Input Lagi</a>
</div>

</body>
</html>
