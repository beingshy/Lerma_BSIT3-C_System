<?php
include "../db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$age = $_POST['age'];
$condition = $_POST['condition'];

$stmt = $conn->prepare("UPDATE patients SET name=?,age=?,`condition`=? WHERE id=?");
$stmt->bind_param("sisi",$name,$age,$condition,$id);

$stmt->execute();

header("Location: ../index.php");
?>