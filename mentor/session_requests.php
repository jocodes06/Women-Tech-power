<?php
session_start();
include_once("../config/database.php");

$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];

$query = "SELECT ms.* , ur.first_name,ur.last_name
from  mentorship_sessions ms
inner join users ur on ur.id = ms.mentee_id
where ms.mentor_id = ? 
group by ms.session_date desc;
";

$stmt = $conn->prepare($query);
$stmt->execute([$user]);
$session_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $session_id = $_POST['session_id'];
        $action = $_POST['action'];

        if ($action === 'accept') {
            $status = 'accepted';
        } elseif ($action === 'decline') {
            $status = 'declined';
        } else {
            throw new Exception("Invalid action");
        }

        $query = "UPDATE mentorship_sessions
                  SET status = ?
                  WHERE id = ?
                  AND mentor_id = ?
                  AND status = 'pending'";

        $stmt = $conn->prepare($query);
        $stmt->execute([$status, $session_id, $user]);

        header("Location:session_requests.php");
        exit();

    } catch (PDOException $e) {
        $error = "Something went wrong!";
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
    <title>Session Requests</title>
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
        <h2>Sessions</h2>
        <section class="session-container">
            <section class="requested-sessions">
                <h3>Requests</h3>
                <?php
                $hasPending = false;
                foreach ($session_requests as $sreq) {
                    if ($sreq['status'] === "pending") {
                        $hasPending = true;
                        ?>
                        <div class="session">
                            <div>
                                <span class="initial">
                                    <?php echo strtoupper(substr($sreq["first_name"], 0, 1)); ?>
                                </span>
                                <h3>
                                    <?php echo htmlspecialchars($sreq['first_name']); ?>
                                    <?php echo htmlspecialchars($sreq['last_name']); ?>
                                </h3>
                            </div>
                            <h4>
                                <?php echo htmlspecialchars($sreq['session_date']); ?>
                                <?php echo substr($sreq['session_time'], 0, 5); ?>
                            </h4>
                            <p>
                                <?php echo htmlspecialchars($sreq['session_description']); ?>
                            </p>
                            <form method="POST">
                                <input type="hidden" name="session_id" value="<?php echo htmlspecialchars($sreq['id']); ?>">
                                <button type="submit" name="action" value="accept">
                                    Accept
                                </button>
                                <button type="submit" name="action" value="decline">
                                    Decline
                                </button>
                            </form>
                        </div>
                        <?php
                    }
                }
                if (!$hasPending) {
                    ?>
                    <p>You don't have any pending requests!</p>
                <?php } ?>
            </section>
            <section class="my-sessions">
                <h3>Upcoming sessions</h3>
                <?php
                $hasAccepted = false;
                foreach ($session_requests as $sreq) {
                    if ($sreq['status'] === "accepted") {
                        $hasAccepted = true;
                        ?>
                        <div class="session">
                            <div>
                                <span class="initial">
                                    <?php echo strtoupper(substr($sreq["first_name"], 0, 1)); ?>
                                </span>
                                <h3>
                                    <?php echo htmlspecialchars($sreq['first_name']); ?>
                                    <?php echo htmlspecialchars($sreq['last_name']); ?>
                                </h3>
                            </div>
                            <h4>
                                <?php echo htmlspecialchars($sreq['session_date']); ?>
                                <?php echo substr($sreq['session_time'], 0, 5); ?>
                            </h4>
                            <p>
                                <?php echo htmlspecialchars($sreq['session_description']); ?>
                            </p>
                        </div>
                        <?php
                    }
                }
                if (!$hasAccepted) {
                    ?>
                    <p>You don't have any upcoming sessions!</p>
                <?php } ?>
            </section>
        </section>
    </main>
    <?php include_once("../includes/footer.php")?>
</body>
</html>