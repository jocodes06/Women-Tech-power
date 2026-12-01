<?php
session_start();

include_once __DIR__ . '/../config/database.php';;

$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

$query = "
    SELECT jobs.* , job_applications.status AS application_status
    FROM jobs
    LEFT JOIN job_applications
        ON jobs.id = job_applications.job_id
        AND job_applications.user_id = ?
    WHERE job_applications.id IS not NULL
    ORDER BY jobs.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->execute([$user_id]);

$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/WomenTechPower/css/styles.css">
    <link rel="stylesheet" href="/WomenTechPower/css/shared/jobs.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>My application</title>
</head>

<body class="member">
     <?php
if ($user_role === "member") {
    include_once("../includes/member_header.php");
}elseif($user_role === "mentor") {
     include_once("../includes/mentor_header.php");
}
?>
    <nav class="sub-header">
        <a href="jobs.php">Jobs</a>
        <a href="my_applications.php">My applications</a>
    </nav>
    <main class="my-applications-container">
        <h2>My applications</h2>
        <section class="jobs">
            <?php foreach ($jobs as $job) {
                $reqQuery = "SELECT requirement FROM job_requirements WHERE job_id = ?";
                $reqStmt = $conn->prepare($reqQuery);
                $reqStmt->execute([$job['id']]);
                $requirements = $reqStmt->fetchAll(PDO::FETCH_COLUMN); ?>

                <section class="job">
                    <span class="company-inital">
                        <?php echo htmlspecialchars(substr($job['company'], 0, 1)); ?>
                    </span>
                    <div>
                        <h3>
                            <?php echo htmlspecialchars($job['job_title']); ?>
                        </h3>
                        <p>
                            <?php echo htmlspecialchars($job['company']); ?>
                            ,
                            <?php echo htmlspecialchars($job['location']); ?>
                        </p>
                        <div class="job-info">
                            <span>
                                <?php echo htmlspecialchars($job['job_type']); ?>
                            </span>
                            <?php foreach ($requirements as $req) { ?>
                                <span>
                                    <?php echo htmlspecialchars($req) ?>
                                </span>
                            <?php } ?>
                        </div>
                    </div>
                  <spa id="status"><?php echo htmlspecialchars($job['application_status']) ?></span>
                </section>
            <?php } ?>
        </section>
    </main>
     <?php include_once("../includes/footer.php")?>
</body>

</html>