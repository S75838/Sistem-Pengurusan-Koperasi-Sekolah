
<?php
$type = $_GET['type'] ?? '';

$allowedTypes = ['staff', 'guru', 'ibu_bapa'];

if (!in_array($type, $allowedTypes, true)) {
    header("Location: index.php");
    exit;
}

$userTypes = [
    'staff' => 'Staff Koperasi',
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
    <title>Log Masuk - <?php echo htmlspecialchars($title); ?></title>
</head>
<body>

    <h1>Log Masuk</h1>
    <h2><?php echo htmlspecialchars($title); ?></h2>

    <form action="" method="POST">

        <?php if ($type === 'staff'): ?>

            <label for="position">Jawatan:</label>
            <br>

            <select id="position" name="position" required>
                <option value="">-- Pilih Jawatan --</option>
                <option value="Presiden">Presiden</option>
                <option value="Setiausaha">Setiausaha</option>
                <option value="Bendahari">Bendahari</option>
                <option value="AJK">AJK</option>
                <option value="Staff">Staff</option>
            </select>

            <br><br>

        <?php endif; ?>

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

        <button type="submit">Log Masuk</button>

    </form>

    <?php if ($type !== 'staff'): ?>

        <p>Belum mempunyai akaun?
            <a href="register.php?type=<?php echo urlencode($type); ?>">
                Daftar di sini
            </a>
        </p>

    <?php endif; ?>

    <br>
    <a href="index.php">Kembali ke Halaman Utama</a>

</body>
</html>
