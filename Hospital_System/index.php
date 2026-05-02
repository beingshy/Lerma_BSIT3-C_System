<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Hospital Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#eef3fb;
}

/* SIDEBAR */
.sidebar{
    width:220px;
    height:100vh;
    background:#3b6fd8;
    position:fixed;
    color:white;
    padding:20px;
}

.sidebar h2{
    text-align:center;
}

.sidebar a{
    display:block;
    color:white;
    padding:10px;
    text-decoration:none;
    border-radius:5px;
    margin:5px 0;
}

.sidebar a:hover{
    background:#2c55b0;
}

/* MAIN */
.main{
    margin-left:240px;
    padding:20px;
}

/* NAVBAR */
.navbar{
    background:white;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

/* CARD */
.card{
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:15px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

/* SMALL FORM */
.form-inline{
    display:flex;
    gap:10px;
}

.form-inline input{
    padding:8px;
    font-size:12px;
    border:1px solid #ccc;
    border-radius:5px;
}

.form-inline textarea{
    padding:8px;
    font-size:12px;
    border:1px solid #ccc;
    border-radius:5px;
}

.form-inline button{
    background:#6495ED;
    color:white;
    border:none;
    padding:8px 12px;
    cursor:pointer;
    border-radius:5px;
}

/* SEARCH */
.search-box{
    display:flex;
    gap:10px;
}

.search-box input{
    padding:8px;
    font-size:12px;
    border-radius:5px;
    border:1px solid #ccc;
    width:200px;
}

.search-box button{
    background:#3b6fd8;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:5px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

table th, table td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

table th{
    background:#6495ED;
    color:white;
}

.action a{
    margin-right:5px;
    text-decoration:none;
    font-size:12px;
}

.edit{
    color:blue;
}

.delete{
    color:red;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🏥 Hospital</h2>
    <a href="#">Dashboard</a>
    <a href="#">Patients</a>
    <a href="#">Appointments</a>
    <a href="#">Invoice</a>
</div>

<!-- MAIN -->
<div class="main">

    <!-- NAVBAR -->
    <div class="navbar">
        <b>Patient Management</b>
    </div>

    <!-- ADD PATIENT (SMALL FORM) -->
    <div class="card">
        <form method="POST" action="api/add_patient.php" class="form-inline">
            <input type="text" name="name" placeholder="Name" required>
            <input type="number" name="age" placeholder="Age" required>
            <input type="text" name="condition" placeholder="Condition" required>
            <button>Add</button>
        </form>
    </div>

    <!-- SEARCH -->
    <div class="card">
        <form method="GET" class="search-box">
            <input type="text" name="search" placeholder="Search patient..." value="<?php echo $_GET['search'] ?? ''; ?>">
            <button>Search</button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Condition</th>
                <th>Action</th>
            </tr>

<?php
$search = $_GET['search'] ?? '';

if($search != ''){
    $stmt = $conn->prepare("SELECT * FROM patients WHERE name LIKE CONCAT('%', ?, '%') ORDER BY id ASC");
    $stmt->bind_param("s",$search);
    $stmt->execute();
    $result = $stmt->get_result();
}else{
    $result = $conn->query("SELECT * FROM patients ORDER BY id ASC");
}

while($row = $result->fetch_assoc()){
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['age']; ?></td>
    <td><?php echo $row['condition']; ?></td>
    <td class="action">
        <a href="edit_patient.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
        <a href="api/delete_patient.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>

<?php } ?>

        </table>
    </div>

</div>

</body>
</html>