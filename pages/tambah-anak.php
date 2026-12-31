
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "parent"
) {
    header("Location: ../pages/login.php");
    exit();
}

require_once "../config/database.php";

$parentId = $_SESSION["user_id"];
$error = "";
$student = null;
$success = "";

// Cari murid menggunakan ID murid
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["search_student"])) {

    $studentCode = trim($_POST["student_code"] ?? "");

    if ($studentCode === "") {
        $error = "Sila masukkan ID murid.";
    } else {

        $stmt = $conn->prepare("
            SELECT student_id, student_code, student_name, class_name
            FROM students
            WHERE student_code = ?
            LIMIT 1
        ");

        $stmt->bind_param("s", $studentCode);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $student = $result->fetch_assoc();
        } else {
            $error = "ID murid tidak dijumpai. Sila semak semula ID tersebut.";
        }

        $stmt->close();
    }
}

// Sahkan dan tambah anak
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["confirm_student"])) {

    $studentId = (int)($_POST["student_id"] ?? 0);

    // Pastikan murid benar-benar wujud
    $check = $conn->prepare("
        SELECT student_id
        FROM students
        WHERE student_id = ?
    ");

    $check->bind_param("i", $studentId);
    $check->execute();

    $studentResult = $check->get_result();

    if ($studentResult->num_rows !== 1) {
        $error = "Rekod murid tidak sah.";
    } else {

        // Semak hubungan sedia ada
        $duplicate = $conn->prepare("
            SELECT parent_child_id
            FROM parent_children
            WHERE parent_id = ? AND student_id = ?
        ");

        $duplicate->bind_param("ii", $parentId, $studentId);
        $duplicate->execute();

        if ($duplicate->get_result()->num_rows > 0) {
            $error = "Murid ini telah ditambah ke akaun anda.";
        } else {

            $insert = $conn->prepare("
                INSERT INTO parent_children (parent_id, student_id)
                VALUES (?, ?)
            ");

            $insert->bind_param("ii", $parentId, $studentId);

            if ($insert->execute()) {
                $success = "Maklumat anak berjaya ditambah!";
            } else {
                $error = "Tidak berjaya menambah maklumat anak.";
            }

            $insert->close();
        }

        $duplicate->close();
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Anak | Koperasi SMKTM2</title>

    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <link rel="stylesheet" href="../assets/css/register.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <header class="dashboard-header">

            <div>
                <h1>Tambah Anak</h1>
                <p>Masukkan ID murid untuk menghubungkan akaun dengan anak anda.</p>
            </div>

        </header>

        <section class="content-panel">

            <h2>Carian Maklumat Murid</h2>

            <p style="margin-bottom:20px;">
                Sila masukkan ID murid yang telah didaftarkan oleh pihak koperasi.
            </p>

            <?php if ($error !== ""): ?>
                <div class="login-message error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success !== ""): ?>
                <div class="login-message success">
                    <?php echo htmlspecialchars($success); ?>
                    <br><br>
                    <a href="tambah-anak.php">Tambah anak lain</a>
                </div>
            <?php endif; ?>

            <?php if ($success === ""): ?>

                <form method="POST">

                    <div class="form-group">
                        <label for="student_code">ID Murid</label>

                        <input
                            type="text"
                            id="student_code"
                            name="student_code"
                            placeholder="Contoh: 2026001"
                            required
                        >
                    </div>

                    <button type="submit"
                            name="search_student"
                            class="btn-primary">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cari Murid
                    </button>

                </form>

            <?php endif; ?>

            <?php if ($student !== null): ?>

                <div style="margin-top:30px;">

                    <h3>Maklumat Murid Ditemui</h3>

                    <div style="
                        background:#F5F7FA;
                        padding:20px;
                        border-radius:10px;
                        margin:15px 0;
                    ">

                        <p>
                            <strong>ID Murid:</strong>
                            <?php echo htmlspecialchars($student["student_code"]); ?>
                        </p>

                        <p>
                            <strong>Nama:</strong>
                            <?php echo htmlspecialchars($student["student_name"]); ?>
                        </p>

                        <p>
                            <strong>Kelas:</strong>
                            <?php echo htmlspecialchars($student["class_name"] ?? "-"); ?>
                        </p>

                    </div>

                    <p style="margin-bottom:15px;">
                        Adakah murid ini anak anda?
                    </p>

                    <form method="POST">

                        <input type="hidden"
                               name="student_id"
                               value="<?php echo (int)$student["student_id"]; ?>">

                        <button type="submit"
                                name="confirm_student"
                                class="btn-primary">
                            <i class="fa-solid fa-check"></i>
                            Ya, Ini Anak Saya
                        </button>

                    </form>

                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>
