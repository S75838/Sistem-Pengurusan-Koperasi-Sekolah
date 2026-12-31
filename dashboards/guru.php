
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "teacher"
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

    <title>Dashboard Guru | Koperasi SMKTM2</title>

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
                <h1>Dashboard Guru</h1>

                <p>
                    Selamat datang ke Sistem Pengurusan Koperasi Sekolah.
                </p>
            </div>

            <div class="header-user">

                <div>
                    <strong>
                        <?php echo htmlspecialchars($username); ?>
                    </strong>

                    <p>Guru</p>
                </div>

                <div class="user-avatar">
                    <i class="fa-solid fa-user"></i>
                </div>

            </div>

        </header>

        <!-- Ringkasan -->
        <section class="summary-grid">

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-id-card"></i>
                </div>

                <h3>Status Keahlian</h3>

                <h2>--</h2>

            </div>

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-coins"></i>
                </div>

                <h3>Jumlah Saham</h3>

                <h2>RM 0.00</h2>

            </div>

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="fa-solid fa-chart-column"></i>
                </div>

                <h3>Maklumat Dividen</h3>

                <h2>--</h2>

            </div>

        </section>

        <!-- Pengenalan -->
        <section class="content-panel">

            <h2>Selamat Datang, Guru!</h2>

            <p>
                Melalui dashboard ini, anda boleh menguruskan maklumat
                profil serta menyemak rekod keahlian, saham dan dividen
                koperasi.
            </p>

        </section>

    </main>

</div>

</body>
</html>
