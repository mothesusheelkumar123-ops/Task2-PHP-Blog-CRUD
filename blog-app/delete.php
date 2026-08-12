<?php

session_start();

include "config.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$id = $_GET["id"];

$sql = "DELETE FROM posts WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: dashboard.php");
exit();

?>