<?php
session_start();
include_once("../config/database.php");
$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        $event_id = $_GET['event_id'] ?? null;

        $rating = $_POST['rating'];
        $recommend = $_POST['recommend'];
        $review = $_POST['review'];

        $query = "INSERT INTO event_reviews (user_id, event_id,rating,recommend,review)
    values(?,?,?,?,?)";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            $user,
            $event_id,
            $rating,
            $recommend,
            $review
        ]);

        header("Location:my_events.php");

    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/events.css">
    <link rel="stylesheet" href="../css/shared.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>Review</title>
</head>

<body class="member">
      <?php
if ($user_role === "member") {
    include_once("../includes/member_header.php");
}elseif($user_role === "mentor") {
     include_once("../includes/mentor_header.php");
}
?>
    <main class="event-container">
        <nav>
            <a href="my_events.php">
                <i class="fa-solid fa-arrow-left-long"></i>
                <h3>Back to My Events</h3>
            </a>
        </nav>
        <form action="" method="post" class="leave-review">
            <?php if ($error != '')
                echo ($error) ?>
                <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event_id ?? ''); ?>">
            <label>Your rating</label>
            <div class="stars" id="stars">
                <span data-value="1">★</span>
                <span data-value="2">★</span>
                <span data-value="3">★</span>
                <span data-value="4">★</span>
                <span data-value="5">★</span>
            </div>
            
            <label>Would you recommend this event?<span id="required">*</span></label>
            <select name="recommend" required>
                <option value="">Choose an answer</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
            <label for="review">Your review<span id="required">*</span></label>
            <textarea name="review" id="review" placeholder="Share your experience with this event..." rows="5"
                required></textarea>
            <button type="submit" class="submit-review">Submit review</button>
        </form>
    </main>
    <script src="../js/main.js"></script>
</body>

</html>