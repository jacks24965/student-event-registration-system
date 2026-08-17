<?php
$conn = null;

$registrations = [];
$total_registrations = 0;
$total_participants = 0;
$unique_events = 0;
$db_error = false;

$event_colors = [
    'Web Development Workshop' => '#2563eb',
    'JavaScript Workshop' => '#f59e0b',
    'UI/UX Design Seminar' => '#8b5cf6',
    'Python for Beginners' => '#10b981',
    'Database Design Bootcamp' => '#ef4444'
];

require_once 'db_config.php';

$result = $conn->query("SELECT * FROM registrations ORDER BY registration_date DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $registrations[] = $row;
    }

    $total_registrations = count($registrations);
    foreach ($registrations as $reg) {
        $total_participants += intval($reg['participants']);
    }
    $unique_events = count(array_unique(array_column($registrations, 'event')));
} else {
    $db_error = true;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Registration List</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="brand">&#127891; Student Event Registration</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
            <a href="registrations.php">Admin</a>
        </nav>
    </header>

    <main class="container">
        <div class="page-title">
            <h1>Registration List</h1>
            <p>View all student event registrations</p>
        </div>

        <div class="stats-bar">
            <div class="stat-box">
                <div class="stat-number"><?php echo $total_registrations; ?></div>
                <div class="stat-label">Total Registrations</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $total_participants; ?></div>
                <div class="stat-label">Total Participants</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $unique_events; ?></div>
                <div class="stat-label">Events</div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h2>All Registrations</h2>
                <span class="count"><?php echo $total_registrations; ?> records</span>
            </div>

            <?php if ($db_error): ?>
                <div class="empty-state">
                    <h3>Database Error</h3>
                    <p>Could not connect to the database. Please check your MySQL setup.</p>
                </div>

            <?php elseif (empty($registrations)): ?>
                <div class="empty-state">
                    <h3>No Registrations Yet</h3>
                    <p>When students register for events, their records will appear here.</p>
                    <br>
                    <a href="register.php" class="btn btn-primary">Register Now</a>
                </div>

            <?php else: ?>
                <div class="table-responsive">
                    <table class="reg-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Student ID</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Event</th>
                                <th>Participants</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($registrations as $i => $reg): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><strong><?php echo htmlspecialchars($reg['student_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($reg['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($reg['email']); ?></td>
                                <td><?php echo htmlspecialchars($reg['phone']); ?></td>
                                <td>
                                    <span style="display:inline-block;padding:2px 8px;border-radius:4px;font-size:0.82rem;font-weight:600;color:#fff;background:<?php echo $event_colors[$reg['event']] ?? '#6b7280'; ?>">
                                        <?php echo htmlspecialchars($reg['event']); ?>
                                    </span>
                                </td>
                                <td><?php echo $reg['participants']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($reg['registration_date'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Student Event Registration System &mdash; All rights reserved.</p>
    </footer>
</body>
</html>