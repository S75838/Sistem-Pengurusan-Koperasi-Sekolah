
<?php
session_start();

require_once "../config/database.php";

// Pastikan hanya Presiden boleh akses
if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "president"
) {
    header("Location: login.php");
    exit();
}

$success = "";
$error = "";

// Proses pendaftaran pengguna
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $phone_number = trim($_POST["phone_number"] ?? "");
    $role = $_POST["role"] ?? "";

    // Semak input wajib
    if (
        $username === "" ||
        $password === "" ||
        $confirm_password === "" ||
        $email === "" ||
        $role === ""
    ) {

        $error = "Sila lengkapkan semua maklumat wajib.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak sah.";

    } elseif ($password !== $confirm_password) {

        $error = "Password dan pengesahan password tidak sama.";

    } elseif (strlen($password) < 8) {

        $error = "Password mestilah sekurang-kurangnya 8 aksara.";

    } elseif (
        !in_array($role, [
            "secretary",
            "treasurer",
            "committee",
            "staff"
        ], true)
    ) {

        $error = "Role yang dipilih tidak sah.";

    } else {

        // Semak username dan email duplicate
        $check_sql = "SELECT user_id
                      FROM users
                      WHERE username = ? OR email = ?
                      LIMIT 1";

        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();

        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {

            $error = "Username atau email telah digunakan.";

        } else {

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Masukkan pengguna ke database
            $sql = "INSERT INTO users
                    (username, password, email, phone_number, role)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "sssss",
                $username,
                $hashed_password,
                $email,
                $phone_number,
                $role
            );

            if ($stmt->execute()) {

                $success = "Akaun pengguna berjaya didaftarkan!";

                // Kosongkan input selepas berjaya
                $_POST = [];

            } else {

                $error = "Pendaftaran gagal. Sila cuba lagi.";

            }

            $stmt->close();
        }

        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna | Sistem Pengurusan Koperasi</title>

    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .form-container {
            max-width: 750px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8dee8;
            border-radius: 7px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .submit-button {
            background: #2563a6;
            color: white;
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .submit-button:hover {
            background: #172b4d;
        }

        .message {
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .success {
            background: #dff5e5;
            color: #176b35;
        }

        .error {
            background: #fde5e5;
            color: #a12626;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563a6;
            text-decoration: none;
        }
    </style>

</head>

<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <header class="dashboard-header">

            <div>
                <h1>Tambah Pengguna</h1>
                <p>Daftarkan akaun baharu untuk kakitangan koperasi.</p>
            </div>

        </header>

        <a href="../dashboards/presiden.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Dashboard
        </a>

        <div class="form-container">

            <h2>Maklumat Pengguna</h2>

            <p>Isi maklumat akaun pengguna baharu.</p>

            <?php if ($success !== ""): ?>

                <div class="message success">
                    <?php echo htmlspecialchars($success); ?>
                </div>

            <?php endif; ?>

            <?php if ($error !== ""): ?>

                <div class="message error">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="tambah-pengguna.php">

                <div class="form-group">

                    <label>Nama Pengguna *</label>

                    <input
                        type="text"
                        name="username"
                        value="<?php echo htmlspecialchars($_POST["username"] ?? ""); ?>"
                        placeholder="Masukkan username"
                        maxlength="100"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Email *</label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
                        placeholder="Masukkan email"
                        maxlength="150"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Nombor Telefon</label>

                    <input
                        type="tel"
                        name="phone_number"
                        value="<?php echo htmlspecialchars($_POST["phone_number"] ?? ""); ?>"
                        placeholder="Contoh: 0123456789"
                        maxlength="20"
                    >

                </div>

                <div class="form-group">

                    <label>Peranan Pengguna *</label>

                    <select name="role" required>

                        <option value="">-- Pilih Peranan --</option>

                        <option value="secretary">Setiausaha</option>
                        <option value="treasurer">Bendahari</option>
                        <option value="committee">AJK</option>
                        <option value="staff">Staf</option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Password *</label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        minlength="8"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Sahkan Password *</label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Masukkan semula password"
                        minlength="8"
                        required
                    >

                </div>

                <button type="submit" class="submit-button">

                    <i class="fa-solid fa-user-plus"></i>
                    Daftar Pengguna

                </button>

            </form>

        </div>

    </main>

</div>

</body>
</html>
