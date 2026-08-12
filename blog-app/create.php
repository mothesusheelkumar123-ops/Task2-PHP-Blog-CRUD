<?php
session_start();

include "config.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST["title"];
    $content = $_POST["content"];

    $sql = "INSERT INTO posts (title, content) VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $title, $content);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>

<h2>Create New Post</h2>

<form method="POST">

    <input
        type="text"
        name="title"
        placeholder="Post Title"
        required
    >

    <br><br>

    <textarea
        name="content"
        placeholder="Write your post..."
        rows="10"
        cols="50"
        required
    ></textarea>

    <br><br>

    <button type="submit">Create Post</button>

</form>

<br>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>