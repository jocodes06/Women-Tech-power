<?php
session_start();
include_once("../config/database.php");
$database = new Database();
$conn = $database->getConnection();
$user_role = $_SESSION['role'];

$query = "SELECT * FROM events WHERE event_date > CURDATE() ORDER BY created_at DESC";
$result = $conn->query($query);
$rows = $result->fetchAll(PDO::FETCH_ASSOC);

$events = [];
foreach ($rows as $row) {
    $events[] = [
        "title" => $row['title'],
        "start" => $row['event_date'],
        "url" => "event_detail.php?id=" . $row['id']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/shared/events.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <title>Calendar</title>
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
    <main class="member-container">
        <h2>Event Calendar</h2>
        <div id="calendar"></div>
    </main>
    <!-- biblioteca care deseneaza calendarul -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        const calendar = new FullCalendar.Calendar(document.getElementById("calendar"), {
            initialView: "dayGridMonth",
            events: <?php echo json_encode($events); ?>
        });
        calendar.render();
    </script>
    <?php include_once("../includes/footer.php") ?>
</body>
</html>