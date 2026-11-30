<?php
    require_once '../db/db.php';
    require_once '../db/load_user_data.php';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $raw_post_topic = $_POST['post-top'] ?? '';
        $raw_post_content = $_POST['text'] ?? '';
        $sender_name = '';

        if(!empty($user_data)) {
            foreach($user_data as $user) {
                $sender_name = $user['user_name'];
            }
        }

        $sender_id = $_COOKIE['user_id'] ?? '';

        if ($raw_post_topic !== '' && $raw_post_content !== '' && $sender_id !== '' && $sender_name !== '') {
            $contentStmt = mysqli_prepare($connection, "INSERT INTO posts(post_topic, post_content, sender_id, sender_name) VALUES(?, ?, ?, ?)");
            mysqli_stmt_bind_param($contentStmt, "ssss", $raw_post_topic, $raw_post_content, $sender_id, $sender_name);

            if (mysqli_stmt_execute($contentStmt)) {
                mysqli_stmt_close($contentStmt);
                mysqli_close($connection);
                header("Location: http://localhost/pyha/index.php");
                exit;
            } else {
                echo "Произошла ошибка. Проверьте подключение к сети";
            }
            mysqli_stmt_close($contentStmt);
        } 

        mysqli_close($connection);
    }
?>
