<?php
session_start();
include_once("../config/database.php");
$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];

$query = 'SELECT mentorship_sessions.*, users.first_name, users.last_name
FROM mentorship_sessions
INNER JOIN users 
    ON users.id = mentorship_sessions.mentor_id
WHERE mentorship_sessions.mentee_id = ?
ORDER BY mentorship_sessions.session_date DESC';

$stmt = $conn->prepare($query);
$stmt->execute([$user]);

$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$today = date('Y-m-d');

$error="";
$success="";
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{
        $cancelQuery="UPDATE mentorship_sessions
        set status='cancelled' 
        where id = ?
        and mentee_id= ?
        ";

        $session_id=$_POST['session_id'];

        $cancelStmt = $conn->prepare($cancelQuery);
        $cancelStmt->execute([$session_id, $user]);

        header("Location:my_sessions.php");
        exit();

    }catch(PDOException $e){
        $error="Couldn't cancel this session!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/member/sessions.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>My Sessions</title>
</head>
<body class="member">
    <?php
    include_once("../includes/member_header.php")
        ?>
    <nav class="sub-header">
        <a href="/WomenTechPower/member/find_mentor.php">Find Mentor</a>
        <a href="/WomenTechPower/member/my_sessions.php">My Sessions</a>
        <a href="/WomenTechPower/member/my_progress.php">My Progress</a>
        <a href="/WomenTechPower/member/feedback.php">Feedback</a>
    </nav>
    <main class="member-container">
        <h2>My Sessions</h2>
        <section class="upcoming-sessions">
            <h3>Upcoming Sessions</h3>
            <hr>

            <?php
            $hasUpcoming = false;

            foreach ($bookings as $bk) {
                if ($today < $bk['session_date'] && $bk['status'] != 'cancelled') {
                    $hasUpcoming = true;
                    ?>

                    <div class="booking">
                        <?php if($error) echo($error)?>
                        <span class="bk-inital"><?= htmlspecialchars(substr($bk['first_name'], 0, 1)) ?></span>
                        <div>
                            <span class="bk-status"><?php echo  htmlspecialchars($bk['status']) ?></span>
                            <h3>
                                <?= htmlspecialchars($bk['first_name'] . ' ' . $bk['last_name']) ?>
                            </h3>
                            <p><?= htmlspecialchars($bk['session_date']) ?></p>
                        </div>
                        <form action="" method="post">
                            <input type="hidden" name="session_id" id="" value="<?php echo htmlspecialchars($bk['id']) ?>">
                            <button type="submit">Cancel Session</button>
                        </form>
                    </div>

                    <?php
                }
            }

            if (!$hasUpcoming) {
                echo "<p>No upcoming sessions found.</p>";
            }
            ?>
        </section>

        <section class="past-sessions">
            <h3>Past Sessions</h3>
            <hr>
            <?php
            $hasPast = false;
            foreach ($bookings as $bk) {
                if ($today >= $bk['session_date'] && $bk['status'] != 'canceled') {
                    $hasPast = true;
                    ?>
                    <div class="booking">
                        <span><?= htmlspecialchars(substr($bk['first_name'], 0, 1)) ?></span>
                        <div>
                            <h3>
                                <?= htmlspecialchars($bk['first_name'] . ' ' . $bk['last_name']) ?>
                            </h3>
                            <p><?= htmlspecialchars($bk['session_date']) ?></p>
                        </div>

                    </div>
                    <?php
                }
            }
            if (!$hasPast) {
                echo "<p>No past sessions found.</p>";
            }
            ?>
        </section>
    </main>
     <?php include_once("../includes/footer.php")?>
</body>

</html>