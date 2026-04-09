<?php
include 'db.php';
session_start();

$id = $_SESSION['id'];
$res = $conn->query("SELECT * FROM attendance WHERE student_id='$id'");
?>

<link rel="stylesheet" href="assets/style.css">

<div class="navbar">
<div>Student Panel</div>
<a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">
<h2>My Attendance</h2>

<table class="table">
<tr><th>Date</th><th>Status</th></tr>

<?php while($row = $res->fetch_assoc()): ?>
<tr>
<td><?= $row['date'] ?></td>
<td><?= $row['status'] ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>