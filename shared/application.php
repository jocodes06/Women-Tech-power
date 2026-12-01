<?php
session_start();
include_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

$job_id = $_GET['id'] ?? null;

$location = $_GET['location'] ?? '';
$experience = $_GET['experience'] ?? '';
$job_type = $_GET['job_type'] ?? '';
$skills = $_GET['skills'] ?? [];

$user_role = $_SESSION['role'];


$query = "SELECT DISTINCT j.*
          FROM jobs j
          WHERE 1=1";

$params = [];

if (!empty($location)) {
    $query .= " AND j.location = ?";
    $params[] = $location;
}

if (!empty($experience)) {
    $query .= " AND j.experience_level = ?";
    $params[] = $experience;
}

if (!empty($job_type)) {
    $query .= " AND j.job_type = ?";
    $params[] = $job_type;
}

if (!empty($skills) && is_array($skills)) {
    foreach ($skills as $skill) {
        $query .= " AND EXISTS (
            SELECT 1
            FROM job_requirements jr
            WHERE jr.job_id = j.id
            AND jr.requirement = ?
        )";

        $params[] = $skill;
    }
}

$stmt = $conn->prepare($query);
$stmt->execute($params);

$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);


$query = "select * from jobs where id = ?";
$stmt = $conn->prepare($query);
$stmt->execute([$job_id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

$reqQuery = "SELECT requirement FROM job_requirements WHERE job_id = ?";
$reqStmt = $conn->prepare($reqQuery);
$reqStmt->execute([$job['id']]);
$requirements = $reqStmt->fetchAll(PDO::FETCH_COLUMN);
$error = "";
$success = "";

try {
    if (isset($_POST['apply'])) {

        $cv_path = null;

        if (!empty($_FILES['cv']['name'])) {
            $fileName = uniqid() . ".pdf";
            $destination = __DIR__ . "/../../uploads/cvs/" . $fileName;
            move_uploaded_file($_FILES['cv']['tmp_name'], $destination);
            $cv_path = "uploads/cvs/" . $fileName;
        }

        $query = "INSERT INTO job_applications
              (job_id, user_id, cv_path, cover_letter)
              VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($query);
        $stmt->execute([
            $job_id,
            $_SESSION['user_id'],
            $cv_path,
            $_POST['cover_letter'] ?? null
        ]);

        $success = "Applied successfully!";
    }
} catch (PDOException $e) {
    $error = "Couldn't apply to this job.";
}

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
    <title>Application</title>
</head>

<body class="member">
    <?php
    if ($user_role === "member") {
        include_once("../includes/member_header.php");
    } elseif ($user_role === "mentor") {
        include_once("../includes/mentor_header.php");
    }
    ?>
    <main class="application-container">
        <nav>
            <a href="jobs.php">
                <i class="fa-solid fa-arrow-left-long"></i>
                <h3>Back to Jobs</h3>
            </a>
        </nav>

        <section class="job-application">
            <h2><?php echo htmlspecialchars($job['job_title']) ?></h2>
            <p><?php echo htmlspecialchars($job['company']) ?> ,
                <?php echo htmlspecialchars($job['location']) ?>
            </p>
            <div>
                <span><?php echo htmlspecialchars($job['job_type']) ?></span>
                <?php foreach ($requirements as $req) { ?>
                    <span><?php echo htmlspecialchars($req) ?></span>
                <?php } ?>
            </div>
            <p id="desc"><?php echo htmlspecialchars($job['description']) ?></p>
        </section>
        <form method="POST" enctype="multipart/form-data" class="application-form">
            <?php if ($success): ?>
                <p>
                    <?php echo htmlspecialchars($success); ?>
                </p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p>
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>
            <h2>Apply directly</h2>
            <p>You will apply using the professional information from your extended
                profile. You can optionally attach an updated CV or add a cover letter to strengthen
                your application.</p>
            <label for="cv">CV</label>
            <input type="file" id="cv" name="cv" accept=".pdf,application/pdf">
            <label for="cover_letter">Cover letter</label>
            <textarea id="cover_letter" name="cover_letter" rows="6"
                placeholder="Write your cover letter..."></textarea>
            <button type="submit" name="apply" class="submit-application">
                Send application
            </button>
        </form>
    </main>
</body>

</html>