
<?php
session_start();

require_once "../config/database.php";

// Pastikan hanya Guru dan Ibu Bapa boleh akses
if (
    !isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["role"], ["teacher", "parent"], true)
) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];

$userType = ($role === "teacher") ? "Guru" : "Ibu Bapa";

$error = "";
$success = "";

// Dapatkan maklumat akaun
$sql = "
    SELECT username, email, phone_number
    FROM users
    WHERE user_id = ?
    AND role = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $role);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Proses kemas kini profil
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone_number"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($username === "" || $email === "") {

        $error = "Sila lengkapkan username dan email.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak sah.";

    } elseif (
        $password !== "" &&
        strlen($password) < 8
    ) {

        $error = "Password mestilah sekurang-kurangnya 8 aksara.";

    } elseif ($password !== $confirm_password) {

        $error = "Password dan pengesahan password tidak sama.";

    } else {

        // Semak username dan email pengguna lain
        $check = $conn->prepare("
            SELECT user_id
            FROM users
            WHERE (username = ? OR email = ?)
            AND user_id != ?
            LIMIT 1
        ");

        $check->bind_param("ssi", $username, $email, $user_id);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $error = "Username atau email telah digunakan.";

        } else {

            if ($password !== "") {

                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $update = $conn->prepare("
                    UPDATE users
                    SET username = ?,
                        email = ?,
                        phone_number = ?,
                        password = ?
                    WHERE user_id = ?
                    AND role = ?
                ");

                $update->bind_param(
                    "ssss is",
                    $username,
                    $email,
                    $phone,
                    $hashed_password,
                    $user_id,
                    $role
                );

            } else {

                $update = $conn->prepare("
                    UPDATE users
                    SET username = ?,
                        email = ?,
                        phone_number = ?
                    WHERE user_id = ?
                    AND role = ?
                ");

                $update->bind_param(
                    "sssis",
                    $username,
                    $email,
                    $phone,
                    $user_id,
                    $role
                );
            }

            if ($update->execute()) {

                $success = "Maklumat profil berjaya dikemas kini!";

                $_SESSION["username"] = $username;

                $user["username"] = $username;
                $user["email"] = $email;
                $user["phone_number"] = $phone;

            } else {

                $error = "Kemas kini profil gagal.";

            }

            $update->close();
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

    <title>Profil Saya | Koperasi SMKTM2</title>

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

        .form-group input {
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
            font-weight: 600;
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
    </style>

</head>

<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <header class="dashboard-header">

            <div>
                <h1>Profil Saya</h1>
                <p>Kemas kini maklumat akaun <?php echo $userType; ?>.</p>
            </div>

        </header>

        <div class="form-container">

            <h2>Maklumat Profil</h2>

            <p>Kemaskini maklumat peribadi akaun anda.</p>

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

            <form method="POST">

                <div class="form-group">
                    <label>Nama Pengguna *</label>
                    <input
                        type="text"
                        name="username"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($user["username"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input
                        type="email"
                        name="email"
                        maxlength="150"
                        value="<?php echo htmlspecialchars($user["email"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Nombor Telefon</label>
                    <input
                        type="tel"
                        name="phone_number"
                        maxlength="20"
                        value="<?php echo htmlspecialchars($user["phone_number"] ?? ""); ?>"
                    >
                </div>

                <hr>

                <h3>Tukar Password</h3>

                <p>Kosongkan jika tidak mahu menukar password.</p>

                <div class="form-group">
                    <label>Password Baharu</label>
                    <input
                        type="password"
                        name="password"
                        minlength="8"
                        placeholder="Masukkan password baharu"
                    >
                </div>

                <div class="form-group">
                    <label>Sahkan Password Baharu</label>
                    <input
                        type="password"
                        name="confirm_password"
                        minlength="8"
                        placeholder="Masukkan semula password baharu"
                    >
                </div>

                <button type="submit" class="submit-button">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </main>

</div>

</body>
</html>
