<?php
include 'db.php';

if ($_POST) {
    $student_id = $_POST['student_id'];
    $status = $_POST['status'];
    $date = date("Y-m-d");

    $conn->query("INSERT INTO attendance (student_id,date,status)
    VALUES ('$student_id','$date','$status')");
}

$students = $conn->query("SELECT * FROM users WHERE role='student'");
?>

<link rel="stylesheet" href="assets/style.css">

<div class="navbar">
<div>Teacher Panel</div>
<a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">
<h2>Attendance</h2>

<form method="POST">
<select name="student_id">
<?php while($s = $students->fetch_assoc()): ?>
<option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
<?php endwhile; ?>
</select>

<select name="status">
<option value="present">Present</option>
<option value="absent">Absent</option>
</select>

<button>Submit</button>
</form>
</div>