<?php
session_start();
include_once("../config/database.php");
$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];

$query = "SELECT first_name, last_name
          FROM users
          WHERE id = ?";

$stmt = $conn->prepare($query);
$stmt->execute([$user]);
$mentee = $stmt->fetch(PDO::FETCH_ASSOC);

$goalsQuery = "SELECT * FROM goals
               WHERE mentee_id = ?
               ORDER BY id DESC";

$goalsStmt = $conn->prepare($goalsQuery);
$goalsStmt->execute([$user]);
$goals = $goalsStmt->fetchAll(PDO::FETCH_ASSOC);

$totalGoals = count($goals);
$completedGoals = 0;

foreach ($goals as $goal) {
    if ($goal['status'] === 'completed') {
        $completedGoals++;
    }
}

$progress = $totalGoals > 0
    ? round(($completedGoals / $totalGoals) * 100)
    : 0;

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
    <title>My Progress</title>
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
      
        <section class="progress-details">
            <div class="progress-header">
                <div>
                    <span><?php echo substr($mentee['first_name'], 0, 1) ?></span>
                    <h3><?php echo htmlspecialchars($mentee['first_name']) ?>
                        <?php echo htmlspecialchars($mentee['last_name']) ?>
                    </h3>
                </div>
                <div class="goal-progress">
                    <div class="progress-info">
                        <span><?php echo $progress; ?>%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo $progress; ?>%;">
                        </div>
                    </div>
                    <p>
                        <?php echo $completedGoals; ?> out of
                        <?php echo $totalGoals; ?> goals completed
                    </p>
                </div>
            </div>
            <h3>Goals</h3>
            <hr>
            <?php foreach ($goals as $goal) { ?>
                <div class="goal <?php echo $goal['status'] === 'completed' ? 'completed' : 'in_progress'; ?>">
                    <form method="POST">
                        <input type="hidden" name="goal_id" value="<?php echo $goal['id']; ?>">

                        <button type="submit" name="goal_action" value="complete" class="goal-action">
                            <i class="fa-solid fa-check"></i>
                        </button>
                    </form>
                    <div>
                        <h4><?php echo htmlspecialchars($goal['goal']) ?></h4>
                        <p><?php echo htmlspecialchars($goal['details']) ?></p>
                    </div>
                    <form method="POST">

                        <input type="hidden" name="goal_id" value="<?php echo $goal['id']; ?>">

                        <button type="submit" name="goal_action" value="delete" class="goal-action delete">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>
            <?php } ?>
        </section>
    </main>
     <?php include_once("../includes/footer.php")?>

</body>

</html>