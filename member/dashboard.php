<?php
session_start();

include_once("../config/database.php");

$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];


$stmt = $conn->prepare("
    SELECT first_name, last_name
    FROM users
    WHERE id = ?
");
$stmt->execute([$user]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

$firstName = $member['first_name'] ?? '';
$lastName = $member['last_name'] ?? '';


$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM mentorship_sessions
    WHERE mentee_id = ?
    AND session_date >= NOW()
");
$stmt->execute([$user]);
$upcomingSessions = $stmt->fetchColumn();


$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM connections
    WHERE (sender_id = ? OR receiver_id = ?)
    AND status = 'accepted'
");
$stmt->execute([$user, $user]);
$totalConnections = $stmt->fetchColumn();


$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM event_registrations
    WHERE user_id = ?
");
$stmt->execute([$user]);
$registeredEvents = $stmt->fetchColumn();

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM connections
    WHERE receiver_id = ?
    AND status = 'pending'
");
$stmt->execute([$user]);
$pendingRequests = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/shared/dashboard.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>Dashboard</title>
</head>
<body class="member">
    <?php
    include_once("../includes/member_header.php")
    ?>
    <main class="member-container">
        <h2>Welcome, <?= htmlspecialchars($firstName . ' ' . $lastName) ?>!</h2>
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Upcoming Sessions</h3>
                <p><?= (int)$upcomingSessions ?></p>
                <a href="sessions.php">See all →</a>
            </div>
            <div class="stat-card">
                <h3>My Connections</h3>
                <p><?= (int)$totalConnections ?></p>
                <a href="../shared/connections.php">See all →</a>
            </div>
            <div class="stat-card">
                <h3>Registered Events</h3>
                <p><?= (int)$registeredEvents ?></p>
                <a href="events.php">See all →</a>
            </div>
            <div class="stat-card">
                <h3>Pending Requests</h3>
                <p><?= (int)$pendingRequests ?></p>
                <a href="../shared/connections.php">See all →</a>
            </div>
        </div>
    </main>
        <?php include_once("../includes/footer.php")?>
</body>
</html>