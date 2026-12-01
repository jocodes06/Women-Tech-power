<?php
session_start();

include_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

$location = $_GET['location'] ?? 'Any';
$experience = $_GET['experience'] ?? 'Any';
$jobType = $_GET['jobType'] ?? 'Any';
$skills = $_GET['skills'] ?? [];

$query = "
    SELECT jobs.*
    FROM jobs
    LEFT JOIN job_applications
        ON jobs.id = job_applications.job_id
        AND job_applications.user_id = ?
    WHERE job_applications.id IS NULL
";

$params = [$user_id];

if ($location != 'Any') {
    $query .= " AND jobs.location = ?";
    $params[] = $location;
}

if ($experience != 'Any') {
    $query .= " AND jobs.experience_level = ?";
    $params[] = $experience;
}

if ($jobType != 'Any') {
    $query .= " AND jobs.job_type = ?";
    $params[] = $jobType;
}

if (!empty($skills) && is_array($skills)) {
    foreach ($skills as $skill) {
        $query .= " AND EXISTS (
            SELECT 1 FROM job_requirements
            WHERE job_requirements.job_id = jobs.id
            AND job_requirements.requirement = ?
        )";
        $params[] = $skill;
    }
}

$stmt = $conn->prepare($query);
$stmt->execute($params);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$recommendedQuery = "
    SELECT DISTINCT jobs.*
    FROM jobs
    INNER JOIN job_requirements
        ON jobs.id = job_requirements.job_id
    INNER JOIN profile_skills
        ON job_requirements.requirement = profile_skills.skill
    WHERE profile_skills.user_id = ?

";

$stmt = $conn->prepare($recommendedQuery);
$stmt->execute([$user_id]);

$recommendedJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/WomenTechPower/css/shared/jobs.css">
    <link rel="stylesheet" href="/WomenTechPower/css/styles.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>Jobs</title>
</head>

<body class="member">
    <?php
    if ($user_role === "member") {
        include_once("../includes/member_header.php");
    } elseif ($user_role === "mentor") {
        include_once("../includes/mentor_header.php");
    }
    ?>
    <nav class="sub-header">
        <a href="/WomenTechPower/shared/jobs.php">Jobs</a>
        <a href="/WomenTechPower/shared/my_applications.php">My applications</a>
    </nav>
    <main class="jobs-container">
        <section class="jobs-search">
            <h2>Jobs</h2>
            <input type="text" name="search" id="search" placeholder="Search by title or company">
        </section>
        <section class="recommended">
            <h3>Recommended for you</h3>
            <p>Based on your skills and what you are looking for.</p>
            <?php if (!empty($recommendedJobs)): ?>
                <?php foreach ($recommendedJobs as $job): ?>
                    <?php
                    $reqStmt = $conn->prepare("
                SELECT requirement
                FROM job_requirements
                WHERE job_id = ?
            ");
                    $reqStmt->execute([$job['id']]);
                    $requirements = $reqStmt->fetchAll(PDO::FETCH_COLUMN);
                    ?>
                    <section class="job" id="recommended">
                        <span class="company-inital">
                            <?= htmlspecialchars(substr($job['company'], 0, 1)) ?>
                        </span>
                        <div>
                            <h3><?= htmlspecialchars($job['job_title']) ?></h3>
                            <p>
                                <?= htmlspecialchars($job['company']) ?>,
                                <?= htmlspecialchars($job['location']) ?>
                            </p>
                            <div class="job-info">
                                <span><?= htmlspecialchars($job['job_type']) ?></span>
                                <?php foreach ($requirements as $req): ?>
                                    <span><?= htmlspecialchars($req) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <a href="application.php?id=<?= $job['id'] ?>" class="apply-to-job">
                            Apply
                        </a>
                    </section>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No recommended jobs yet. Add skills to your profile to get recommendations!</p>
            <?php endif; ?>
        </section>
        <section class="jobs-section">
            <section class="job-filters">
                <form action="" method="get">
                    <h2>Filters</h2>
                    <h3>Location</h3>
                    <select name="location">
                        <option value="Any">Any</option>
                        <option value="Remote">Remote</option>
                        <option value="Hybrid">Hybrid</option>
                        <option value="Bucharest">Bucharest</option>
                        <option value="Cluj-Napoca">Cluj-Napoca</option>
                        <option value="Timisoara">Timișoara</option>
                        <option value="Iasi">Iași</option>
                        <option value="Brasov">Brașov</option>
                        <option value="Constanta">Constanța</option>
                        <option value="Oradea">Oradea</option>
                        <option value="Sibiu">Sibiu</option>
                        <option value="Craiova">Craiova</option>
                        <option value="Other">Other</option>
                    </select>
                    <h3>Experience level</h3>
                    <select name="experience">
                        <option>Any</option>
                        <option>Entry</option>
                        <option>Junior</option>
                        <option>Mid</option>
                        <option>Senior</option>
                    </select>
                    <h3>Job type</h3>
                    <select name="jobType">
                        <option value="Any">Any</option>
                        <option>Full-time</option>
                        <option>Part-time</option>
                        <option>Internship</option>
                        <option>Freelance</option>
                    </select>
                    <h3>Skills</h3>
                    <div class="skill-filters">
                        <label><input type="checkbox" name="skills[]" value="React"> React</label>
                        <label><input type="checkbox" name="skills[]" value="Python"> Python</label>
                        <label><input type="checkbox" name="skills[]" value="SQL"> SQL</label>
                        <label><input type="checkbox" name="skills[]" value="Java"> Java</label>
                        <label><input type="checkbox" name="skills[]" value="Php"> PHP</label>
                        <label><input type="checkbox" name="skills[]" value="C#"> C#</label>
                        <label><input type="checkbox" name="skills[]" value="HTML"> HTML</label>
                    </div>
                    <button class="apply-filter">Apply filters</button>
                    <a href="jobs.php" class="reset-filter">Reset</a>
                </form>
            </section>

            <section class="jobs">
                <div class="active-filters">
                    <strong>Active filters:</strong>
                    <?php if ($location != 'Any'): ?>
                        <span>
                            <?php echo htmlspecialchars($location); ?>
                        </span>
                    <?php endif; ?>

                    <?php if ($experience != 'Any'): ?>
                        <span>
                            <?php echo htmlspecialchars($experience); ?>
                        </span>
                    <?php endif; ?>

                    <?php if ($jobType != 'Any'): ?>
                        <span>
                            <?php echo htmlspecialchars($jobType); ?>
                        </span>
                    <?php endif; ?>

                    <?php foreach ($skills as $skill): ?>
                        <span>
                            <?php echo htmlspecialchars($skill); ?>
                        </span>
                    <?php endforeach; ?>

                    <?php if (
                        $location == 'Any' &&
                        $experience == 'Any' &&
                        $jobType == 'Any' &&
                        empty($skills)
                    ): ?>
                        <span>No filters selected</span>
                    <?php endif; ?>
                </div>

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
                            <h3><?php echo htmlspecialchars($job['job_title']); ?></h3>
                            <p>
                                <?php echo htmlspecialchars($job['company']); ?>
                                ,
                                <?php echo htmlspecialchars($job['location']); ?>
                            </p>
                            <div class="job-info">
                                <span><?php echo htmlspecialchars($job['job_type']); ?></span>
                                <?php foreach ($requirements as $req) { ?>
                                    <span><?php echo htmlspecialchars($req) ?></span>
                                <?php } ?>
                            </div>
                        </div>
                        <a href="application.php?id=<?php echo $job['id'] ?>" class="apply-to-job">Apply</a>
                    </section>
                <?php } ?>
            </section>
        </section>
    </main>
    <script src="../../js/main.js"></script>
            <?php include_once("../includes/footer.php")?>
</body>

</html>