
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "treasurer"
) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

$sql = "
    SELECT
        m.membership_id,
        m.membership_number,
        m.share_amount,
        s.student_name AS member_name,
        s.student_code AS member_code,
        s.class_name AS member_detail,
        'Murid' AS member_type
    FROM membership m
    INNER JOIN students s
        ON m.student_id = s.student_id
    WHERE m.student_id IS NOT NULL

    UNION ALL

    SELECT
        m.membership_id,
        m.membership_number,
        m.share_amount,
        u.username AS member_name,
        u.email AS member_code,
        u.phone_number AS member_detail,
        'Guru' AS member_type
    FROM membership m
    INNER JOIN users u
        ON m.user_id = u.user_id
    WHERE m.user_id IS NOT NULL

    ORDER BY membership_id DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("Ralat mendapatkan senarai keahlian: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Senarai Keahlian | Koperasi SMKTM2</title>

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
                <h1>Senarai Keahlian</h1>
                <p>Pengurusan maklumat keahlian koperasi.</p>
            </div>

        </header>

        <section class="content-panel">

            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                flex-wrap:wrap;
                gap:15px;
                margin-bottom:25px;
            ">

                <h2>Maklumat Ahli Koperasi</h2>

                <a href="tambah-keahlian.php"
                   class="btn-primary"
                   style="text-decoration:none;">

                    <i class="fa-solid fa-plus"></i>
                    Tambah Keahlian

                </a>

            </div>

            <div style="overflow-x:auto;">

                <table style="
                    width:100%;
                    border-collapse:collapse;
                    text-align:left;
                ">

                    <thead>

                        <tr style="background:#F1F5F9;">

                            <th style="padding:14px;">Bil.</th>
                            <th style="padding:14px;">No. Keahlian</th>
                            <th style="padding:14px;">Nama Ahli</th>
                            <th style="padding:14px;">Kategori</th>
                            <th style="padding:14px;">Maklumat</th>
                            <th style="padding:14px;">Jumlah Saham</th>
                            <th style="padding:14px;">Tindakan</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($result->num_rows > 0): ?>

                        <?php $bil = 1; ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr style="border-bottom:1px solid #E5E7EB;">

                                <td style="padding:14px;">
                                    <?php echo $bil++; ?>
                                </td>

                                <td style="padding:14px;">
                                    <?php echo htmlspecialchars($row["membership_number"]); ?>
                                </td>

                                <td style="padding:14px;">
                                    <?php echo htmlspecialchars($row["member_name"]); ?>
                                </td>

                                <td style="padding:14px;">
                                    <?php echo htmlspecialchars($row["member_type"]); ?>
                                </td>

                                <td style="padding:14px;">
                                    <?php echo htmlspecialchars($row["member_code"] ?? "-"); ?>
                                </td>

                                <td style="padding:14px;">
                                    RM <?php echo number_format((float)$row["share_amount"], 2); ?>
                                </td>

                                <td style="padding:14px;">

                                    <a href="kemaskini-keahlian.php?id=<?php echo (int)$row["membership_id"]; ?>"
                                       title="Kemaskini"
                                       style="color:#2563EB;">

                                        <i class="fa-solid fa-pen-to-square"></i>

                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7"
                                style="padding:25px;text-align:center;">

                                Tiada rekod keahlian dijumpai.

                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
