<?php
include_once "../config/database.php";

$error = "";
$success = "";

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $job_title = $_POST['job_title'];
    $company = $_POST['company'];
    $location = $_POST['location'];
    $job_type = $_POST['job_type'];
    $experience_level =$_POST['experience_level'];
    $description = $_POST['description'];
    $requirements = $_POST['requirements'] ?? [];

    $query = "INSERT INTO jobs
    (job_title, company, location, job_type, description, experience_level)
    VALUES (?, ?, ?, ?, ?,?)";
    try {
        $stmt = $db->prepare($query);
        $stmt->execute([
            $job_title,
            $company,
            $location,
            $job_type,
            $description,
            $experience_level
        ]);

        $job_id = $db->lastInsertId();

        $reqQuery = 'INSERT INTO job_requirements (job_id,requirement)
        value (?,?)';

        $reqStmt = $db->prepare($reqQuery);
        foreach ($requirements as $requirement) {
            $reqStmt->execute([
                $job_id,
                $requirement
            ]);
        }

        $success = "Job posted successfully!";

    } catch (PDOException $e) {
        $error = "Error posting job. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>Jobs</title>
</head>

<body>
    <?php include_once '../includes/admin_header.php'
        ?>
    <main class="admin-container">
        <h2>Add New Job</h2>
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
        <form method="POST" class="admin-form">
            <div class="form-group">
                <label>Job Title <span id="required">*</span></label>
                <input type="text" name="job_title" placeholder="Ex: Frontend Developer" required>
            </div>

            <div class="form-group">
                <label>Company <span id="required">*</span></label>
                <input type="text" name="company" placeholder="Company name" required>
            </div>

            <div class="form-group">
                <label>Location <span id="required">*</span></label>
                <input type="text" name="location" placeholder="Ex: Remote / Bucharest" required>
            </div>

            <div class="form-group">
                <label>Job Type <span id="required">*</span></label>
                <select name="job_type" required>
                    <option value="">Select job type</option>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                    <option value="Internship">Internship</option>
                    <option value="Remote">Remote</option>
                </select>
            </div>

            <div class="form-group">
                <label>Experience Level <span id="required">*</span></label>
                <select name="experience_level" required>
                        <option value="">Select experience level</option>
                        <option value="Entry" >Entry</option>
                        <option value="Junior">Junior</option>
                        <option value="Mid" >Mid</option>
                        <option value="Senior">Senior</option>
                </select>
            </div>

            

            <div class="form-group">
                <label>Description <span id="required">*</span></label>
                <textarea name="description" placeholder="Write job description..." required></textarea>
            </div>

            <div class="form-group">
                <label>Required skills <span id="required">*</span></label>
                <label><input type="checkbox" name="requirements[]" value="PHP"> PHP</label>
                <label><input type="checkbox" name="requirements[]" value="Python"> Python</label>
                <label><input type="checkbox" name="requirements[]" value="SQL"> SQL</label>
                <label><input type="checkbox" name="requirements[]" value="React"> React</label>
                <label><input type="checkbox" name="requirements[]" value="Java"> Java</label>
                <label><input type="checkbox" name="requirements[]" value="HTML"> HTML</label>
                <label><input type="checkbox" name="requirements[]" value="Next.js"> Next.js</label>
                <label><input type="checkbox" name="requirements[]" value="C#"> C#</label>
                <label><input type="checkbox" name="requirements[]" value="SQL"> SQL</label>
            </div>
            <button type="submit" class="add-job-btn">Add Job</button>
        </form>
    </main>
</body>

</html>