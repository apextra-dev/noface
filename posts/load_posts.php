<?php
    require_once './db/db.php';

    mysqli_set_charset($connection, 'utf8mb4');

    $sql = "SELECT id, post_topic, post_content, sender_id, sender_name, created_at FROM posts ORDER BY created_at DESC";
    $result = mysqli_query($connection, $sql);

    $posts = [];

    if($result && mysqli_num_rows($result) != 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $id = (int)$row['id'];
            $post_topic = htmlspecialchars($row['post_topic'], ENT_QUOTES, 'UTF-8');
            $post_content = nl2br(htmlspecialchars($row['post_content'], ENT_QUOTES, 'UTF-8'));
            $sender_id = $row['sender_id'];
            $sender_name = htmlspecialchars($row['sender_name'], ENT_QUOTES, 'UTF-8');
            $created_at = date("d.m.y", strtotime($row['created_at']));

            $comments_sql = "SELECT COUNT(content) AS total FROM comments WHERE post_id=$id";
            $comments_result = mysqli_query($connection, $comments_sql);
            $comments_row = mysqli_fetch_assoc($comments_result);
            $count_comments = $comments_row['total'] ?? 0;

            $posts[] = [
                'id' => $id,
                'post_topic' => $post_topic,
                'post_content' => $post_content,
                'sender_id' => $sender_id,
                'sender_name' => $sender_name,
                'created_at' => $created_at,
                'count_comments' => "$count_comments",
            ];
        }
    }
?>