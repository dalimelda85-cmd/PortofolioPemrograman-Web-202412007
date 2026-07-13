<?php
include 'koneksi.php';

$sql = "SELECT * FROM karyawan";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>
</head>
<body>

<h2>Data Karyawan</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Jabatan</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['jabatan']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td>
            <a href="from_edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>