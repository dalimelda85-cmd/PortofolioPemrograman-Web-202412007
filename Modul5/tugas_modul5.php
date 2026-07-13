<?php
$pesan_error = "";
$hasil = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars(trim($_POST["nama"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $pesan = htmlspecialchars(trim($_POST["pesan"]));

    if (empty($nama) || empty($email) || empty($pesan)) {
        $pesan_error = "Error: Semua kolom wajib diisi!";
    } else {
        $hasil = "
        <div class='hasil'>
            <h3>Pesan Berhasil Dikirim!</h3>
            <p><strong>Nama:</strong> $nama</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Pesan:</strong> $pesan</p>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu Digital</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .container {
            width: 500px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: blue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: darkblue;
        }

        .error {
            color: red;
            font-weight: bold;
        }

        .hasil {
            margin-top: 20px;
            padding: 15px;
            background: #e8f5e9;
            border-left: 5px solid green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Buku Tamu Digital STITEK Bontang</h1>

        <form method="post" action="">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama">

            <label>Alamat Email:</label>
            <input type="email" name="email">

            <label>Pesan / Komentar:</label>
            <textarea name="pesan" rows="5"></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>

        <?php
        if (!empty($pesan_error)) {
            echo "<p class='error'>$pesan_error</p>";
        }

        echo $hasil;
        ?>
    </div>
</body>
</html>