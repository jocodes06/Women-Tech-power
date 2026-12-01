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
$mentor = $stmt->fetch(PDO::FETCH_ASSOC);

$firstName = $mentor['first_name'] ?? '';
$lastName = $mentor['last_name'] ?? '';

$stmt = $conn->prepare("
    SELECT COUNT(DISTINCT mentee_id)
    FROM mentorships
    WHERE mentor_id = ?
");
$stmt->execute([$user]);
$totalMentees = $stmt->fetchColumn();

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM mentorship_sessions
    WHERE mentor_id = ?
    AND session_date >= NOW()
");
$stmt->execute([$user]);
$upcomingSessions = $stmt->fetchColumn();

$stmt = $conn->prepare("
    SELECT AVG(rating)
    FROM mentorship_reviews
    WHERE mentor_id = ?
");
$stmt->execute([$user]);
$averageRating = $stmt->fetchColumn();

$averageRating = $averageRating !== false && $averageRating !== null
    ? number_format((float) $averageRating, 1)
    : 'N/A';

$stmt = $conn->prepare("
    SELECT COUNT(*)
    FROM connections
    WHERE (sender_id = ? OR receiver_id = ?)
    AND status = 'accepted'
");

$stmt->execute([$user, $user]);
$totalConnections = $stmt->fetchColumn();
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
    include_once("../includes/mentor_header.php") ?>
    <main class="mentor-container">
        <h2>
            Welcome, <?= htmlspecialchars($firstName . ' ' . $lastName) ?>!
        </h2>
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Mentees</h3>
                <p><?= $totalMentees ?></p>
                <a href="my_mentees.php" class="stat-link">See all →</a>
            </div>
            <div class="stat-card">
                <h3>Upcoming Sessions</h3>
                <p><?= $upcomingSessions ?></p>
                <a href="session_requests.php" class="stat-link">See all →</a>
            </div>
            <div class="stat-card">
                <h3>My Rating</h3>
                <p><?= $averageRating ?></p>
                <a href="my_mentor_feedback.php" class="stat-link">See all →</a>
            </div>
            <div class="stat-card">
                <h3>Total Connections</h3>
                <p><?= $totalConnections ?></p>
                <a href="../shared/connections.php" class="stat-link">See all →</a>
            </div>
        </div>
        </div>
    </main>
    <?php include_once("../includes/footer.php") ?>
</body>

</html>