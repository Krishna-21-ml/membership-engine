<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/login.php");
}

$users = mysqli_query($conn,"SELECT * FROM users");
?>

<link rel="stylesheet" href="../style.css">

<div class="sidebar">
<h2>Admin Panel</h2>
<a href="manage_users.php">Manage Users</a>
<a href="manage_plans.php">Manage Plans</a>
<a href="../auth/logout.php">Logout</a>
</div>

<div class="content">
<h1>All Users</h1>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Plan</th>
<th>Role</th>
</tr>

<?php while($row=mysqli_fetch_assoc($users)): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['plan']; ?></td>
<td><?php echo $row['role']; ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>