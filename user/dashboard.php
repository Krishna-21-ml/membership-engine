<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: ../auth/login.php");
$user = $_SESSION['user'];
?>

<link rel="stylesheet" href="../style.css">

<div class="sidebar">
<h2>User Panel</h2>
<a href="dashboard.php">Dashboard</a>
<a href="subscribe.php">Subscribe</a>
<a href="../auth/logout.php">Logout</a>
</div>

<div class="content">
<h1>Welcome <?php echo $user['name']; ?></h1>
<p>Current Plan: <strong><?php echo $user['plan']; ?></strong></p>
</div>