
<?php
include_once "../config/database.php";

$error = "";
$success = "";

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = $_POST['title'];
    $type = $_POST['type'];
    $description = $_POST['description'];

    $content = null;
    $resource_url = null;
    $file_path = null;

    if ($type === 'article' || $type === 'tutorial') {
        $content = $_POST['content'] ?? '';
    }

    if ($type === 'video' || $type === 'podcast') {
        $resource_url = $_POST['resource_url'] ?? '';
    }

    if ($type === 'pdf' || $type === 'presentation') {
        if (!empty($_FILES['file']['name'])) {
            $upload_dir = "../uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0775, true);
            }

            $file_name = uniqid() . "_" . basename($_FILES['file']['name']);

            if (move_uploaded_file($_FILES['file']['tmp_name'], $upload_dir . $file_name)) {
                $file_path = "uploads/" . $file_name;
            }
        }
    }

    try {
        $query = "INSERT INTO resources
        (title, type, description, content, resource_url, file_path)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $db->prepare($query);
        $stmt->execute([
            $title, $type, $description,
            $content, $resource_url, $file_path
        ]);

        $success = "Resource added successfully!";

    } catch (PDOException $e) {
        $error = "Error adding resource.";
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
    <title>Admin</title>
</head>

<body>
    <?php include_once '../includes/admin_header.php'
        ?>
    <main class="admin-container">
        <h2>Add New Resource</h2>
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
        <form method="POST" class="admin-form" enctype="multipart/form-data">

            <div class="form-group">
                <label>Title <span id="required">*</span></label>
                <input type="text" name="title" placeholder="Resource title" required>
            </div>

            <div class="form-group">
                <label>Type <span id="required">*</span></label>
                <select required name="type" id="type">
                    <option value="">Select resource type</option>
                    <option value="article">Article</option>
                    <option value="tutorial">Tutorial</option>
                    <option value="video">Video</option>
                    <option value="podcast">Podcast</option>
                    <option value="pdf">PDF</option>
                    <option value="presentation">Presentation</option>
                </select>
            </div>

            <div class="form-group">
                <label>Description <span id="required">*</span></label>
                <textarea name="description" placeholder="Write a short description..." required></textarea>
            </div>

            <div class="form-group" id="content-group">
                <label>Content</label>
                <textarea name="content" placeholder="Write the article/tutorial content..."></textarea>
            </div>

            <div class="form-group" id="url-group">
                <label>Resource URL</label>
                <input type="url" name="resource_url" placeholder="https://example.com/resource">
            </div>

            <div class="form-group" id="file-group">
                <label>File</label>
                <input type="file" name="file">
            </div>

            <button type="submit" class="add-resource-btn">Add Resource</button>

        </form>

    </main>
    <script src="../js/main.js"></script>
</body>

</html>