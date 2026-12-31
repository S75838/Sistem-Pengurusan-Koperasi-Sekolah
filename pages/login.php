
<?php
session_start();

require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Semak input kosong
    if ($username === "" || $password === "") {

        $error = "Sila masukkan username dan password.";

    } else {

        // Cari pengguna dalam database
        $sql = "SELECT user_id, username, password, role
                FROM users
                WHERE username = ?
                LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $user = $result->fetch_assoc();

            // Sahkan password
            if (password_verify($password, $user["password"])) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role"] = $user["role"];

                // Redirect berdasarkan role
                switch ($user["role"]) {

                    case "president":
                        header("Location: ../dashboards/presiden.php");
                        exit();

                    case "secretary":
                        header("Location: ../dashboards/setiausaha.php");
                        exit();

                    case "treasurer":
                        header("Location: ../dashboards/bendahari.php");
                        exit();

                    case "committee":
                        header("Location: ../dashboards/ajk.php");
                        exit();

                    case "staff":
                        header("Location: ../dashboards/staf.php");
                        exit();

                    case "teacher":
                        header("Location: ../dashboards/guru.php");
                        exit();

                    case "parent":
                        header("Location: ../dashboards/ibu-bapa.php");
                        exit();

                    default:
                        session_destroy();
                        $error = "Role pengguna tidak sah.";
                        break;
                }

            } else {

                $error = "Username atau password tidak sah.";

            }

        } else {

            $error = "Username atau password tidak sah.";

        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Log Masuk | Sistem Pengurusan Koperasi Sekolah</title>

    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/login.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="login-page">

    <!-- Bahagian Branding -->
    <section class="login-brand">

        <div class="brand-content">

            <div class="brand-logo">

                <img src="../assets/images/logo-koperasi.png"
                     alt="Logo Koperasi">

            </div>

            <h1>Sistem Pengurusan Koperasi Sekolah</h1>

            <div class="brand-line"></div>

            <p>Koperasi SMKTM2 Besut Berhad</p>

            <div class="brand-features">

                <div class="feature-item">
                    <i class="fa-solid fa-users"></i>
                    <span>Keahlian</span>
                </div>

                <div class="feature-item">
                    <i class="fa-solid fa-coins"></i>
                    <span>Yuran & Kewangan</span>
                </div>

                <div class="feature-item">
                    <i class="fa-solid fa-chart-column"></i>
                    <span>Dividen</span>
                </div>

            </div>

        </div>

    </section>


    <!-- Bahagian Login -->
    <section class="login-form-section">

        <div class="login-card">

            <h2 class="login-title">Log Masuk</h2>

            <p class="login-description">
                Sila masukkan maklumat akaun anda untuk meneruskan.
            </p>


            <!-- Mesej Error -->
            <?php if ($error !== ""): ?>

                <div id="loginMessage"
                     class="login-message error">

                    <?php echo htmlspecialchars($error); ?>

                </div>

            <?php endif; ?>


            <form id="loginForm"
                  method="POST"
                  action="login.php">

                <!-- Username -->
                <div class="form-group">

                    <label for="username">
                        Nama Pengguna
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-user input-icon"></i>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Masukkan nama pengguna"
                            value="<?php echo htmlspecialchars($_POST["username"] ?? ""); ?>"
                            required
                        >

                    </div>

                </div>


                <!-- Password -->
                <div class="form-group">

                    <label for="password">
                        Kata Laluan
                    </label>

                    <div class="input-wrapper">

                        <i class="fa-solid fa-lock input-icon"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata laluan"
                            required
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="toggle-password"
                            aria-label="Papar kata laluan"
                        >

                            <i class="fa-solid fa-eye"
                               id="eyeIcon"></i>

                        </button>

                    </div>

                </div>


                <!-- Login Button -->
                <button type="submit"
                        class="login-button">

                    <i class="fa-solid fa-right-to-bracket"></i>
                    Log Masuk

                </button>

            </form>


            <div class="login-divider">
                <span>atau</span>
            </div>


            <!-- Register Button -->
            <a href="register.php"
               class="register-button">

                <i class="fa-solid fa-user-plus"></i>
                Daftar Akaun

            </a>


            <p class="register-note">
                Pendaftaran akaun hanya dibuka untuk Guru dan Ibu Bapa.
            </p>

        </div>


        <footer class="login-footer">

            &copy; <?php echo date("Y"); ?>
            Koperasi SMKTM2 Besut Berhad

        </footer>

    </section>

</div>


<script src="../assets/js/login.js"></script>

</body>
</html>
