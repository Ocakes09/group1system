<?php include 'db.php'; 
$res = $conn->query("SELECT * FROM users");
?>

<link rel="stylesheet" href="assets/style.css">

<div class="navbar">
<div>Admin Panel</div>
<a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">
<h2>Users</h2>

<table class="table">
<tr><th>ID</th><th>Name</th><th>Role</th><th>Action</th></tr>

<?php while($row = $res->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['role'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
<a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</table>
</div>