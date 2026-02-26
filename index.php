<?php include("config/db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Membership Engine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Subscription-Based Membership Engine</h1>
    <nav>
        <a href="auth/login.php">Login</a>
        <a href="auth/register.php">Register</a>
    </nav>
</header>

<section class="hero">
    <h2>Choose Your Perfect Plan</h2>
    <p>Upgrade anytime. Cancel anytime.</p>
</section>

<section class="plans">
<?php
$result = $conn->query("SELECT * FROM plans");
while($row = $result->fetch_assoc()){
?>
    <div class="card">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <p><?php echo $row['duration_days']; ?> Days</p>
    </div>
<?php } ?>
</section>

</body>
</html>