
<?php
$type = $_GET['type'] ?? '';

$allowedTypes = ['guru', 'ibu_bapa'];

if (!in_array($type, $allowedTypes, true)) {
    header("Location: index.php");
    exit;
}

$userTypes = [
    'guru' => 'Guru',
    'ibu_bapa' => 'Ibu Bapa'
];

$title = $userTypes[$type];
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran - <?php echo htmlspecialchars($title); ?></title>
</head>
<body>

    <h1>Pendaftaran Akaun</h1>
    <h2><?php echo htmlspecialchars($title); ?></h2>

    <form action="" method="POST">

        <label for="fullname">Nama Penuh:</label>
        <br>
        <input type="text" id="fullname" name="fullname"
               placeholder="Masukkan nama penuh" required>

        <br><br>

        <label for="email">Alamat E-mel:</label>
        <br>
        <input type="email" id="email" name="email"
               placeholder="Masukkan alamat e-mel" required>

        <br><br>

        <label for="username">Nama Pengguna:</label>
        <br>
        <input type="text" id="username" name="username"
               placeholder="Masukkan nama pengguna" required>

        <br><br>

        <label for="password">Kata Laluan:</label>
        <br>
        <input type="password" id="password" name="password"
               placeholder="Masukkan kata laluan" required>

        <br><br>

        <label for="confirm_password">Sahkan Kata Laluan:</label>
        <br>
        <input type="password" id="confirm_password"
               name="confirm_password"
               placeholder="Masukkan semula kata laluan" required>

        <br><br>

        <button type="submit">Daftar Akaun</button>

    </form>

    <p>Sudah mempunyai akaun?
        <a href="login.php?type=<?php echo urlencode($type); ?>">
            Log masuk di sini
        </a>
    </p>

    <br>
    <a href="index.php">Kembali ke Halaman Utama</a>

</body>
</html>
