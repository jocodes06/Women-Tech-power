<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("../config/database.php");
$database=new Database();
$conn = $database->getConnection();

$user=$_SESSION['user_id'];

$query='SELECT * from users where id=?';
$stmt=$conn->prepare($query);
$stmt->execute([$user]);

$userFirstName =$stmt->fetch(PDO::FETCH_ASSOC);

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header</title>
    <link rel="stylesheet" href="/WomenTechPower/css/styles.css">
    <link rel="stylesheet" href="/WomenTechPower/css/member.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <nav class='header-nav'>
            <h2>Women<span>Tech</span>Power</h2>
        <div>
            <a href="/WomenTechPower/member/dashboard.php">Dashboard</a>
            <a href="/WomenTechPower/shared/resources.php">Resources</a>
            <a href="/WomenTechPower/member/find_mentor.php">Mentorship</a>
            <a href="/WomenTechPower/shared/calendar.php">Events</a>
            <a href="/WomenTechPower/shared/jobs.php">Jobs</a>
            <a href="/WomenTechPower/shared/connections.php">Connections</a>
               <a href="/WomenTechPower/shared/extended_profiles.php" id="profile-icon">
                <?php echo substr($userFirstName['first_name'], 0, 1) ?>
            </a>
            <a href="/WomenTechPower/log_out.php"><i class="fa-solid fa-right-from-bracket"></i></a>
        </div>
    </nav>
</body>

</html>