<?php
session_start();
include_once("../config/database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

$user = $_SESSION['user_id'];
$user_role = $_SESSION['role'];


$stmt = $db->prepare("
    SELECT first_name, last_name
    FROM users
    WHERE id = ?
");
$stmt->execute([$user]);
$userInfo = $stmt->fetch(PDO::FETCH_ASSOC);


$stmt = $db->prepare("
    SELECT *
    FROM extended_profiles
    WHERE user_id = ?
");
$stmt->execute([$user]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];


$stmt = $db->prepare("
    SELECT skill
    FROM profile_skills
    WHERE user_id = ?
");
$stmt->execute([$user]);
$selectedSkills = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Available skills
$allSkills = [
    "HTML",
    "CSS",
    "JavaScript",
    "React",
    "Python",
    "Java",
    "Figma",
    "SQL",
    "Git",
    "Node.js"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        $db->beginTransaction();

        // Check whether the profile already exists
        $stmt = $db->prepare("
            SELECT user_id
            FROM extended_profiles
            WHERE user_id = ?
        ");
        $stmt->execute([$user]);

        $profileExists = $stmt->fetchColumn();

        if ($profileExists) {

            // Update existing profile
            $query = "
                UPDATE extended_profiles
                SET professional_title = ?,
                    company = ?,
                    location = ?,
                    career_status = ?,
                    experience = ?,
                    interest = ?,
                    bio = ?,
                    linkedin = ?,
                    github = ?,
                    portfolio = ?
                WHERE user_id = ?
            ";

            $stmt = $db->prepare($query);
            $stmt->execute([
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
                $user
            ]);

        } else {

            // Create profile if one does not exist
            $query = "
                INSERT INTO extended_profiles
                (user_id, professional_title, company, location,
                 career_status, experience, interest, bio,
                 linkedin, github, portfolio)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ";

            $stmt = $db->prepare($query);
            $stmt->execute([
                $user,
                $_POST['professional_title'],
                $_POST['company'] ?? null,
                $_POST['location'] ?? null,
                $_POST['role'],
                $_POST['experience'],
                $_POST['interest'],
                $_POST['bio'] ?? null,
                $_POST['linkedin'] ?? null,
                $_POST['github'] ?? null,
                $_POST['portfolio'] ?? null
            ]);
        }

        // Replace the user's skills with the submitted selection
        $stmt = $db->prepare("
            DELETE FROM profile_skills
            WHERE user_id = ?
        ");
        $stmt->execute([$user]);

        $skills = $_POST['skills'] ?? [];

        $skillStmt = $db->prepare("
            INSERT INTO profile_skills (user_id, skill)
            VALUES (?, ?)
        ");

        foreach ($skills as $skill) {
            if (in_array($skill, $allSkills, true)) {
                $skillStmt->execute([$user, $skill]);
            }
        }

        $db->commit();


        if ($_SESSION['role'] === "member") {
            header("Location: ../member/dashboard.php");
        } elseif ($_SESSION['role'] === "mentor") {
            header("Location: ../mentor/dashboard.php");
        } elseif ($_SESSION['role'] === "admin") {
            header("Location: ../admin/dashboard.php");
        }

        exit;

    } catch (PDOException $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }

        echo "Error: " . $e->getMessage();
    }
}

// Helper for safely displaying existing values
function oldValue($field, $profile)
{
    return htmlspecialchars($profile[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

$firstName = $userInfo['first_name'] ?? '';
$lastName = $userInfo['last_name'] ?? '';
$initials = strtoupper(
    substr($firstName, 0, 1) . substr($lastName, 0, 1)
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/complete_profile.css">
    <title>Edit Profile</title>
</head>

<body class="member">
    <?php
    if ($user_role === "member") {
        include_once("../includes/member_header.php");
    } elseif ($user_role === "mentor") {
        include_once("../includes/mentor_header.php");
    }
    ?>
    <main class="container">
        <form method="POST" action="" class="complete-profile-form" id="profile-form">

            <h3>Edit your professional identity<span>.</span></h3>

            <p class="form-description">
                Update your information and keep your professional profile up to date.
            </p>

            <h4>01 / Professional details</h4>

            <p class="step-description">
                Update your current professional situation.
            </p>

            <div class="profile-photo">
                <div class="photo-placeholder">
                    <span><?= htmlspecialchars($initials) ?></span>
                </div>

                <div>
                    <p class="profile-name">
                        <?= htmlspecialchars($firstName . ' ' . $lastName) ?>
                    </p>
                </div>
            </div>

            <div class="form-group">
                <label for="professional-title">Professional title <span id="required">*</span></label>
                <input type="text" id="professional-title" name="professional_title"
                    value="<?= oldValue('professional_title', $profile) ?>" placeholder="Junior Frontend Developer"
                    required>
            </div>

            <div class="form-group">
                <label for="company">Current company / University</label>
                <input type="text" id="company" name="company" value="<?= oldValue('company', $profile) ?>"
                    placeholder="Where do you work or study?">
            </div>

            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" value="<?= oldValue('location', $profile) ?>"
                    placeholder="City, Country">
            </div>

            <div class="form-group">
                <label for="role">What best describes you? <span id="required">*</span></label>
                <select id="role" name="role" required>
                    <option value="" disabled <?= empty($profile['career_status']) ? 'selected' : '' ?>>
                        Select your current status
                    </option>

                    <?php
                    $statuses = [
                        "Student",
                        "Working professional",
                        "Freelancer",
                        "Career switcher",
                        "Looking for my first opportunity"
                    ];

                    foreach ($statuses as $status):
                        ?>
                        <option value="<?= htmlspecialchars($status) ?>" <?= ($profile['career_status'] ?? '') === $status ? 'selected' : '' ?>>
                            <?= htmlspecialchars($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <h4>02 / Your tech journey</h4>

            <p class="step-description">
                Update your experience and technical interests.
            </p>

            <div class="form-group">
                <label for="experience">Experience level <span id="required">*</span></label>
                <select id="experience" name="experience" required>
                    <option value="" disabled <?= empty($profile['experience']) ? 'selected' : '' ?>>
                        Select your experience
                    </option>

                    <?php foreach (["Beginner", "Intermediate", "Advanced", "Expert"] as $level): ?>
                        <option value="<?= $level ?>" <?= ($profile['experience'] ?? '') === $level ? 'selected' : '' ?>>
                            <?= $level ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="field">Main area of interest <span id="required">*</span></label>
                <select id="field" name="interest" required>
                    <option value="" disabled <?= empty($profile['interest']) ? 'selected' : '' ?>>
                        Select an area
                    </option>

                    <?php
                    $interests = [
                        "Software Development",
                        "UI/UX Design",
                        "Data Science & AI",
                        "Cybersecurity",
                        "Product Management",
                        "Cloud & DevOps",
                        "QA & Testing",
                        "Other"
                    ];

                    foreach ($interests as $interest):
                        ?>
                        <option value="<?= htmlspecialchars($interest) ?>" <?= ($profile['interest'] ?? '') === $interest ? 'selected' : '' ?>>
                            <?= htmlspecialchars($interest) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Technical skills</label>
                <p class="field-hint">Select all that apply.</p>

                <div class="skills">
                    <?php foreach ($allSkills as $skill): ?>
                        <label class="skill-option">
                            <input type="checkbox" name="skills[]" value="<?= htmlspecialchars($skill) ?>"
                                <?= in_array($skill, $selectedSkills, true) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($skill) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <h4>03 / About You</h4>

            <p class="step-description">
                Tell the community more about yourself.
            </p>

            <div class="form-group">
                <label for="bio">About me</label>
                <textarea id="bio" rows="4" name="bio"
                    placeholder="Introduce yourself, your experience and your aspirations..."><?= oldValue('bio', $profile) ?></textarea>
            </div>

            <div class="form-group">
                <label for="linkedin">LinkedIn profile</label>
                <input type="url" id="linkedin" name="linkedin" value="<?= oldValue('linkedin', $profile) ?>"
                    placeholder="https://linkedin.com/in/your-profile">
            </div>

            <div class="form-group">
                <label for="github">GitHub profile</label>
                <input type="url" id="github" name="github" value="<?= oldValue('github', $profile) ?>"
                    placeholder="https://github.com/your-username">
            </div>

            <div class="form-group">
                <label for="portfolio">Portfolio / Personal website</label>
                <input type="url" id="portfolio" name="portfolio" value="<?= oldValue('portfolio', $profile) ?>"
                    placeholder="https://yourwebsite.com">
            </div>

            <p class="form-note">You can update your profile whenever you want.</p>

            <button type="submit" class="continue-to-dashboard-button">
                Save Changes
            </button>

        </form>
    </main>

</body>

</html>