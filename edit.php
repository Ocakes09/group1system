<?php
include 'db.php';
$id = $_GET['id'];

$res = $conn->query("SELECT * FROM users WHERE id=$id");
$user = $res->fetch_assoc();

if ($_POST) {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $conn->query("UPDATE users SET name='$name', role='$role' WHERE id=$id");
    header("Location: admin.php");
}
?>

<link rel="stylesheet" href="assets/style.css">

<div class="container">
<h2>Edit User</h2>

<form method="POST">
<input name="name" value="<?= $user['name'] ?>">

<select name="role">
<option value="student">Student</option>
<option value="teacher">Teacher</option>
<option value="admin">Admin</option>
</select>

<button>Update</button>
</form>
</div>