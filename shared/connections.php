<?php
session_start();

include_once("../config/database.php");

$database = new Database();
$conn = $database->getConnection();

$user = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['connect_id'])) {
        $receiver = (int) $_POST['connect_id'];
        if ($receiver !== (int) $user && $receiver > 0) {

            $check = $conn->prepare("
                SELECT id
                FROM connections
                WHERE (sender_id = ? AND receiver_id = ?)
                   OR (sender_id = ? AND receiver_id = ?)
            ");

            $check->execute([$user, $receiver, $receiver, $user]);

            if (!$check->fetch()) {
                $checkSkills = $conn->prepare("
                    SELECT COUNT(*)
                    FROM profile_skills my_skills
                    INNER JOIN profile_skills other_skills
                        ON my_skills.skill = other_skills.skill
                    WHERE my_skills.user_id = ?
                      AND other_skills.user_id = ?
                ");

                $checkSkills->execute([$user, $receiver]);

                if ($checkSkills->fetchColumn() > 0) {

                    $insert = $conn->prepare("
                        INSERT INTO connections (sender_id, receiver_id, status)
                        VALUES (?, ?, 'pending')
                    ");

                    $insert->execute([$user, $receiver]);
                }
            }
        }

        header("Location: connections.php");
        exit;
    }

    if (isset($_POST['request_action'], $_POST['connection_id'])) {

        $connectionId = (int) $_POST['connection_id'];
        $action = $_POST['request_action'];
        if ($action === 'accept' || $action === 'reject') {
            $newStatus = ($action === 'accept') ? 'accepted' : 'rejected';
            $update = $conn->prepare("
                UPDATE connections
                SET status = ?
                WHERE id = ?
                  AND receiver_id = ?
                  AND status = 'pending'
            ");

            $update->execute([$newStatus, $connectionId, $user]);
        }

        header("Location: connections.php");
        exit;
    }
}

$stmt = $conn->prepare("
    SELECT
        u.id,
        u.first_name,
        u.last_name,
        u.role,
        GROUP_CONCAT(DISTINCT my_skills.skill SEPARATOR ', ') AS shared_skills,
        COUNT(DISTINCT my_skills.skill) AS shared_count
    FROM users u
    INNER JOIN profile_skills other_skills
        ON other_skills.user_id = u.id
    INNER JOIN profile_skills my_skills
        ON my_skills.skill = other_skills.skill
       AND my_skills.user_id = ?
    WHERE u.id != ?
      AND NOT EXISTS (
          SELECT 1
          FROM connections c
          WHERE (c.sender_id = ? AND c.receiver_id = u.id)
             OR (c.sender_id = u.id AND c.receiver_id = ?)
      )
    GROUP BY u.id, u.first_name, u.last_name, u.role
    ORDER BY shared_count DESC, u.first_name ASC
");

$stmt->execute([$user, $user, $user, $user]);
$recommendations = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt = $conn->prepare("
    SELECT
        u.id,
        u.first_name,
        u.last_name,
        u.role,
        c.id AS connection_id,
        c.status,
        c.sender_id,
        c.receiver_id
    FROM connections c
    INNER JOIN users u
        ON u.id = CASE
            WHEN c.sender_id = ? THEN c.receiver_id
            ELSE c.sender_id
        END
    WHERE c.sender_id = ? OR c.receiver_id = ?
    AND c.status IN ('pending', 'accepted')
    ORDER BY
        CASE WHEN c.status = 'pending' THEN 0 ELSE 1 END,
        u.first_name ASC
");

$stmt->execute([$user, $user, $user]);
$myConnections = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
     <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/shared/connections.css">
    <title>Connections</title>
</head>
<body class="member">
    <?php
    if ($user_role === "member") {
        include_once("../includes/member_header.php");
    } elseif ($user_role === "mentor") {
        include_once("../includes/mentor_header.php");
    }
    ?>
    <main class="member-container">
        <h2>My Connections</h2>
        <p>Connect with people who share your interests and skills.</p>
        <section class="connections-section">
            <h3>Recommended Connections</h3>
            <?php if (count($recommendations) > 0): ?>
                <div class="connections-list">
                    <?php foreach ($recommendations as $person): ?>
                        <div class="connection-card">
                            <h3>
                                <?= htmlspecialchars($person['first_name'] . ' ' . $person['last_name']) ?>
                            </h3>
                            <p>
                                <?= htmlspecialchars($person['role']) ?>
                            </p>
                            <p>
                                <strong>Shared skills:</strong>
                                <?= htmlspecialchars($person['shared_skills']) ?>
                            </p>
                            <form method="POST">
                                <input type="hidden" name="connect_id" value="<?= (int) $person['id'] ?>">
                                <button type="submit">
                                    Add Connection
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>
                    No recommendations available yet. Add more skills to your profile to find people with similar interests.
                </p>
            <?php endif; ?>
        </section>
        <section class="connections-section">
            <h3>My Connections</h3>
            <?php if (count($myConnections) > 0): ?>
                <div class="connections-list">
                    <?php foreach ($myConnections as $person): ?>
                        <div class="connection-card">
                            <h3>
                                <?= htmlspecialchars($person['first_name'] . ' ' . $person['last_name']) ?>
                            </h3>
                            <p>
                                <?= htmlspecialchars($person['role']) ?>
                            </p>
                            <?php if ($person['status'] === 'pending'): ?>
                                <?php if ((int) $person['receiver_id'] === (int) $user): ?>
                                    <span class="pending-status">
                                        Incoming Request
                                    </span>
                                    <div class="request-actions">
                                         <form method="POST" class="request-form">
                                            <input type="hidden" name="connection_id" value="<?= (int) $person['connection_id'] ?>">
                                            <input type="hidden" name="request_action" value="accept">

                                            <button type="submit" class="accept-btn">
                                                Accept
                                            </button>
                                            </form>
                                            <form method="POST" class="request-form">
                                                <input type="hidden" name="connection_id" value="<?= (int) $person['connection_id'] ?>">
                                                <input type="hidden" name="request_action" value="reject">

                                                <button type="submit" class="decline-btn">
                                                    Decline
                                                </button>
                                            </form>
                                    </div>
                                <?php else: ?>
                                    <span class="pending-status">
                                        Request Sent · Pending
                                    </span>
                                <?php endif; ?>
                            <?php elseif ($person['status'] === 'accepted'): ?>
                                <span class="connected-status">
                                    Connected
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>You don't have any connections or pending requests yet.</p>
            <?php endif; ?>
        </section>
    </main>
 <?php include_once("../includes/footer.php")?>
</body>
</html>