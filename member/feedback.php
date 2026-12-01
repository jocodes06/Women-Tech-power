<?php
session_start();

include_once("../config/database.php");

$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];

$error = "";
$query = "SELECT mt.id AS mentorship_id,mt.mentor_id,us.first_name,us.last_name
          FROM mentorships mt
          INNER JOIN users us ON us.id = mt.mentor_id
          WHERE mt.mentee_id = ?
          AND mt.status = 'accepted'
          LIMIT 1";

$stmt = $conn->prepare($query);
$stmt->execute([$user]);
$mentor = $stmt->fetch(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $comment = trim($_POST['feedback'] ?? '');

    if (!$mentor) {
        $error = "You don't have an accepted mentor yet.";
    } elseif (!$rating || $rating < 1 || $rating > 5 || empty($comment)) {
        $error = "Please select a rating and write your feedback.";
    } else {
        $checkQuery = "SELECT COUNT(*)
                       FROM mentorship_reviews
                       WHERE mentorship_id = ?
                       AND mentee_id = ?";

        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->execute([
            $mentor['mentorship_id'],
            $user
        ]);
        if ($checkStmt->fetchColumn() > 0) {
            $error = "You have already submitted feedback for your mentor.";
        } else {
            $insertQuery = "INSERT INTO mentorship_reviews
                            (mentor_id, mentee_id, mentorship_id, comment, rating)
                            VALUES (?, ?, ?, ?, ?)";

            $insertStmt = $conn->prepare($insertQuery);

            $insertStmt->execute([
                $mentor['mentor_id'],
                $user,
                $mentor['mentorship_id'],
                $comment,
                $rating
            ]);

            header("Location:feedback.php");
            exit();
        }
    }

    // review
    $review = null;
    if ($mentor) {
        $reviewQuery = "SELECT rating, comment
                    FROM mentorship_reviews
                    WHERE mentorship_id = ?
                    AND mentee_id = ?";

        $reviewStmt = $conn->prepare($reviewQuery);
        $reviewStmt->execute([
            $mentor['mentorship_id'],
            $user
        ]);

        $review = $reviewStmt->fetch(PDO::FETCH_ASSOC);
    }
    $hasReviewed = $review !== false && $review !== null;

}
$review = null;

if ($mentor) {
    $query = "SELECT rating, comment
              FROM mentorship_reviews
              WHERE mentorship_id = ? AND mentee_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->execute([
        $mentor['mentorship_id'],
        $user
    ]);

    $review = $stmt->fetch(PDO::FETCH_ASSOC);
}

$hasReviewed = !empty($review);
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
    <title>Feedback</title>
</head>

<body class="member">
    <?php
    include_once("../includes/member_header.php")
        ?>
    <nav class="sub-header">
        <a href="/WomenTechPower/member/find_mentor.php">Find Mentor</a>
        <a href="/WomenTechPower/member/my_sessions.php">My Sessions</a>
        <a href="/WomenTechPower/member/my_progress.php">My Progress</a>
        <a href="/WomenTechPower/member/feedback.php">Feedback</a>
    </nav>
    <main class="member-container">
        <section class="rate-your-mentor">

            <h3>Rate your mentor</h3>

            <?php if ($error != "") { ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php } ?>

            <?php if ($mentor): ?>
                <p> <?php
                echo htmlspecialchars(
                    $mentor['first_name'] . ' ' . $mentor['last_name']
                );
                ?>
                </p>
                <?php if (!$hasReviewed): ?>
                    <form action="" method="POST">
                        <h3>Your rating</h3>
                        <div class="stars" id="stars">
                            <span data-value="1">★</span>
                            <span data-value="2">★</span>
                            <span data-value="3">★</span>
                            <span data-value="4">★</span>
                            <span data-value="5">★</span>
                        </div>
                        <input type="hidden" name="rating" id="rating" required>
                        <label for="feedback">
                            Your feedback<span id="required">*</span>
                        </label>
                        <textarea name="feedback" id="feedback" rows="8" required
                            placeholder="How has this mentorship helped you?"><?php echo htmlspecialchars($_POST['feedback'] ?? ''); ?></textarea>
                        <button type="submit">Submit rating</button>
                    </form>
                <?php else: ?>
                    <div class="submitted-review">
                        <h3>Your submitted review</h3>
                        <div class="stars">
                            <?php for ($i = 1; $i <= 5; $i++) { ?>
                                <span class="<?php echo $i <= $review['rating'] ? 'active' : ''; ?>">★</span>
                            <?php } ?>
                        </div>
                        <p>
                            <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p>You don't have an accepted mentor yet.</p>
            <?php endif; ?>
        </section>
        <script src="../js/main.js"></script>
    </main>
    <?php include_once("../includes/footer.php") ?>
</body>

</html>