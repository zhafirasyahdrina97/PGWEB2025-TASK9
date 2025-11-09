<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Form Edit</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background-color: #ffe6f2;
        color: #4a4a4a;
        text-align: center;
        margin: 0;
        padding: 30px;
    }
    h2 { color: #d63384; }
    form {
        display: inline-block;
        background-color: #fff;
        padding: 25px 40px;
        border-radius: 20px;
        box-shadow: 0 6px 12px rgba(214, 51, 132, 0.2);
        text-align: left;
    }
    label { color: #d14991; font-weight: 600; }
    input[type=text] {
        width: 100%;
        padding: 8px 10px;
        margin-bottom: 10px;
        border: 1px solid #ffb3d9;
        border-radius: 10px;
    }
    input[type=submit] {
        background-color: #ff80bf;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 12px;
        font-weight: bold;
        cursor: pointer;
    }
    input[type=submit]:hover { background-color: #ff4da6; }
</style>
</head>

<body>
<h2>🌷 Form Edit 🌷</h2>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan_8a";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM data_kecamatan WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<form action='edit.php' method='post'>";
        echo "<input type='hidden' name='id' value='" . $row['id'] . "'>";
        echo "<label>Kecamatan:</label><br>";
        echo "<input type='text' name='kecamatan' value='" . $row['kecamatan'] . "'><br>";
        echo "<label>Longitude:</label><br>";
        echo "<input type='text' name='longitude' value='" . $row['longitude'] . "'><br>";
        echo "<label>Latitude:</label><br>";
        echo "<input type='text' name='latitude' value='" . $row['latitude'] . "'><br>";
        echo "<label>Luas:</label><br>";
        echo "<input type='text' name='luas' value='" . $row['luas'] . "'><br>";
        echo "<label>Jumlah Penduduk:</label><br>";
        echo "<input type='text' name='jumlah_penduduk' value='" . $row['jumlah_penduduk'] . "'><br><br>";
        echo "<center><input type='submit' value='Submit'></center>";
        echo "</form>";
    } else {
        echo "<p>Data tidak ditemukan.</p>";
    }
} else {
    echo "<p>Parameter ID tidak ditemukan di URL.</p>";
}

$conn->close();
?>
</body>
</html>
