<?php
require_once 'db_example.php';

$currentUserId = $_COOKIE['user_id'] ?? null;
$userExists = false;

if ($currentUserId !== null) {
    $stmt = mysqli_prepare($connection, "SELECT id FROM users WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $currentUserId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    if (mysqli_stmt_num_rows($stmt) > 0) {
        $userExists = true;
    }
    mysqli_stmt_close($stmt);
}

if (!$userExists) {
    $uniqId = bin2hex(random_bytes(16));
    $user_name = "username";
    $insertStmt = mysqli_prepare($connection, "INSERT INTO users(user_id, user_name) VALUES(?, ?)");
    mysqli_stmt_bind_param($insertStmt, "ss", $uniqId, $user_name);

    if (mysqli_stmt_execute($insertStmt)) {
        setcookie('user_id', $uniqId, [
            'expires' => time() + 86400 * 365,
            'path' => '/',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $currentUserId = $uniqId;
    } else {
        echo "Ошибка соединения";
    }
    
    mysqli_stmt_close($insertStmt);
}

?>