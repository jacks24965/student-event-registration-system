<?php
$preselected = isset($_GET['event']) ? htmlspecialchars($_GET['event']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Event Registration</title>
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
            <h1>Event Registration</h1>
            <p>Fill in the form below to register for an event</p>
        </div>

        <div class="form-card">
            <form id="registration-form" action="process_registration.php" method="POST" onsubmit="return submitRegistration(event);">

                <!-- Full Name -->
                <div class="form-group">
                    <label for="student_name">Full Name <span class="required">*</span></label>
                    <input type="text" id="student_name" name="student_name" placeholder="e.g. Ali Ahmad" required>
                    <div class="error-msg"></div>
                </div>

                <!-- Student ID -->
                <div class="form-group">
                    <label for="student_id">Student ID <span class="required">*</span></label>
                    <input type="text" id="student_id" name="student_id" placeholder="e.g. A12345" required>
                    <div class="error-msg"></div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" placeholder="e.g. ali@example.com" required>
                    <div class="error-msg"></div>
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label for="phone">Phone Number <span class="required">*</span></label>
                    <input type="tel" id="phone" name="phone" placeholder="e.g. 012-3456789" required>
                    <div class="error-msg"></div>
                </div>

                <!-- Select Event -->
                <div class="form-group">
                    <label for="event">Select Event <span class="required">*</span></label>
                    <select id="event" name="event" required>
                        <option value="">-- Select an Event --</option>
                        <option value="Web Development Workshop" <?php echo $preselected === 'Web Development Workshop' ? 'selected' : ''; ?>>Web Development Workshop</option>
                        <option value="JavaScript Workshop" <?php echo $preselected === 'JavaScript Workshop' ? 'selected' : ''; ?>>JavaScript Workshop</option>
                        <option value="UI/UX Design Seminar" <?php echo $preselected === 'UI/UX Design Seminar' ? 'selected' : ''; ?>>UI/UX Design Seminar</option>
                        <option value="Python for Beginners" <?php echo $preselected === 'Python for Beginners' ? 'selected' : ''; ?>>Python for Beginners</option>
                        <option value="Database Design Bootcamp" <?php echo $preselected === 'Database Design Bootcamp' ? 'selected' : ''; ?>>Database Design Bootcamp</option>
                    </select>
                    <div class="error-msg"></div>
                </div>

                <!-- Number of Participants -->
                <div class="form-group">
                    <label for="participants">Number of Participants <span class="required">*</span></label>
                    <input type="number" id="participants" name="participants" min="1" max="50" value="1" required>
                    <div class="error-msg"></div>
                </div>

                <!-- Dynamic Fee Summary -->
                <div class="fee-summary">
                    <div class="row">
                        <span>Number of participants:</span>
                        <span id="display-participants">1</span>
                    </div>
                    <div class="row">
                        <span>Fee per participant:</span>
                        <span id="fee-per-participant">RM0</span>
                    </div>
                    <div class="row total">
                        <span>Total Fee:</span>
                        <span id="total-fee">RM0</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-block">Submit Registration</button>
            </form>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Student Event Registration System &mdash; All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
    <script>
        (function() {
            var participantsInput = document.getElementById('participants');
            var displayParticipants = document.getElementById('display-participants');
            participantsInput.addEventListener('input', function() {
                displayParticipants.textContent = participantsInput.value || '0';
            });
            displayParticipants.textContent = participantsInput.value || '1';
        })();
    </script>
</body>
</html>