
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

$sql = "SELECT user_id, username, email, phone_number, role
        FROM users
        WHERE role IN ('secretary', 'treasurer', 'committee', 'staff')
        ORDER BY user_id DESC";

$result = $conn->query($sql);

function roleName($role) {
    $roles = [
        "secretary" => "Setiausaha",
        "treasurer" => "Bendahari",
        "committee" => "AJK",
        "staff" => "Staf"
    ];

    return $roles[$role] ?? $role;
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Senarai Pengguna | Koperasi SMKTM2</title>

    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .content-panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            overflow-x: auto;
        }

        .add-button {
            display: inline-block;
            background: #2563a6;
            color: white;
            padding: 11px 16px;
            border-radius: 7px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .user-table th,
        .user-table td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .user-table th {
            background: #f5f7fa;
        }

        .edit-button {
            color: #2563a6;
            text-decoration: none;
            font-weight: 600;
        }

        .role-label {
            background: #e8f0fa;
            color: #2563a6;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="dashboard-layout">

    <?php include "../includes/sidebar.php"; ?>

    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Senarai Pengguna</h1>
                <p>Urus maklumat akaun kakitangan koperasi.</p>
            </div>
        </header>

        <section class="content-panel">

            <a href="tambah-pengguna.php" class="add-button">
                <i class="fa-solid fa-user-plus"></i>
                Tambah Pengguna
            </a>

            <h2>Maklumat Kakitangan</h2>

            <table class="user-table">

                <thead>
                    <tr>
                        <th>Bil.</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. Telefon</th>
                        <th>Peranan</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php $bil = 1; ?>

                        <?php while ($user = $result->fetch_assoc()): ?>

                            <tr>
                                <td><?php echo $bil++; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($user["username"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($user["email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($user["phone_number"] ?? "-"); ?>
                                </td>

                                <td>
                                    <span class="role-label">
                                        <?php echo htmlspecialchars(roleName($user["role"])); ?>
                                    </span>
                                </td>

                                <td>
                                    <a class="edit-button"
                                       href="kemaskini-pengguna.php?id=<?php echo (int)$user["user_id"]; ?>">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Kemaskini
                                    </a>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Tiada rekod pengguna dijumpai.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </section>

    </main>

</div>

</body>
</html>
