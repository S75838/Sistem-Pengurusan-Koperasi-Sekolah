
<?php
require_once "config/database.php";

$username = "presiden";
$password = "Presiden@123";
$role = "PRESIDEN";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, role)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $hashed_password, $role);

if ($stmt->execute()) {
    echo "Akaun Presiden berjaya dicipta!";
} else {
    echo "Ralat: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
