<?php
$conn = null;

$page_title = "Registration Confirmation";
$error = false;
$error_message = "";
$success = false;

$student_name = $student_id = $email = $phone = $event = "";
$participants = 0;

$event_fees = [
    'Web Development Workshop' => 15,
    'JavaScript Workshop' => 10,
    'UI/UX Design Seminar' => 20,
    'Python for Beginners' => 12,
    'Database Design Bootcamp' => 18
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_name = trim($_POST['student_name'] ?? '');
    $student_id   = trim($_POST['student_id'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $event        = trim($_POST['event'] ?? '');
    $participants = intval($_POST['participants'] ?? 0);

    $errors = [];

    if (empty($student_name)) {
        $errors[] = "Full name is required.";
    } elseif (strlen($student_name) < 2) {
        $errors[] = "Name must be at least 2 characters.";
    }

    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    } elseif (!preg_match('/^[A-Za-z]\d{5,}$/', $student_id)) {
        $errors[] = "Student ID format is invalid (e.g. A12345).";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email format is invalid.";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^[\d\s\-\+()]{8,15}$/', $phone)) {
        $errors[] = "Phone number format is invalid.";
    }

    $valid_events = array_keys($event_fees);
    if (empty($event) || !in_array($event, $valid_events)) {
        $errors[] = "Please select a valid event.";
    }

    if ($participants < 1 || $participants > 50) {
        $errors[] = "Number of participants must be between 1 and 50.";
    }

    if (empty($errors)) {
        require_once 'db_config.php';

        $stmt = $conn->prepare("INSERT INTO registrations (student_name, student_id, email, phone, event, participants, registration_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssssi", $student_name, $student_id, $email, $phone, $event, $participants);

        if ($stmt->execute()) {
            $success = true;
            $total_fee = $event_fees[$event] * $participants;
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }

    if (!empty($errors)) {
        $error = true;
        $error_message = implode("<br>", $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Student Event Registration</title>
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
        <?php if ($success): ?>
        <div class="confirmation-card">
            <div class="check-icon">&#10004;</div>
            <h2>Registration Successful!</h2>
            <p>Thank you, <strong><?php echo htmlspecialchars($student_name); ?></strong>. Your registration has been confirmed.</p>

            <div class="details">
                <div class="row">
                    <span class="label">Student ID:</span>
                    <span><?php echo htmlspecialchars($student_id); ?></span>
                </div>
                <div class="row">
                    <span class="label">Email:</span>
                    <span><?php echo htmlspecialchars($email); ?></span>
                </div>
                <div class="row">
                    <span class="label">Phone:</span>
                    <span><?php echo htmlspecialchars($phone); ?></span>
                </div>
                <div class="row">
                    <span class="label">Event:</span>
                    <span><?php echo htmlspecialchars($event); ?></span>
                </div>
                <div class="row">
                    <span class="label">Participants:</span>
                    <span><?php echo $participants; ?></span>
                </div>
                <div class="row">
                    <span class="label">Fee per participant:</span>
                    <span>RM<?php echo $event_fees[$event]; ?></span>
                </div>
                <div class="row">
                    <span class="label">Total Fee:</span>
                    <span><strong>RM<?php echo $total_fee; ?></strong></span>
                </div>
            </div>

            <div class="btn-group">
                <a href="register.php" class="btn btn-primary">Register Another</a>
                <a href="index.php" class="btn btn-secondary">Back to Home</a>
            </div>
        </div>

        <?php else: ?>
        <div class="confirmation-card">
            <div class="check-icon" style="color:#dc2626;">&#10008;</div>
            <h2>Registration Failed</h2>
            <div style="text-align:left; background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:1rem; margin:1rem 0; color:#991b1b;">
                <?php echo $error_message; ?>
            </div>
            <div class="btn-group">
                <a href="register.php" class="btn btn-primary">Try Again</a>
                <a href="index.php" class="btn btn-secondary">Back to Home</a>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Student Event Registration System &mdash; All rights reserved.</p>
    </footer>
</body>
</html>