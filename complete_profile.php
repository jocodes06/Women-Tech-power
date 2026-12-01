<?php
session_start();
include_once("config/database.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $query = 'INSERT INTO extended_profiles (user_id, professional_title, company, location, career_status,
    experience, interest, bio, linkedin, github, portfolio)
    values(?,?,?,?,?,?,?,?,?,?,?)';
    $stmt = $db->prepare($query);

    try {
        $stmt->execute([
            $_SESSION['user_id'],
            $_POST['professional_title'],
            $_POST['company'] ?? null,
            $_POST['location'] ?? null,
            $_POST['role'],
            $_POST['experience'],
            $_POST['interest'],
            $_POST['bio'] ?? null,
            $_POST['linkedin'] ?? null,
            $_POST['github'] ?? null,
            $_POST['portfolio'] ?? null,
        ]);

        $skills = $_POST['skills'] ?? [];

        $skillQuery = "INSERT INTO profile_skills (user_id, skill)
                       VALUES (?, ?)";

        $skillStmt = $db->prepare($skillQuery);
        foreach ($skills as $skill) {
            $skillStmt->execute([
                $_SESSION['user_id'],
                $skill
            ]);
        }

        if($_SESSION['role']==="member"){
               header("Location:member/dashboard.php");
        }else if($_SESSION['role']==="mentor"){
               header("Location:mentor/dashboard.php");
        }else if($_SESSION['role']==="admin"){
               header("Location:admin/dashboard.php");
        }

    exit;

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/complete_profile.css">
    <title>Complete Profile</title>
</head>

<body class="complete-profile-main">

    <form method="POST" action="" class="complete-profile-form" id="profile-form">
        <h3>Build your professional identity<span>.</span></h3>
        <p class="form-description">
            Tell us a little about yourself so we can connect you with
            the right opportunities, mentors and community.
        </p>
        <h4>01 / Professional details</h4>
        <p class="step-description">
            Let's start with your current professional situation.
        </p>
        <div class="profile-photo">
            <div class="photo-placeholder">
                <span>AP</span>
            </div>
            <div>
                <p class="profile-name">Alexandra Popescu</p>
            </div>
        </div>

        <div class="form-group">
            <label for="professional-title">Professional title <span id="required">*</span></label>
            <input type="text" id="professional-title" placeholder="Junior Frontend Developer" name="professional_title"
                required>
        </div>

        <div class="form-group">
            <label for="company">Current company / University</label>
            <input type="text" id="company" placeholder="Where do you work or study?" name="company">
        </div>

        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" placeholder="City, Country" name="location">
        </div>

        <div class="form-group">
            <label for="role">What best describes you? <span id="required">*</span> </label>
            <select id="role" required name="role">
                <option value="" disabled selected>Select your current status</option>
                <option>Student</option>
                <option>Working professional</option>
                <option>Freelancer</option>
                <option>Career switcher</option>
                <option>Looking for my first opportunity</option>
            </select>
        </div>
        <h4>02 / Your tech journey</h4>

        <p class="step-description">
            Tell us about your experience and technical interests.
        </p>

        <div class="form-group">
            <label for="experience">Experience level <span id="required">*</span></label>
            <select id="experience" required name="experience">
                <option value="" disabled selected>Select your experience</option>
                <option>Beginner</option>
                <option>Intermediate</option>
                <option>Advanced</option>
                <option>Expert</option>
            </select>
        </div>

        <div class="form-group">
            <label for="field">Main area of interest <span id="required">*</span></label>
            <select id="field" required name="interest">
                <option value="" disabled selected>Select an area</option>
                <option>Software Development</option>
                <option>UI/UX Design</option>
                <option>Data Science & AI</option>
                <option>Cybersecurity</option>
                <option>Product Management</option>
                <option>Cloud & DevOps</option>
                <option>QA & Testing</option>
                <option>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Technical skills</label>
            <p class="field-hint">Select all that apply.</p>
            <div class="skills">
                <label class="skill-option"><input type="checkbox" name="skills[]" value="HTML"> HTML</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="CSS"> CSS</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="JavaScript">
                    JavaScript</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="React"> React</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="Python"> Python</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="Java"> Java</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="Figma"> Figma</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="SQL"> SQL</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="Git"> Git</label>
                <label class="skill-option"><input type="checkbox" name="skills[]" value="Node.js"> Node.js</label>
            </div>
        </div>
        <h4>03 / About You</h4>
        <p class="step-description">
            Tell us about you
        </p>
        </div>
        <div class="form-group">
            <label for="bio">About me</label>
            <textarea id="bio" rows="4" placeholder="Introduce yourself, your experience and your aspirations..."
                name="bio"></textarea>
        </div>
        <div class="form-group">
            <label for="linkedin">LinkedIn profile</label>
            <input type="url" id="linkedin" placeholder="https://linkedin.com/in/your-profile" name="linkedin">
        </div>
        <div class="form-group">
            <label for="github">GitHub profile</label>
            <input type="url" id="github" placeholder="https://github.com/your-username" name="github">
        </div>
        <div class="form-group">
            <label for="portfolio">Portfolio / Personal website</label>
            <input type="url" id="portfolio" placeholder="https://yourwebsite.com" name="portfolio">
        </div>
        <p class="form-note">You can always edit your profile later.</p>
        <p id="form-error" class="error"></p>
        <button type="submit" class="continue-to-dashboard-button">Continue</button>
    </form>
    <script src="js/main.js"></script>
</body>

</html>