<?php
include_once "config/database.php";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    $query = "select * from users where email = ?";
    $stmt = $db->prepare($query);

    try {
        $stmt->execute([$_POST['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($_POST['password'], $user['password'])) {
            session_start();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            $checkQuery = "SELECT user_id from extended_profiles where user_id = ?";
            $checkstmt = $db->prepare($checkQuery);
            $checkstmt->execute([$user['id']]);

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } elseif ($checkstmt->fetch()) {
                if ($user['role'] === 'member') {
                    header("Location: member/dashboard.php");
                } elseif ($user['role'] === 'mentor') {
                    header("Location: mentor/dashboard.php");
                }
            } else {
                header("Location: complete_profile.php");
            }

            exit;
        }

    } catch (PDOException $e) {
        $error = "This email isn't registered";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/styles.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
</head>

<body>

    <main class="auth-main">
        <section class="auth-info">
            <nav class="auth-nav">
                <a href="index.php">
                    <h2>Women<span>Tech</span>Power</h2>
                </a>
            </nav>
            <section>
                <h1>A space for women who build technology.</h1>
                <p>Resources, events, mentorship, and job opportunities in one community.</p>
            </section>
            <div>Over 2,000 members</div>
        </section>
        <section class="auth-form">
            <form method="post" action="" id="log-in-form">
                <h2>Log in</h2>
                <p>Welcome back.</p>
                <input type="email" name="email" required placeholder="Email">
                <input type="password" name="password" required placeholder="Password">
                <p id="form-error" class="error"><?php echo $error ?></p>
                <button type="submit" class="log-in-button">Log in</button>
                <p>Don't have an account? <a href="sign_up.php">Register here</a></p>
            </form>
        </section>
    </main>
    <script src="js/script.js"></script>
</body>

</html>