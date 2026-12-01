<?php
session_start();
include_once("../config/database.php");

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Get event ID from URL
$event_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$event_id) {
    die("Invalid event ID.");
}

$database = new Database();
$conn = $database->getConnection();

// Fetch event
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$event_id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$event) {
    die("Event not found.");
}

$error = "";

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    try {
        $checkQuery = "SELECT id FROM event_registrations
                       WHERE user_id = ?
                       AND event_id = ?";

        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([$user, $event_id]);

        $registration = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($registration) {
            $error = "You are already registered for this event!";
        } else {
            $insertQuery = "INSERT INTO event_registrations
                            (user_id, event_id, attendance_status)
                            VALUES (?, ?, 'attending')";

            $insertStmt = $conn->prepare($insertQuery);
            $insertStmt->execute([$user, $event_id]);

            header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $event_id);
            exit();
        }

    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}

$checkQuery = "SELECT id FROM event_registrations
               WHERE user_id = ?
               AND event_id = ?
               LIMIT 1";

$checkStmt = $conn->prepare($checkQuery);
$checkStmt->execute([$user, $event_id]);
$alreadyRegistered = $checkStmt->fetch(PDO::FETCH_ASSOC) !== false;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/shared/events.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <title>Event Detail</title>
</head>

<body class="member">
    <?php
    if ($user_role === "member") {
        include_once("../includes/member_header.php");
    } elseif ($user_role === "mentor") {
        include_once("../includes/mentor_header.php");
    }
    ?>
    <main class="event-container">
        <nav>
            <a href="calendar.php">
                <i class="fa-solid fa-arrow-left-long"></i>
                <h3>Back to Calendar</h3>
            </a>
        </nav>
        <div class="event-card">
            <?php if ($error != '')
                echo $error ?>
                <span>
                <?php echo htmlspecialchars($event['event_type']); ?>
            </span>
            <h1>
                <?php echo htmlspecialchars($event['title']); ?>
            </h1>
            <p><?php echo htmlspecialchars($event['event_date']); ?> </p>
            <p><?php echo htmlspecialchars($event['description']); ?></p>
            <?php if ($alreadyRegistered): ?>

                <p class="registered-message">
                    <i class="fa-solid fa-circle-check"></i>
                    You are already registered for this event!
                </p>

            <?php else: ?>

                <form action="?id=<?php echo $event_id; ?>" method="POST">

                    <button type="submit" class="register-to-event-button">
                        Register
                    </button>

                </form>

            <?php endif; ?>
        </div>
    </main>
</body>
</html>