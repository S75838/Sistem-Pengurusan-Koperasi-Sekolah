
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "IBU_BAPA"
) {
    header("Location: ../pages/login.php");
    exit();
}

require_once "../config/database.php";

$username = $_SESSION["username"];
$parentId = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total_children
    FROM parent_children
    WHERE parent_id = ?
");

$stmt->bind_param("i", $parentId);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

$totalChildren = $data["total_children"];

$stmt->close();
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Ibu Bapa | Koperasi SMKTM2</title>

    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <header class="dashboard-header">

            <div>
                <h1>Dashboard Ibu Bapa</h1>
                <p>Selamat datang ke Sistem Pengurusan Koperasi Sekolah.</p>
            </div>

            <div class="header-user">

                <div>
                    <strong>
                        <?php echo htmlspecialchars($username); ?>
                    </strong>
                    <p>Ibu Bapa</p>
                </div>

                <div class="user-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

            </div>

        </header>

        <section class="summary-grid">

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-child"></i>
                </div>

                <h3>Jumlah Anak Disahkan</h3>

                <h2><?php echo $totalChildren; ?></h2>

            </div>

        </section>

        <section class="content-panel">

            <h2>Selamat Datang!</h2>

            <p>
                Anda boleh menguruskan maklumat anak dan menyemak
                rekod keahlian koperasi melalui menu di sebelah kiri.
            </p>

        </section>

    </main>

</div>

</body>
</html>
