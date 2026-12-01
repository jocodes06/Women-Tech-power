<?php
session_start();
include_once('../config/database.php');
$database = new Database();
$conn = $database->getConnection();

$user_role = $_SESSION['role'];
$user = $_SESSION['user_id'];

$query = "SELECT rg.*, evt.*, rw.rating
          FROM event_registrations rg
          INNER JOIN events evt ON rg.event_id = evt.id
          LEFT JOIN event_reviews rw
              ON rw.user_id = rg.user_id
              AND rw.event_id = rg.event_id
          WHERE rg.user_id = ?";


$stmt = $conn->prepare($query);
$stmt->execute([$user]);
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

$today = date('Y-m-d');


$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        $cancelQuery = "UPDATE event_registrations
    set attendance_status='canceled'
    where user_id = ? and event_id=? ";
        $cancelStmt = $conn->prepare($cancelQuery);
        $event_id = $_POST['event_id'];

        $cancelStmt->execute([
            $user,
            $event_id
        ]);

        header("Location: my_events.php");
        exit();

    } catch (PDOException $e) {
        $error = "Coulnd't cancel attendace!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/shared/events.css">
    <link rel="stylesheet" href="..css/shared.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>My events</title>
</head>

<body class="member">
    <?php
    if ($user_role === "member") {
        include_once("../includes/member_header.php");
    } elseif ($user_role === "mentor") {
        include_once("../includes/mentor_header.php");
    }
    ?>
    <nav class="sub-header">
        <a href="calendar.php">Calendar</a>
        <a href="my_events.php">My events</a>

    </nav>
    <main class="event-container">
        <h2>My events</h2>
        <section class="upcoming-events">
            <h3>Upcoming events</h3>
            <hr>
            <?php
            if ($error != "")
                echo ($error); ?>
            <?php
            $hasUpcoming = false;
            foreach ($events as $event) {
                if ($today <= $event['event_date'] && $event['attendance_status'] === 'attending') {
                    $hasUpcoming = true;
                    ?>

                    <div class="event">
                        <div class="event-info">
                            <span>
                                <?php echo htmlspecialchars($event['event_type']); ?>
                            </span>
                            <h3>
                                <?php echo htmlspecialchars($event['title']); ?>
                            </h3>
                            <p>
                                <?php echo htmlspecialchars($event['description']); ?>
                            </p>
                            <p>
                                <?php echo htmlspecialchars($event['event_date']); ?>
                                <?php echo htmlspecialchars($event['event_time']); ?>
                            </p>
                        </div>
                        <form action="" method="post">
                            <input type="hidden" name="event_id" value="<?php echo $event['id'] ?>">
                            <button>Cancel attendance</button>
                        </form>
                    </div>
                    <?php
                }
            }

            if (!$hasUpcoming) {
                echo "<p>You have no upcoming events.</p>";
            }
            ?>
        </section>


        <section class="past-events">
            <h3>Past events</h3>
            <hr>

            <?php
            $hasPast = false;

            foreach ($events as $event) {
                if ($today > $event['event_date']) {
                    $hasPast = true;
                    ?>

                    <div class="event">
                        <div class="event-info">
                            <span class="event-type">
                                <?php echo htmlspecialchars($event['event_type']); ?>
                            </span>

                            <h3>
                                <?php echo htmlspecialchars($event['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($event['description']); ?>
                            </p>

                            <p>
                                <?php echo htmlspecialchars($event['event_date']); ?>
                                <?php echo htmlspecialchars($event['event_time']); ?>
                            </p>
                        </div>

                        <?php if (!empty($event['rating'])) { ?>
                            <div class="stars">
                                <p>You left this event:</p>
                                <div>
                                    <?php for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $event['rating']) {
                                            echo '<span class="active">★</span>';
                                        } else {
                                            echo '<span>★</span>';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php } else { ?>
                            <a href="review_form.php?event_id=<?php echo $event['event_id']; ?>">
                                Leave Review
                            </a>
                        <?php } ?>
                    </div>
                    <?php
                }
            }

            if (!$hasPast) {
                echo "<p>You have no past events.</p>";
            }
            ?>
        </section>
    </main>
</body>

</html>