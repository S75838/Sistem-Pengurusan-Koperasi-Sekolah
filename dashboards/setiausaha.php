
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "secretary"
) {
    header("Location: ../pages/login.php");
    exit();
}

$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Setiausaha | Koperasi SMKTM2</title>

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
                <h1>Dashboard Setiausaha</h1>
                <p>Selamat datang ke Sistem Pengurusan Koperasi Sekolah.</p>
            </div>

            <div class="header-user">

                <div>
                    <strong><?php echo htmlspecialchars($username); ?></strong>
                    <p>Setiausaha</p>
                </div>

                <div class="user-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

            </div>

        </header>

        <section class="summary-grid">

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

                <h3>Jumlah Aktiviti Tahunan</h3>
                <h2>0</h2>

            </div>

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-file-lines"></i>
                </div>

                <h3>Jumlah Rekod Aktiviti</h3>
                <h2>0</h2>

            </div>

        </section>

        <section class="content-panel">

            <h2>Selamat Datang, Setiausaha!</h2>

            <p>
                Gunakan menu di sebelah kiri untuk menguruskan
                aktiviti tahunan dan melihat rekod aktiviti
                serta transaksi kewangan koperasi.
            </p>

        </section>

    </main>

</div>

</body>
</html>
