<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kecamatan</title>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #ffe6f2;
            color: #4a4a4a;
            text-align: center;
            margin: 0;
            padding: 30px;
        }

        h1 {
            color: #d63384;
            margin-bottom: 20px;
        }

        a,
        button {
            display: inline-block;
            background-color: #ff80bf;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 3px 5px rgba(255, 128, 191, 0.3);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            margin: 10px;
        }

        a:hover,
        button:hover {
            background-color: #ff4da6;
            transform: translateY(-2px);
        }

        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 90%;
            max-width: 800px;
            background-color: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 12px rgba(214, 51, 132, 0.2);
        }

        th {
            background-color: #ff99cc;
            color: white;
            padding: 12px;
            font-size: 16px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ffe0ef;
            font-size: 15px;
        }

        tr:nth-child(even) {
            background-color: #fff0f6;
        }

        tr:hover {
            background-color: #ffe6f2;
        }

        footer {
            margin-top: 40px;
            font-size: 14px;
            color: #999;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        table,
        h1,
        a {
            animation: fadeIn 0.6s ease-in-out;
        }
    </style>
</head>

<body>
    <h1>🌷 Data Kecamatan 🌷</h1>

    <?php
    // Koneksi ke database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "latihan_8a";

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Tombol navigasi
    echo "<a href='input/index.html'>+ Tambah Data</a>";
    echo "<a href='peta.php'>🌸 Tampilkan Peta</a>";

    // Ambil data dari database
    $sql = "SELECT * FROM data_kecamatan";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1px'><tr>
        <th>Id</th>
        <th>Kecamatan</th>
        <th>Longitude</th>
        <th>Latitude</th> 
        <th>Luas (km²)</th> 
        <th>Jumlah Penduduk</th>
        <th colspan='2'>Aksi</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td align='center'>" . $row["id"] . "</td>
                <td align='center'>" . $row["kecamatan"] . "</td>
                <td align='center'>" . $row["longitude"] . "</td>
                <td align='center'>" . $row["latitude"] . "</td>
                <td align='center'>" . $row["luas"] . "</td>
                <td align='center'>" . $row["jumlah_penduduk"] . "</td>
                <td><a href='delete.php?id=" . $row["id"] . "'>Hapus</a></td>
                <td><a href='edit/index.php?id=" . $row["id"] . "'>Edit</a></td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Belum ada data yang tersimpan 🌸</p>";
    }

    $conn->close();
    ?>

    <footer>
        &copy; 2025 Praktikum PHP – by Zhafira 💕
    </footer>
</body>

</html>