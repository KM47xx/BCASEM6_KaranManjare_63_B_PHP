<?php
require 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid post ID");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("
SELECT posts.*, users.username 
FROM posts 
JOIN users ON posts.user_id = users.id 
WHERE posts.id=?
");
$stmt->bind_param("i", $id);
$stmt->execute();

$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    die("Post not found");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($post['title']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header-center">
        <h1>AnyBlog</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
    </div>

    <div class="topbar">
        <a href="index.php"><button>Home</button></a>
        <a href="create.php"><button>Create</button></a>
        <a href="logout.php"><button>Logout</button></a>
    </div>

    <hr>

    <div class="post-container">

        <h1 class="post-title">
            <?php echo htmlspecialchars($post['title']); ?>
        </h1>

        <p class="post-meta">
            By <?php echo htmlspecialchars($post['username']); ?>
        </p>

        <div class="post-content">
            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
        </div>

        <?php if ($post['user_id'] == $_SESSION['user_id']): ?>
            <div class="actions">
                <a href="edit.php?id=<?php echo $post['id']; ?>">Edit</a>
                <a href="delete.php?id=<?php echo $post['id']; ?>"
                   onclick="return confirm('Delete this post?')">Delete</a>
            </div>
        <?php endif; ?>

        <div style="margin-top:25px;">
            <a href="index.php"><button>← Back</button></a>
        </div>

    </div>

</div>

</body>
</html>