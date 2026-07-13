<?php
include 'koneksi.php';

// Cek apakah id dikirim lewat URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID tidak ditemukan!");
}

$id = (int) $_GET['id'];

// Query data
$sql = "SELECT * FROM karyawan WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Cek data ditemukan
if ($result->num_rows < 1) {
    die("Data karyawan tidak ditemukan!");
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Karyawan</title>
</head>
<body>
    <h2>Form Edit Data Karyawan</h2>

    <form action="proses_edit.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">

        <label>Nama:</label>
        <input type="text" name="nama"
               value="<?= htmlspecialchars($row['nama']); ?>" required>
        <br><br>

        <label>Jabatan:</label>
        <input type="text" name="jabatan"
               value="<?= htmlspecialchars($row['jabatan']); ?>" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($row['email']); ?>" required>
        <br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>