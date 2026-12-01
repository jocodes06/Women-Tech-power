<?php
include_once "config/database.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$database = new Database();
$db = $database->getConnection();

$role = $_POST['role'];
if (!in_array($role, ['member', 'mentor'])) {
    die("Invalid role");
}

$query = "INSERT INTO users(first_name, last_name, email,password,role)
values(?,?,?,?,?)";

$stmt = $db->prepare($query);
try{
$stmt-> execute([
       $_POST['firstname'],
        $_POST['lastname'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT),
        $role
]);
header("Location: log_in.php");
exit;
}catch(PDOException $e){
    $error = "This email already exists!";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/styles.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Goldman:wght@400;700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Kumbh+Sans:wght,YOPQ@100..900,300&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sora:wght@100..800&display=swap"
        rel="stylesheet">
    <title>Sign Up</title>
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
                <h1>Build your future in tech, together.</h1>
                <p>Join a community where women connect, learn, grow, and discover new opportunities in technology.</p>
            </section>
            <div>Over 2,000 members</div>
        </section>
        <section class="auth-form">
            <form id="register-form" method="POST" action="">
                <h2>Sign Up.</h2>
                <p>Join the community.</p>
                <input type="text" name="firstname" required placeholder="First Name">
                <input type="text" name="lastname" required placeholder="Last Name">
                <input type="email" name="email" required placeholder="Email">
                <input type="password" name="password" required placeholder="Password">
                <input type="password" name="repeat_password" required placeholder="Repeat Password">
                <p>How do you want to join?</p>
                <section class="roles">
                    <select name="role" required>
                        <option value="" disabled selected>Select your role</option>
                        <option value="member">Member</option>
                        <option value="mentor">Mentor</option>
                    </select>
                </section>
                <p id="form-error" class="error"><?php echo $error; ?></p>
                <button type="submit" class="sign-up-button">Register</button>
                <p>Already have an account? <a href="log_in.php">Log in here</a></p>
            </form>
        </section>
    </main>
    <script src="js/main.js"></script>
</body>
</html>