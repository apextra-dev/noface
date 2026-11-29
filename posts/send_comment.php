<?php
    require_once '../db/db.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $sender_id = isset($_COOKIE['user_id']) ? (string)$_COOKIE['user_id'] : '';
        $content = trim($_POST['post-window-input-comment'] ?? '');

        if ($sender_id === '') {
            die("Произошла ошибка: пользователь не авторизован");
        }

        $stmt_user = mysqli_prepare($connection, "SELECT user_name FROM users WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt_user, "s", $sender_id);
        mysqli_stmt_execute($stmt_user);
        $result_user = mysqli_stmt_get_result($stmt_user);
        $sender_name_row = mysqli_fetch_assoc($result_user);
        $sender_name = $sender_name_row['user_name'] ?? '';
        mysqli_stmt_close($stmt_user);

        if ($post_id > 0 && $sender_name !== '' && $content !== '') {
            $sendComment = mysqli_prepare($connection, "INSERT INTO comments(post_id, sender_id, sender_name, content) VALUES(?, ?, ?, ?)");
            mysqli_stmt_bind_param($sendComment, "isss", $post_id, $sender_id, $sender_name, $content);

            if (mysqli_stmt_execute($sendComment)) {
                mysqli_stmt_close($sendComment);
                mysqli_close($connection);
                header("Location: http://localhost/pyha/post.php?id=$post_id");
                exit;
            } else {
                echo "Произошла ошибка. Проверьте подключение к сети";
            }
            mysqli_stmt_close($sendComment);
        }
        
        mysqli_close($connection);
    }
?>
