<?php
session_start();

$user_role = $_SESSION['role'];


include_once('../config/database.php');
$database = new Database();
$conn = $database->getConnection();
$query = "SELECT * FROM resources ORDER BY created_at DESC";
$result = $conn->query($query);
$resources = $result->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/shared/resources.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <title>Resources</title>
</head>

<body class="member">
    <?php
if ($user_role === "member") {
    include_once("../includes/member_header.php");
}elseif($user_role === "mentor") {
     include_once("../includes/mentor_header.php");
}
?>
    <main class="resource-container">
        <h2>Resource Hub</h2>
        <div class="resource-filtering">
            <input type="text" placeholder="Search articles, videos, podcasts" id="resource-search">
            <div class="resource-filters">
                <button class="resource-filter-button active-resource-filter" value="All">All</button>
                <button class="resource-filter-button " value="article">Articles</button>
                <button class="resource-filter-button " value="tutorial">Tutorials</button>
                <button class="resource-filter-button " value="video">Videos</button>
                <button class="resource-filter-button " value="podcast">Podcasts</button>
                <button class="resource-filter-button" value="downloads">Downloads</button>
            </div>
        </div>
        <div class="resources-list">
            <?php foreach ($resources as $resource) { ?>
                <div class="resource-card" data-type="<?php echo htmlspecialchars($resource['type']); ?>">
                    <h3><?php echo htmlspecialchars($resource['title']); ?></h3>
                    <p><?php echo htmlspecialchars($resource['description']); ?></p>
                    <span><?php echo ucfirst($resource['type']); ?></span>

                    <?php if (!empty($resource['content'])) { ?>
                        <div>
                            <?php echo nl2br(htmlspecialchars($resource['content'])); ?>
                        </div>
                    <?php } ?>

                    <?php if (!empty($resource['resource_url'])) { ?>
                        <a href="<?php echo htmlspecialchars($resource['resource_url']); ?>" target="_blank">
                            View Resource
                        </a>
                    <?php } ?>

                    <?php if (!empty($resource['file_path'])) { ?>
                        <a href="<?php echo htmlspecialchars($resource['file_path']); ?>" download>
                            Download File
                        </a>
                    <?php } ?>
                </div>
            <?php } ?>

            <p id="no-resources" style="display: none;">Nothing found.</p>
        </div>
    </main>
    <script src="../js/main.js"></script>
    <?php include_once("../includes/footer.php")?>
</body>

</html>