<?php
// Subtugas 2 - Mitigasi Alternatif: Least-Privilege DB Account
// Koneksi pakai user terbatas (cuma boleh SELECT first_name, last_name)
$conn = new mysqli('127.0.0.1', 'dvwa_lowpriv', 'lowpriv123', 'dvwa', 3307);
if ($conn->connect_error) { die('Koneksi gagal: ' . $conn->connect_error); }

$id = isset($_GET['id']) ? $_GET['id'] : '';

$query = "SELECT first_name, last_name FROM users WHERE user_id = '$id';";
echo "<b>Query dijalankan:</b><pre>$query</pre><hr>";

$result = $conn->query($query);
if (!$result) {
    echo "<b style='color:red'>SERANGAN DITAHAN &rarr; </b>" . $conn->error;
} else {
    while ($row = $result->fetch_assoc()) {
        echo "First name: {$row['first_name']}<br>Surname: {$row['last_name']}<br><br>";
    }
}
$conn->close();
?>