<?php
include_once "../config/database.php";

$error = "";
$success = "";

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $event_title = $_POST['event_title'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $event_type = $_POST['event_type'];
    $location = $_POST['location'];
    $capacity = $_POST['capacity'] ?: null;

    $query = "INSERT INTO events
    (title, description, event_date, event_time, event_type, location, capacity)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    try {
        $stmt = $db->prepare($query);

        $stmt->execute([
            $event_title,
            $description,
            $event_date,
            $event_time,
            $event_type,
            $location,
            $capacity
        ]);

        $success = "Event added successfully!";

    } catch (PDOException $e) {
        $error = "Error adding event.";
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
    <title>Resources</title>
</head>

<body>
    <?php include_once '../includes/admin_header.php'
        ?>
    <main class="admin-container">
        <h2>Add New Event</h2>
        <?php if ($success): ?>
            <p><?php echo htmlspecialchars($success); ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST" class="admin-form">
            <div class="form-group">
                <label>Event Title <span id="required">*</span></label>
                <input type="text" name="event_title" placeholder="Ex: Women in Tech Conference" required>
            </div>
            <div class="form-group">
                <label>Event Description <span id="required">*</span></label>
                <textarea name="description" placeholder="Write event description..." required></textarea>
            </div>
            <div class="form-group">
                <label>Event Date <span id="required">*</span></label>
                <input type="date" name="event_date" required>
            </div>
            <div class="form-group">
                <label>Event Time <span id="required">*</span></label>
                <input type="time" name="event_time" required>
            </div>
            <div class="form-group">
                <label>Event Type <span id="required">*</span></label>
                <select name="event_type" required>
                    <option value="">Select event type</option>
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                </select>
            </div>
            <div class="form-group">
                <label>Location / Meeting Link</label>
                <input type="text" name="location" placeholder="Ex: Bucharest / https://zoom.us/...">
            </div>
            <div class="form-group">
                <label>Event Capacity</label>
                <input type="number" name="capacity" min="1" placeholder="Maximum participants">
            </div>
            <button type="submit" class="add-event-btn">Add Event</button>
        </form>
    </main>
</body>

</html>