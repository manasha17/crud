<?php
// Safe session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>All Blog Posts</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            padding: 40px 0;
        }
        .container {
            width: 700px;
            background: white;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .top-links {
            text-align: center;
            margin-bottom: 30px;
        }
        .top-links a {
            margin: 0 10px;
            color: #4CAF50;
            text-decoration: none;
            font-weight: bold;
        }
        .top-links a:hover {
            text-decoration: underline;
        }

        .post {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }

        .post h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }

        .post p {
            color: #555;
            line-height: 1.5;
            white-space: pre-wrap;
        }

        .post small {
            color: #999;
            font-size: 0.9em;
        }

        .post-links {
            margin-top: 8px;
        }
        .post-links a {
            color: #4CAF50;
            text-decoration: none;
            margin-right: 15px;
            font-weight: 600;
            font-size: 0.9em;
        }
        .post-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>All Blog Posts</h2>
    <div class="top-links">
        <a href="create.php">Create New Post</a> | 
        <a href="logout.php">Logout</a>
    </div>

    <?php if (count($posts) === 0): ?>
        <p style="text-align:center; color: #777;">No posts found.</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="post">
                <h3><?= htmlspecialchars($post['title']) ?></h3>
                <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
                <small>Posted at <?= $post['created_at'] ?></small>
                <div class="post-links">
                    <a href="edit.php?id=<?= $post['id'] ?>">Edit</a>
                    <a href="delete.php?id=<?= $post['id'] ?>" onclick="return confirm('Delete this post?')">Delete</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
