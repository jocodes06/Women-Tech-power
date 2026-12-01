<?php
session_start();
include_once("../config/database.php");
$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];
$mentee_id = $_GET["id"];

$query = "SELECT mt.mentee_id, us.first_name, us.last_name
from mentorships mt
inner join users us on us.id = mt.mentee_id
where mt.mentor_id = ? and mt.status='accepted' and mentee_id=?";

$stmt = $conn->prepare($query);
$stmt->execute([$user, $mentee_id]);
$mentee = $stmt->fetch(PDO::FETCH_ASSOC);
// add goa

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $goal = $_POST['goal'];
        $details = $_POST['details'];
        $addGoalQuery = 'insert into goals (mentor_id, mentee_id, goal,details) values(?,?,?,?)';
        $addGoalStmt = $conn->prepare($addGoalQuery);
        $addGoalStmt->execute([$user, $mentee_id, $goal, $details]);
        header("Location: mentee.php?id=" . $mentee_id);
        exit();
    } catch (PDOException $e) {
        $error = "Couln't add goal";
    }
}

// check and delete icons
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['goal_action'])) {
    $goal_id = $_POST['goal_id'];
    $action = $_POST['goal_action'];
    if ($action === 'complete') {
        $query = "UPDATE goals SET status = CASE
                      WHEN status = 'completed' THEN 'in_progress'
                      ELSE 'completed' END WHERE id = ? AND mentor_id = ? AND mentee_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$goal_id, $user, $mentee_id]);

    } elseif ($action === 'delete') {
        $query = "DELETE FROM goals
                  WHERE id = ?
                  AND mentor_id = ?
                  AND mentee_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$goal_id, $user, $mentee_id]);
    }
    header("Location: mentee.php?id=" . urlencode($mentee_id));
    exit();
}

// fetch goals
$goalsQuery = "select * from goals where
mentor_id=? and mentee_id=?";
$goalsQuery = $conn->prepare($goalsQuery);
$goalsQuery->execute([$user, $mentee_id]);
$goals = $goalsQuery->fetchAll(PDO::FETCH_ASSOC);

// progress 
$totalGoals = count($goals);
$completedGoals = 0;
foreach ($goals as $goal) {
    if ($goal['status'] === 'completed') {
        $completedGoals++;
    }
}
$progress = $totalGoals > 0 ? round(($completedGoals / $totalGoals) * 100): 0;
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
    <title>Mentee</title>
</head>
<body class="member">
    <?php
    include_once("../includes/mentor_header.php")
        ?>
    <main class="mentor-container">
        <nav>
            <a href="my_mentees.php">
                <i class="fa-solid fa-arrow-left-long"></i>
                <h3>Back to My Mentees</h3>
            </a>
        </nav>
        <section class="mentee-details">
            <div class="mentee-header">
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
        <form action="" method="post" class="add-goal-form">
            <h2>Set a goal for <?php echo htmlspecialchars($mentee['first_name']) ?></h2>
            <label for="goal">Goal<span id="required">*</span></label>
            <input type="text" placeholder="Write a Linkedin summary" name="goal" required>
            <label for="details">Details<span id="required">*</span></label>
            <textarea name="details" id="details" placeholder="What does success look like?" required
                rows="5"></textarea>
            <button type="submit">Set goal</button>
        </form>
        </section>
        </section>
    </main>
</body>

</html>