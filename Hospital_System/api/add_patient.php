<?php
include "../db.php";

$name = $_POST['name'];
$age = $_POST['age'];
$condition = $_POST['condition'];

$stmt = $conn->prepare("INSERT INTO patients(name,age,`condition`) VALUES(?,?,?)");
$stmt->bind_param("sis",$name,$age,$condition);

$stmt->execute();

header("Location: ../index.php");
?>