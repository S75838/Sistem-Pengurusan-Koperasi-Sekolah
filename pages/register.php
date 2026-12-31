
<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: ../index.php");
    exit();
}

require_once "../config/database.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $phone = trim($_POST["phone_number"] ?? "");
    $role = $_POST["role"] ?? "";
    $email = trim($_POST["email"] ?? "");

    if (
        $username === "" ||
        $password === "" ||
        $confirm_password === "" ||
        $phone === "" ||
        $role === ""
    ) {

        $error = "Sila lengkapkan semua maklumat yang diperlukan.";

    } elseif (!in_array($role, ["teacher", "parent"], true)) {

        $error = "Jenis pengguna tidak sah.";

    } elseif ($password !== $confirm_password) {

        $error = "Pengesahan kata laluan tidak sepadan.";

    } elseif (strlen($password) < 8) {

        $error = "Kata laluan mestilah sekurang-kurangnya 8 aksara.";

    } elseif (!preg_match('/^[0-9+\-\s]{9,20}$/', $phone)) {

        $error = "Format nombor telefon tidak sah.";

    } elseif ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Sila masukkan email yang sah.";

    } else {

        // Semak username dan email telah digunakan atau belum
        $check = $conn->prepare(
            "SELECT user_id
             FROM users
             WHERE username = ? OR email = ?
             LIMIT 1"
        );

        $check->bind_param("ss", $username, $email);
        $check->execute();

        $existing = $check->get_result();

        if ($existing->num_rows > 0) {

            $error = "Username atau email telah digunakan.";

        } else {

            // Hash password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Daftar akaun pengguna
            $stmt = $conn->prepare(
                "INSERT INTO users
                (username, password, email, phone_number, role)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $username,
                $hashedPassword,
                $email,
                $phone,
                $role
            );

            if ($stmt->execute()) {

                $success = "Pendaftaran berjaya! Sila log masuk.";

            } else {

                $error = "Pendaftaran gagal. Sila cuba lagi.";

            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akaun | Koperasi SMKTM2</title>

    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/login.css">
    <link rel="stylesheet" href="../assets/css/register.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="login-page">

    <section class="login-brand">

        <div class="brand-content">

            <div class="brand-logo">
                <img src="../assets/images/logo-koperasi.png"
                     alt="Logo Koperasi">
            </div>

            <h1>Sistem Pengurusan Koperasi Sekolah</h1>

            <div class="brand-line"></div>

            <p>Koperasi SMKTM2 Besut Berhad</p>

            <div class="brand-features">

                <div class="feature-item">
                    <i class="fa-solid fa-users"></i>
                    <span>Keahlian</span>
                </div>

                <div class="feature-item">
                    <i class="fa-solid fa-coins"></i>
                    <span>Yuran & Kewangan</span>
                </div>

                <div class="feature-item">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Dividen</span>
                </div>

            </div>

        </div>

    </section>

    <section class="login-form-section">

        <div class="login-card register-card">

            <h2 class="login-title">Daftar Akaun</h2>

            <p class="login-description">
                Sila lengkapkan maklumat untuk mendaftar akaun.
            </p>

            <?php if ($error !== ""): ?>

                <div class="login-message error">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>

            <?php if ($success !== ""): ?>

                <div style="
                    background: #DCFCE7;
                    color: #166534;
                    border: 1px solid #86EFAC;
                    padding: 14px;
                    border-radius: 8px;
                    margin-bottom: 18px;
                    font-size: 14px;
                ">

                    <i class="fa-solid fa-circle-check"></i>

                    <?php echo htmlspecialchars($success); ?>

                    <br><br>

                    <a href="login.php"
                       style="font-weight: 600; color: #166534;">
                        Log Masuk Sekarang
                    </a>

                </div>

            <?php endif; ?>

            <form method="POST" action="register.php">

                <div class="form-group">

                    <label for="role">Jenis Pengguna</label>

                    <select name="role" id="role" required>

                        <option value="">Pilih jenis pengguna</option>

                        <option value="teacher"
                            <?php echo (($_POST["role"] ?? "") === "teacher") ? "selected" : ""; ?>>
                            Guru
                        </option>

                        <option value="parent"
                            <?php echo (($_POST["role"] ?? "") === "parent") ? "selected" : ""; ?>>
                            Ibu Bapa
                        </option>

                    </select>

                </div>

                <div class="form-group" id="emailGroup">

                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="username">Nama Pengguna</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan nama pengguna"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($_POST["username"] ?? ""); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="phone_number">Nombor Telefon</label>

                    <input
                        type="tel"
                        id="phone_number"
                        name="phone_number"
                        placeholder="Contoh: 0123456789"
                        maxlength="20"
                        value="<?php echo htmlspecialchars($_POST["phone_number"] ?? ""); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Kata Laluan</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimum 8 aksara"
                        minlength="8"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="confirm_password">
                        Pengesahan Kata Laluan
                    </label>

                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        placeholder="Masukkan semula kata laluan"
                        required
                    >

                </div>

                <button type="submit" class="login-button">
                    Daftar Akaun
                </button>

            </form>

            <div class="login-divider">
                <span>atau</span>
            </div>

            <a href="login.php" class="register-button">
                Kembali ke Log Masuk
            </a>

        </div>

        <footer class="login-footer">

            &copy; <?php echo date("Y"); ?>
            Koperasi SMKTM2 Besut Berhad

        </footer>

    </section>

</div>

<script src="../assets/js/register.js"></script>

</body>
</html>
