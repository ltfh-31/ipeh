<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perulangan PHP Aesthetic</title>
    <style>
        body {
            background-color: #ffe6f0; /* background pink lembut */
            font-family: Arial, sans-serif;
            color: #333;
            margin: 40px;
        }
        h3 {
            color: #d63384; /* pink tua */
        }
        hr {
            border: 0;
            height: 2px;
            background: #f5b6c4;
            margin-bottom: 15px;
        }
        .box {
            background: #fff;
            border-radius: 10px;
            padding: 20px 30px;
            margin: 25px auto;
            width: 60%;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        table {
            border-collapse: collapse;
            margin: 15px auto;
            width: 80%;
            background: #fffafc;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th {
            background-color: #ffb6c1;
            color: white;
            padding: 10px;
        }
        td {
            border: 1px solid #f5c6ec;
            padding: 8px;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #ffeaf5;
        }
    </style>
</head>
<body>

<!-- PERULANGAN FOR -->
<div class="box">
    <center><h3>PERULANGAN FOR PHP</h3></center>
    <hr>
    <?php 
    for ($i = 1; $i <= 10; $i++) {
        echo $i . "<br>";
    }
    ?>
</div>

<!-- PERULANGAN WHILE -->
<div class="box">
    <center><h3>PERULANGAN WHILE PHP</h3></center>
    <hr>
    <?php
    $i = 1;
    while ($i <= 15) {
        echo "Angka: $i <br>";
        $i++;
    }
    ?>
</div>

<!-- PERULANGAN DO WHILE -->
<div class="box">
    <center><h3>PERULANGAN DO WHILE PHP</h3></center>
    <hr>
    <?php
    $i = 1;
    do {
        echo "Nilai ke-$i <br>";
        $i++;
    } while ($i <= 5);
    ?>
</div>

<!-- PERULANGAN FOREACH -->
<div class="box">
    <center><h3>PERULANGAN FOREACH PHP</h3></center>
    <hr>
    <?php
    $namasiswa = ["Latifah", "Alea", "Reysa", "Ipeh"];
    ?>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
        </tr>
        <?php
        $no = 1;
        foreach ($namasiswa as $item) {
            echo "<tr>
                    <td>$no</td>
                    <td>$item</td>
                  </tr>";
            $no++;
        }
        ?>
    </table>
</div>

<!-- PERULANGAN NESTED LOOP -->
<div class="box">
    <center><h3>PERULANGAN NESTED LOOP PHP</h3></center>
    <hr>
    <?php
    for ($i = 1; $i <= 10; $i++) {
        for ($j = 1; $j <= $i; $j++) {
            echo "* ";
        }
        echo "<br>";
    }
    ?>
</div>

</body>
</html>
