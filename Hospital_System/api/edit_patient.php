<?php
include "db.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM patients WHERE id=$id");
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Patient</title>
</head>
<body>

<h2>Edit Patient</h2>

<form method="POST" action="api/update_patient.php">
<input type="hidden" name="id" value="<?php echo $data['id']; ?>">

<input type="text" name="name" value="<?php echo $data['name']; ?>" required>
<input type="number" name="age" value="<?php echo $data['age']; ?>" required>
<textarea name="condition"><?php echo $data['condition']; ?></textarea>

<button>Update</button>
</form>

</body>
</html>