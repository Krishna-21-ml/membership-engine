<?php
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['plan_id'])){

    $plan_id = $_GET['plan_id'];

    // Get selected plan
    $stmt = $conn->prepare("SELECT duration_days FROM plans WHERE id=?");
    $stmt->bind_param("i",$plan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $plan = $result->fetch_assoc();

    if($plan){

        $start_date = date("Y-m-d");
        $end_date = date("Y-m-d", strtotime("+".$plan['duration_days']." days"));

        // Insert subscription
        $insert = $conn->prepare("INSERT INTO subscriptions 
            (user_id, plan_id, start_date, end_date, status) 
            VALUES (?, ?, ?, ?, 'ACTIVE')");

        $insert->bind_param("iiss",$user_id,$plan_id,$start_date,$end_date);
        $insert->execute();

        echo "Subscription successful!";
        header("refresh:1;url=dashboard.php");
    }
}

$plans = $conn->query("SELECT * FROM plans");
?>

<h2>Choose Plan</h2>

<?php while($row = $plans->fetch_assoc()){ ?>
    <div>
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <a href="?plan_id=<?php echo $row['id']; ?>">Subscribe</a>
    </div>
<?php } ?>