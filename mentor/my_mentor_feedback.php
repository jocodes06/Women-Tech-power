<?php
session_start();

include_once("../config/database.php");

$database = new Database();
$conn = $database->getConnection();
$user = $_SESSION['user_id'] ?? null;

if (!$user) {
    header("Location: ../login.php");
    exit();
}
$query = "SELECT mr.rating,
                 mr.comment,
                 mr.mentee_id,
                 us.first_name,
                 us.last_name
          FROM mentorship_reviews mr
          INNER JOIN users us ON us.id = mr.mentee_id
          WHERE mr.mentor_id = ?
          ORDER BY mr.mentee_id DESC";

$stmt = $conn->prepare($query);
$stmt->execute([$user]);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// avg rating calc
$totalReviews = count($reviews);
$averageRating = 0;

if ($totalReviews > 0) {
    $ratingSum = 0;
    foreach ($reviews as $review) {
        $ratingSum += $review['rating'];
    }
    $averageRating = round($ratingSum / $totalReviews, 1);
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
    <title>Feedback</title>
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
        <h2>Feedback</h2>
        <section class="your-rating">
            <h3>Your overall rating</h3>
            <div class="average-rating">
                <h2><?php echo $averageRating; ?> / 5</h2>
                <div class="stars">
                    <?php for ($i = 1; $i <= 5; $i++) { ?>
                        <span class="<?php echo $i <= round($averageRating) ? 'active' : ''; ?>">★</span>
                    <?php } ?>
                </div>
                <p>
                    Based on <?php echo $totalReviews; ?>
                    <?php echo $totalReviews === 1 ? 'review' : 'reviews'; ?>
                </p>
            </div>
        </section>
        <section class="feedback-you-recived">
            <h3>Feedback from your mentees</h3>
            <?php if (!empty($reviews)) { ?>
                <?php foreach ($reviews as $review) { ?>
                    <div class="feedback-card">
                        <h4>
                            <?php
                            echo htmlspecialchars(
                                $review['first_name'] . ' ' . $review['last_name']
                            );
                            ?>
                        </h4>
                        <div class="stars">
                            <?php for ($i = 1; $i <= 5; $i++) { ?>
                                <span class="<?php echo $i <= $review['rating'] ? 'active' : ''; ?>">★</span>
                            <?php } ?>
                        </div>
                        <p>
                            <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                        </p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>You haven't received any feedback yet.</p>
            <?php } ?>
        </section>
    </main>
    <?php include_once("../includes/footer.php") ?>
</body>

</html>