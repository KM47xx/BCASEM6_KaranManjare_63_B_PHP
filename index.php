<?php
require 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$result = $conn->query("
SELECT posts.*, users.username 
FROM posts 
JOIN users ON posts.user_id = users.id 
ORDER BY posts.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>AnyBlog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header-center">
        <h1>AnyBlog</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
    </div>

    <div class="topbar">
        <div></div>
        <div>
            <a href="create.php"><button>Create</button></a>
            <a href="logout.php"><button>Logout</button></a>
        </div>
    </div>

    <hr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
    
    <div class="card-header">
        <h2>
            <a href="post.php?id=<?php echo $row['id']; ?>">
                <?php echo htmlspecialchars($row['title']); ?>
            </a>
        </h2>
    </div>

    <div class="card-body">
        <p>
            <?php echo substr(htmlspecialchars($row['content']), 0, 120); ?>...
        </p>
    </div>

    <div class="card-footer">
        <span>By <?php echo htmlspecialchars($row['username']); ?></span>

        <?php if ($row['user_id'] == $_SESSION['user_id']): ?>
            <div class="actions">
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Delete this post?')">Delete</a>
            </div>
        <?php endif; ?>
    </div>

</div>
    <?php endwhile; ?>

</div>

</body>
</html>