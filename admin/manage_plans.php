<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/login.php");
}

$plans = mysqli_query($conn,"SELECT * FROM plans");
?>

<link rel="stylesheet" href="../style.css">

<div class="content">
<h1>Subscription Plans</h1>

<?php while($row=mysqli_fetch_assoc($plans)): ?>
<div class="dashboard-card">
<h3><?php echo $row['name']; ?></h3>
<p>₹<?php echo $row['price']; ?></p>
</div>
<?php endwhile; ?>

</div>