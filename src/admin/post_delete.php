<?php
require __DIR__ . '/../inc/posts.php';
require_admin();

if (is_post() && csrf_ok()) {
    $post = post_find((int) ($_POST['id'] ?? 0));
    if ($post) {
        db()->prepare('DELETE FROM posts WHERE id = ?')->execute([$post['id']]);
        delete_unused_images(image_paths($post['body']));
    }
}
header('Location: admin_pc.php');
