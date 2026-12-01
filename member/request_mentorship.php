<?php 
session_start();
include_once("../config/database.php");

$database = new Database();
$conn = $database->getConnection();
$user = $_SESSION['user_id'];

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $message=$_POST['message'];
        $mentor_id = $_GET['mentor_id'];
        $requestQuery = 'INSERT Into mentorships (mentor_id, mentee_id,message)
values (?,?,?) ';
        $requestStmt = $conn->prepare($requestQuery);
        $requestStmt->execute([
            $mentor_id,
            $user,
            $message
        ]);

        header("Location:find_mentor.php");
        exit();

    } catch (PDOException $e) {
        $error = "Couln't send request to mentor!";
    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/member/mentorship.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>Request Mentorship</title>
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
        <form action="" method="POST" class="book-mentorship-form">
            <?php if ($error != '') {
                echo htmlspecialchars($error);
            } ?>
            <h2>Request mentorship <?php ?></h2>
            <label for="message">What would you like help with?<span id="required">*</span></label>
            <textarea id="message" name="message" placeholder="Send mentorship request" rows="8" required>
            </textarea>
            <form action="" method="POST">
            <input type="hidden" name="" id="">
            <button type="submit">Send Mentorship Request</button>
            </form>
        </form>
    </main>
</body>

</html>