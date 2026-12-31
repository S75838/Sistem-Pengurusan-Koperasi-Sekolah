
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

$error = "";
$success = "";

$memberType = $_POST["member_type"] ?? "";
$memberId = $_POST["member_id"] ?? "";
$membershipNumber = trim($_POST["membership_number"] ?? "");
$shareAmount = $_POST["share_amount"] ?? "";

// Proses pendaftaran keahlian
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        $memberType === "" ||
        $memberId === "" ||
        $membershipNumber === "" ||
        $shareAmount === ""
    ) {
        $error = "Sila lengkapkan semua maklumat.";

    } elseif (!in_array($memberType, ["student", "teacher"], true)) {
        $error = "Kategori ahli tidak sah.";

    } elseif (!is_numeric($shareAmount) || (float)$shareAmount < 0) {
        $error = "Jumlah saham tidak sah.";

    } else {

        $memberId = (int)$memberId;
        $shareAmount = (float)$shareAmount;

        $studentId = null;
        $userId = null;
        $memberExists = false;

        // Semak individu berdasarkan kategori
        if ($memberType === "student") {

            $checkMember = $conn->prepare("
                SELECT student_id
                FROM students
                WHERE student_id = ?
            ");

            $checkMember->bind_param("i", $memberId);
            $checkMember->execute();

            $memberExists = $checkMember->get_result()->num_rows === 1;

            $studentId = $memberId;
            $checkMember->close();

        } else {

            $checkMember = $conn->prepare("
                SELECT user_id
                FROM users
                WHERE user_id = ?
                AND role = 'teacher'
            ");

            $checkMember->bind_param("i", $memberId);
            $checkMember->execute();

            $memberExists = $checkMember->get_result()->num_rows === 1;

            $userId = $memberId;
            $checkMember->close();
        }

        if (!$memberExists) {

            $error = "Maklumat individu tidak dijumpai.";

        } else {

            // Semak nombor keahlian telah digunakan
            $checkNumber = $conn->prepare("
                SELECT membership_id
                FROM membership
                WHERE membership_number = ?
                LIMIT 1
            ");

            $checkNumber->bind_param("s", $membershipNumber);
            $checkNumber->execute();

            if ($checkNumber->get_result()->num_rows > 0) {

                $error = "Nombor keahlian telah digunakan.";

            } else {

                // Semak individu sudah menjadi ahli
                if ($memberType === "student") {

                    $checkDuplicate = $conn->prepare("
                        SELECT membership_id
                        FROM membership
                        WHERE student_id = ?
                    ");

                    $checkDuplicate->bind_param("i", $studentId);

                } else {

                    $checkDuplicate = $conn->prepare("
                        SELECT membership_id
                        FROM membership
                        WHERE user_id = ?
                    ");

                    $checkDuplicate->bind_param("i", $userId);
                }

                $checkDuplicate->execute();

                if ($checkDuplicate->get_result()->num_rows > 0) {

                    $error = "Individu ini telah mempunyai keahlian.";

                } else {

                    // Simpan maklumat keahlian
                    $insert = $conn->prepare("
                        INSERT INTO membership
                        (membership_number, student_id, user_id, share_amount)
                        VALUES (?, ?, ?, ?)
                    ");

                    $insert->bind_param(
                        "siid",
                        $membershipNumber,
                        $studentId,
                        $userId,
                        $shareAmount
                    );

                    if ($insert->execute()) {

                        $success = "Maklumat keahlian berjaya didaftarkan!";

                        $memberType = "";
                        $memberId = "";
                        $membershipNumber = "";
                        $shareAmount = "";

                    } else {

                        $error = "Pendaftaran keahlian gagal.";

                    }

                    $insert->close();
                }

                $checkDuplicate->close();
            }

            $checkNumber->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Keahlian | Koperasi SMKTM2</title>

    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .membership-form {
            max-width: 750px;
        }

        .membership-form .form-group {
            margin-bottom: 20px;
        }

        .membership-form label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .membership-form input,
        .membership-form select {
            width: 100%;
            height: 45px;
            padding: 10px 13px;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            background: #fff;
        }

        .membership-form input:focus,
        .membership-form select:focus {
            outline: none;
            border-color: #2563EB;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 8px;
            background: #E5E7EB;
            color: #374151;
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
                <h1>Tambah Keahlian</h1>
                <p>Daftarkan murid atau guru sebagai ahli koperasi.</p>
            </div>

        </header>

        <section class="content-panel">

            <h2>Maklumat Keahlian</h2>

            <p style="margin-bottom:25px;">
                Sila lengkapkan maklumat ahli koperasi.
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
                    <a href="senarai-keahlian.php">
                        Lihat Senarai Keahlian
                    </a>
                </div>

            <?php endif; ?>

            <form method="POST" class="membership-form">

                <div class="form-group">

                    <label for="member_type">Kategori Ahli</label>

                    <select name="member_type"
                            id="member_type"
                            required>

                        <option value="">Pilih kategori ahli</option>

                        <option value="student"
                            <?php echo $memberType === "student" ? "selected" : ""; ?>>
                            Murid
                        </option>

                        <option value="teacher"
                            <?php echo $memberType === "teacher" ? "selected" : ""; ?>>
                            Guru
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="member_id" id="memberIdLabel">
                        ID Individu
                    </label>

                    <select name="member_id"
                            id="member_id"
                            required
                            disabled>

                        <option value="">
                            Pilih kategori ahli dahulu
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="membership_number">
                        Nombor Keahlian
                    </label>

                    <input
                        type="text"
                        name="membership_number"
                        id="membership_number"
                        maxlength="50"
                        placeholder="Masukkan nombor keahlian"
                        value="<?php echo htmlspecialchars($membershipNumber); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="share_amount">
                        Jumlah Saham (RM)
                    </label>

                    <input
                        type="number"
                        name="share_amount"
                        id="share_amount"
                        min="0"
                        step="0.01"
                        placeholder="Contoh: 100.00"
                        value="<?php echo htmlspecialchars((string)$shareAmount); ?>"
                        required
                    >

                </div>

                <div class="form-actions">

                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Keahlian
                    </button>

                    <a href="senarai-keahlian.php"
                       class="btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </section>

    </main>

</div>

<script>
const memberType = document.getElementById("member_type");
const memberSelect = document.getElementById("member_id");
const memberLabel = document.getElementById("memberIdLabel");

async function loadMembers(selectedId = "") {

    const type = memberType.value;

    memberSelect.innerHTML = "";

    if (type === "") {
        memberSelect.disabled = true;
        memberSelect.innerHTML =
            '<option value="">Pilih kategori ahli dahulu</option>';
        return;
    }

    memberSelect.disabled = true;
    memberSelect.innerHTML =
        '<option value="">Memuatkan maklumat...</option>';

    memberLabel.textContent =
        type === "student" ? "Nama Murid" : "Nama Guru";

    try {

        const response = await fetch(
            "senarai-individu-keahlian.php?type=" +
            encodeURIComponent(type)
        );

        if (!response.ok) {
            throw new Error("Gagal mendapatkan maklumat.");
        }

        const members = await response.json();

        memberSelect.innerHTML =
            '<option value="">Pilih individu</option>';

        members.forEach(member => {

            const option = document.createElement("option");

            option.value = member.id;
            option.textContent = member.name;

            if (String(member.id) === String(selectedId)) {
                option.selected = true;
            }

            memberSelect.appendChild(option);

        });

        if (members.length === 0) {
            memberSelect.innerHTML =
                '<option value="">Tiada individu dijumpai</option>';
        }

        memberSelect.disabled = members.length === 0;

    } catch (error) {

        memberSelect.innerHTML =
            '<option value="">Gagal memuatkan maklumat</option>';

        memberSelect.disabled = true;

    }
}

memberType.addEventListener("change", function () {
    loadMembers();
});

<?php if ($memberType !== "" && $memberId !== ""): ?>
loadMembers(<?php echo json_encode((string)$memberId); ?>);
<?php endif; ?>
</script>

</body>
</html>
