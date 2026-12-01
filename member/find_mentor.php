<?php
session_start();

$user = $_SESSION['user_id'];
include_once('../config/database.php');

$database = new Database();
$db = $database->getConnection();

$check = $db->prepare("
    SELECT mentorships.id, mentorships.status, mentorships.message,
           users.first_name, users.last_name,
           extended_profiles.professional_title
    FROM mentorships
    INNER JOIN users ON mentorships.mentor_id = users.id
    LEFT JOIN extended_profiles ON users.id = extended_profiles.user_id
    WHERE mentorships.mentee_id = ?
    ORDER BY mentorships.id DESC
    LIMIT 1
");
$check->execute([$user]);
$mentorRequest = $check->fetch(PDO::FETCH_ASSOC);

$query = "
   SELECT users.id AS mentor_user_id,
       users.first_name,
       users.last_name,
       users.role,
       extended_profiles.*,
        COUNT(DISTINCT mentor_skills.skill) AS matching_skills,
        ROUND(
            COUNT(DISTINCT mentor_skills.skill) * 100.0 /
            (
                SELECT COUNT(DISTINCT profile_skills.skill)
                FROM profile_skills
                WHERE profile_skills.user_id = :user_id
            ),
            2
        ) AS matching_percentage
    FROM users
    INNER JOIN profile_skills AS mentor_skills
        ON users.id = mentor_skills.user_id
    INNER JOIN profile_skills AS member_skills
        ON mentor_skills.skill = member_skills.skill
    INNER JOIN extended_profiles
    ON users.id = extended_profiles.user_id
    WHERE member_skills.user_id = :user_id
      AND users.role = 'mentor'
    GROUP BY users.id
    ORDER BY matching_percentage DESC
";

$stmt = $db->prepare($query);
$stmt->execute(['user_id' => $user]);
$mentors = $stmt->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cancel = $db->prepare("
        UPDATE mentorships
        SET status = 'declined'
        WHERE id = ? AND mentee_id = ?
    ");

    $cancel->execute([$mentorRequest['id'], $user]);

    header("Location: find_mentor.php");
    exit();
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
    <title>Find Mentor</title>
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
        <?php if (!$mentorRequest || $mentorRequest['status'] === "declined") { ?>
            <h2>Find a Mentor</h2>
            <p>You do not have a mentor yet. Pick one and send a request. Sorted by match with your skills and goals.</p>
            <section class="all-mentors">
                <?php foreach ($mentors as $mentor) {
                    $mentor_id = $mentor['mentor_user_id'];
                    $skills_query = "SELECT skill FROM profile_skills WHERE user_id = ?";
                    $skills_stmt = $db->prepare($skills_query);
                    $skills_stmt->execute([$mentor_id]);

                    $mentor_skills = $skills_stmt->fetchAll(PDO::FETCH_COLUMN); ?>
                    <div class="mentor">
                        <div class="mentor-info">
                            <span><?php echo substr($mentor['first_name'], 0, 1) ?></span>
                            <div>
                                <h3><?php echo htmlspecialchars($mentor['first_name']) ?>
                                    <?php echo htmlspecialchars($mentor['last_name']) ?>
                                </h3>
                                <p><?php echo htmlspecialchars($mentor['professional_title']) ?></p>
                            </div>
                            <div>
                                <h3>Matching</h3>
                                <span
                                    class="match-percent"><?php echo number_format($mentor['matching_percentage'], 0) ?>%</span>
                            </div>
                        </div>
                        <p>Expertise:
                            <?php foreach ($mentor_skills as $skill) { ?>
                                <?php echo htmlspecialchars($skill) ?>
                            <?php } ?>
                        </p>
                        <a href="request_mentorship.php?mentor_id=<?php echo $mentor['mentor_user_id']; ?>">
                            Request mentorship
                        </a>
                    </div>
                <?php } ?>
            </section>


        <?php } elseif ($mentorRequest['status'] === 'pending') { ?>
            <h2>Mentorship request</h2>
            <section class="pending-mentorship">
                <div class="pending-mentorship-info">
                    <span><?php echo substr($mentorRequest['first_name'], 0, 1) ?></span>
                    <div>
                        <h3><?php echo htmlspecialchars($mentorRequest['first_name']) ?>
                            <?php echo htmlspecialchars($mentorRequest['last_name']) ?>
                        </h3>
                        <p><?php echo htmlspecialchars($mentorRequest['professional_title']) ?></p>
                    </div>
                    <span><?php echo htmlspecialchars($mentorRequest['status']) ?></span>
                </div>
                <h3>Your message</h3>
                <p><?php echo htmlspecialchars($mentorRequest['message']) ?></p>
                <form action="" method="post">
                    <button>Cancel request</button>
                </form>

            </section>
        <?php } elseif ($mentorRequest['status'] === 'accepted') { ?>
            <h2>My mentor</h2>
            <section class="pending-mentorship">
                <div class="pending-mentorship-info">
                    <span><?php echo substr($mentorRequest['first_name'], 0, 1) ?></span>
                    <div>
                        <h3><?php echo htmlspecialchars($mentorRequest['first_name']) ?>
                            <?php echo htmlspecialchars($mentorRequest['last_name']) ?>
                        </h3>
                        <p><?php echo htmlspecialchars($mentorRequest['professional_title']) ?></p>
                    </div>
                    <a href="book_session.php?id=<?php echo $mentorRequest['id']; ?>">
                        Book a session
                    </a>
                </div>
            </section>
        <?php } ?>
    </main>
     <?php include_once("../includes/footer.php")?>
</body>

</html>