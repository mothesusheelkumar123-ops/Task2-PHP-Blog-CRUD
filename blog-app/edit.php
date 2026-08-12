<?php
session_start();

include "config.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $content = $_POST["content"];

    $sql = "UPDATE posts SET title = ?, content = ? WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $title, $content, $id);

    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}

$sql = "SELECT * FROM posts WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

$post = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="POST">

    <input
        type="text"
        name="title"
        value="<?php echo htmlspecialchars($post["title"]); ?>"
        required
    >

    <br><br>

    <textarea
        name="content"
        rows="10"
        cols="50"
        required
    ><?php echo htmlspecialchars($post["content"]); ?></textarea>

    <br><br>

    <button type="submit">Update Post</button>

</form>

<br>

<a href="dashboard.php">Back</a>

</body>
</html>