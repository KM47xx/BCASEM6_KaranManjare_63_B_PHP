<?php
require 'config.php';
session_start();

//auth check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

//validate id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid post ID");
}

$id = (int) $_GET['id'];

//fetch 
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

//block unauth
if (!$post) {
    die("Unauthorized access");
}

//update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=? AND user_id=?");
    $stmt->bind_param("ssii", $title, $content, $id, $_SESSION['user_id']);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h1>Edit Post</h1>

        <form method="POST">
            <input type="text" name="title"
                value="<?php echo htmlspecialchars($post['title']); ?>" required>

            <textarea name="content" rows="6" required><?php echo htmlspecialchars($post['content']); ?></textarea>

            <button type="submit">Update</button>
        </form>

        <a href="index.php">← Back</a>
    </div>
</div>

</body>
</html>