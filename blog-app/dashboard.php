<?php
session_start();

include "config.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>

<a href="create.php">Create New Post</a> |
<a href="logout.php">Logout</a>

<hr>

<h2>All Posts</h2>

<?php while ($post = $result->fetch_assoc()) { ?>

    <h3>
        <?php echo htmlspecialchars($post["title"]); ?>
    </h3>

    <p>
        <?php echo nl2br(htmlspecialchars($post["content"])); ?>
    </p>

    <small>
        Created: <?php echo $post["created_at"]; ?>
    </small>

    <br><br>

    <a href="edit.php?id=<?php echo $post["id"]; ?>">
        Edit
    </a>

    |

    <a href="delete.php?id=<?php echo $post["id"]; ?>"
       onclick="return confirm('Are you sure you want to delete this post?');">
        Delete
    </a>

    <hr>

<?php } ?>

</body>
</html>