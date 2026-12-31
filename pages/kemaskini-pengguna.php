
<?php
session_start();

require_once "../config/database.php";

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "president"
) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: senarai-pengguna.php");
    exit();
}

// Dapatkan maklumat pengguna
$sql = "SELECT user_id, username, email, phone_number, role
        FROM users
        WHERE user_id = ?
        AND role IN ('secretary', 'treasurer', 'committee', 'staff')
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: senarai-pengguna.php");
    exit();
}

// Proses kemas kini
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone_number"] ?? "");
    $role = $_POST["role"] ?? "";

    if ($username === "" || $email === "" || $role === "") {

        $error = "Sila lengkapkan semua maklumat wajib.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak sah.";

    } elseif (!in_array($role, [
        "secretary",
        "treasurer",
        "committee",
        "staff"
    ], true)) {

        $error = "Peranan pengguna tidak sah.";

    } else {

        // Semak username dan email milik pengguna lain
        $check = $conn->prepare(
            "SELECT user_id FROM users
             WHERE (username = ? OR email = ?)
             AND user_id != ?
             LIMIT 1"
        );

        $check->bind_param("ssi", $username, $email, $id);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $error = "Username atau email telah digunakan.";

        } else {

            $update = $conn->prepare(
                "UPDATE users
                 SET username = ?,
                     email = ?,
                     phone_number = ?,
                     role = ?
                 WHERE user_id = ?
                 AND role IN ('secretary', 'treasurer', 'committee', 'staff')"
            );

            $update->bind_param(
                "ssssi",
                $username,
                $email,
                $phone,
                $role,
                $id
            );

            if ($update->execute()) {

                $success = "Maklumat pengguna berjaya dikemas kini.";

                $user["username"] = $username;
                $user["email"] = $email;
                $user["phone_number"] = $phone;
                $user["role"] = $role;

            } else {

                $error = "Kemas kini gagal. Sila cuba lagi.";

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

    <title>Kemaskini Pengguna | Koperasi SMKTM2</title>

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
            font-weight: 600;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563a6;
            text-decoration: none;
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
                <h1>Kemaskini Pengguna</h1>
                <p>Kemas kini maklumat akaun kakitangan koperasi.</p>
            </div>
        </header>

        <a href="senarai-pengguna.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Senarai Pengguna
        </a>

        <div class="form-container">

            <h2>Maklumat Pengguna</h2>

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
                    <input type="text"
                           name="username"
                           maxlength="100"
                           value="<?php echo htmlspecialchars($user["username"]); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input type="email"
                           name="email"
                           maxlength="150"
                           value="<?php echo htmlspecialchars($user["email"]); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Nombor Telefon</label>
                    <input type="tel"
                           name="phone_number"
                           maxlength="20"
                           value="<?php echo htmlspecialchars($user["phone_number"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Peranan Pengguna *</label>

                    <select name="role" required>
                        <option value="secretary"
                            <?php echo $user["role"] === "secretary" ? "selected" : ""; ?>>
                            Setiausaha
                        </option>

                        <option value="treasurer"
                            <?php echo $user["role"] === "treasurer" ? "selected" : ""; ?>>
                            Bendahari
                        </option>

                        <option value="committee"
                            <?php echo $user["role"] === "committee" ? "selected" : ""; ?>>
                            AJK
                        </option>

                        <option value="staff"
                            <?php echo $user["role"] === "staff" ? "selected" : ""; ?>>
                            Staf
                        </option>
                    </select>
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
