<?php 
    require_once './db/db.php';

    mysqli_set_charset($connection, 'utf8mb4');

    $sql = "SELECT sender_name, content, wrote_at FROM comments ORDER BY wrote_at DESC";
    $result = mysqli_query($connection, $sql);

    $comments = [];

    if($result && mysqli_num_rows($result) != 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $sender_name = htmlspecialchars($row['sender_name'], ENT_QUOTES, 'UTF-8');
            $content = nl2br(htmlspecialchars($row['content'], ENT_QUOTES, 'UTF-8'));
            $wrote_at = date("d.m.y", strtotime($row['wrote_at']));

            $comments[] = [
                'sender_name' => $sender_name,
                'content' => $content,
                'wrote_at' => $wrote_at,
            ];
        }
    }

?>