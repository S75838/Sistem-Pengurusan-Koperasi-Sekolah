
<?php
session_start();

header("Content-Type: application/json; charset=utf-8");

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "treasurer"
) {
    http_response_code(403);
    echo json_encode([]);
    exit();
}

require_once "../config/database.php";

$type = $_GET["type"] ?? "";

if ($type === "student") {

    $sql = "
        SELECT student_id AS id, student_name AS name
        FROM students
        ORDER BY student_name ASC
    ";

} elseif ($type === "teacher") {

    $sql = "
        SELECT user_id AS id, username AS name
        FROM users
        WHERE role = 'teacher'
        ORDER BY username ASC
    ";

} else {

    http_response_code(400);
    echo json_encode([]);
    exit();
}

$result = $conn->query($sql);

$members = [];

while ($row = $result->fetch_assoc()) {
    $members[] = $row;
}

echo json_encode($members);
