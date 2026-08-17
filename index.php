<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Event Registration System</title>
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
            <h1>Welcome to Student Event Registration</h1>
            <p>Browse upcoming events and register to secure your spot!</p>
        </div>

        <div class="events-grid">

            <!-- Event 1 -->
            <div class="event-card">
                <div class="card-header">
                    <h3>Web Development Workshop</h3>
                </div>
                <div class="card-body">
                    <div class="detail">
                        <span class="label">Date:</span>
                        <span>20 August 2026</span>
                    </div>
                    <div class="detail">
                        <span class="label">Location:</span>
                        <span>Lab 1, Faculty of Computing</span>
                    </div>
                    <p class="description">Learn the fundamentals of HTML, CSS, and PHP. Build your first dynamic website from scratch in this hands-on session.</p>
                    <div class="fee-display">Fee: RM15 per participant</div>
                </div>
                <div class="card-footer">
                    <a href="register.php?event=Web+Development+Workshop" class="btn btn-primary btn-block">Register</a>
                </div>
            </div>

            <!-- Event 2 -->
            <div class="event-card">
                <div class="card-header">
                    <h3>JavaScript Workshop</h3>
                </div>
                <div class="card-body">
                    <div class="detail">
                        <span class="label">Date:</span>
                        <span>22 August 2026</span>
                    </div>
                    <div class="detail">
                        <span class="label">Location:</span>
                        <span>Lab 3, Faculty of Computing</span>
                    </div>
                    <p class="description">Explore JavaScript from basics to DOM manipulation. Create interactive web pages with real-world projects.</p>
                    <div class="fee-display">Fee: RM10 per participant</div>
                </div>
                <div class="card-footer">
                    <a href="register.php?event=JavaScript+Workshop" class="btn btn-primary btn-block">Register</a>
                </div>
            </div>

            <!-- Event 3 -->
            <div class="event-card">
                <div class="card-header">
                    <h3>UI/UX Design Seminar</h3>
                </div>
                <div class="card-body">
                    <div class="detail">
                        <span class="label">Date:</span>
                        <span>25 August 2026</span>
                    </div>
                    <div class="detail">
                        <span class="label">Location:</span>
                        <span>Auditorium, Main Campus</span>
                    </div>
                    <p class="description">Discover the principles of user interface and user experience design. Learn tools and techniques used by industry professionals.</p>
                    <div class="fee-display">Fee: RM20 per participant</div>
                </div>
                <div class="card-footer">
                    <a href="register.php?event=UI%2FUX+Design+Seminar" class="btn btn-primary btn-block">Register</a>
                </div>
            </div>

            <!-- Event 4 -->
            <div class="event-card">
                <div class="card-header">
                    <h3>Python for Beginners</h3>
                </div>
                <div class="card-body">
                    <div class="detail">
                        <span class="label">Date:</span>
                        <span>28 August 2026</span>
                    </div>
                    <div class="detail">
                        <span class="label">Location:</span>
                        <span>Lab 5, Faculty of Computing</span>
                    </div>
                    <p class="description">Start your programming journey with Python. Covers variables, loops, functions, and basic data structures.</p>
                    <div class="fee-display">Fee: RM12 per participant</div>
                </div>
                <div class="card-footer">
                    <a href="register.php?event=Python+for+Beginners" class="btn btn-primary btn-block">Register</a>
                </div>
            </div>

            <!-- Event 5 -->
            <div class="event-card">
                <div class="card-header">
                    <h3>Database Design Bootcamp</h3>
                </div>
                <div class="card-body">
                    <div class="detail">
                        <span class="label">Date:</span>
                        <span>30 August 2026</span>
                    </div>
                    <div class="detail">
                        <span class="label">Location:</span>
                        <span>Lab 2, Faculty of Computing</span>
                    </div>
                    <p class="description">Master relational database design with MySQL. Learn ER diagrams, normalization, and writing efficient queries.</p>
                    <div class="fee-display">Fee: RM18 per participant</div>
                </div>
                <div class="card-footer">
                    <a href="register.php?event=Database+Design+Bootcamp" class="btn btn-primary btn-block">Register</a>
                </div>
            </div>

        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2026 Student Event Registration System &mdash; All rights reserved.</p>
    </footer>
</body>
</html>
