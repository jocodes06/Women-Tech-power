<?php
session_start();
include_once("../config/database.php");
$database = new Database();
$conn = $database->getConnection();

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = $_SESSION['user_id'];
    $mentor_id = $_GET['id'];
    $session_date = $_POST['session_date'];
    $session_time = $_POST['session_time'];
    $session_type = $_POST['session_type'];
    $session_desc = $_POST['session_desc'];
    try {

        $query = "INSERT INTO mentorship_sessions
        (mentor_id, mentee_id, session_date, session_time,
        session_type, session_description)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);

        $stmt->execute([
            $mentor_id,
            $user,
            $session_date,
            $session_time,
            $session_type,
            $session_desc
        ]);

        $success = "Session booked successfully!";

    } catch (PDOException $e) {
        $error = "Couldn't book this session";
        $error = $e->getMessage();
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
    <title>Book Session</title>
</head>

<body class="member">
    <?php
    include_once("../includes/member_header.php")
        ?>
    <main class="member-container">
        <nav class="book-session-nav">
            <a href="find_mentor.php">
                <i class="fa-solid fa-arrow-left-long"></i>
                <h3>Back to finding mentors</h3>
            </a>
        </nav>
        <form action="" method="POST" class="book-session-form"  id="mentorship-form">
            <?php if ($success != '') {
                echo htmlspecialchars($success);
            } elseif ($error != '') {
                echo htmlspecialchars($error);
            } ?>
            <h2>Request a mentorship session</h2>
            <label for="date">Preferred date<span id="required">*</span></label>
            <input type="date" id="date" name="session_date" required>
            <label for="time">Preferred time<span id="required">*</span></label>
            <input type="time" id="time" name="session_time" required>
            <label>Session type<span id="required">*</span></label>
            <select name="session_type" id="" required>
                <option value="">Select a session type</option>
                <option value="online">Online</option>
                <option value="person">In person</option>
            </select>
            <label for="message">Topic<span id="required">*</span></label>
            <textarea id="message" name="session_desc" placeholder="Send mentorship request" rows="4" required></textarea>
            <button type="submit">Send Request</button>
        </form>
    </main>
    <script src="../js/main.js"></script>
</body>
</html>