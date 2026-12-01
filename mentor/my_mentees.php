<?php
session_start();
include_once("../config/database.php");
$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];

$query = "SELECT mt.mentee_id,us.first_name, us.last_name, mt.status, mt.message
from mentorships mt
inner join users us on us.id = mt.mentee_id
where mt.mentor_id = ? ";
$stmt = $conn->prepare($query);
$stmt->execute([$user]);
$mentees = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error="";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try{

    $mentee_id = $_POST['mentee_id'];
    $action = $_POST['action'];
    if ($action === 'accept') {
        $status = 'accepted';
    } elseif ($action === 'decline') {
        $status = 'declined';
    } 
    $query = "UPDATE mentorships
              SET status = ?
              WHERE mentor_id = ?
              AND mentee_id = ?
              AND status = 'pending'";
    $stmt = $conn->prepare($query);
    $stmt->execute([$status, $user, $mentee_id]);
    header("Location: my_mentees.php");
    exit();
    }catch(PDOException $e){
        $error="Coulnd't accept requst!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/mentor/mentorship.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>My Mentees</title>
</head>

<body class="member">
    <?php
    include_once("../includes/mentor_header.php")
        ?>
    <nav class="sub-header">
        <a href="/WomenTechPower/mentor/my_mentees.php">My Mentees</a>
        <a href="/WomenTechPower/mentor/session_requests.php">Sessions</a>
        <a href="/WomenTechPower/mentor/my_mentor_feedback.php">Feedback</a>
    </nav>
    <main class="mentor-container">
        <h2>Mentees and goals</h2>
        <section class="mentees-section">
            <section class="my-mentees">
                <h3>Requests</h3>
                <hr>
                <?php if($error!='') echo htmlspecialchars($error)?>
                <?php
                $hasRequests = false;
                foreach ($mentees as $mt) {
                    if ($mt['status'] === 'pending') {
                        $hasRequests = true; ?>
                        <div class="mentee">
                            <span><?php echo substr($mt['first_name'], 0, 1) ?></span>
                            <div>
                                <h3>
                                    <?php echo htmlspecialchars($mt['first_name']) ?>
                                    <?php echo htmlspecialchars($mt['last_name']) ?>
                                </h3>
                                <p> <?php echo htmlspecialchars($mt['message']) ?></p>
                            </div>
                            <form method="POST" action="my_mentees.php">
                                <input type="hidden" name="mentee_id" value="<?php echo htmlspecialchars($mt['mentee_id']); ?>">
                                <button type="submit" name="action" value="accept">
                                    Accept</button>
                                    <button type="submit" name="action" value="decline">
                                    Decline</button>
                            </form>
                        </div>
                        <?php
                    }
                }
                if (!$hasRequests) {
                    echo "<p>You don't have any requests.</p>";
                }
                ?>
            </section>
            <section class="my-mentees">
                <h3>My mentees</h3>
                <hr>
                <?php
                $hasMentees = false;
                foreach ($mentees as $mt) {
                    if ($mt['status'] === 'accepted') {
                        $hasMentees = true ?>
                        <div class="mentee">
                            <span><?php echo substr($mt['first_name'], 0, 1) ?></span>
                            <div>
                                <h3>
                                    <?php echo htmlspecialchars($mt['first_name']) ?>
                                    <?php echo htmlspecialchars($mt['last_name']) ?>
                                </h3>
                            </div>
                            <a href="mentee.php?id=<?php echo htmlspecialchars($mt['mentee_id']) ?>">
                                See Details
                            </a>
                        </div>
                    <?php } ?>
                <?php } ?>
                <?php if (!$hasMentees) { ?>
                    <p>You don't have any mentees yet.</p>
                <?php } ?>
            </section>
    </main>
    <?php include_once("../includes/footer.php")?>
</body>

</html>