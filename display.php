<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation</title>
    <meta name="description" content="Registration confirmation page displaying submitted application data">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQnZYk+qImNgWZ0Vx+zv+c7WzJ3tA97A8pmNv8=" crossorigin="anonymous"></script>
    <script src="js/script.js" defer></script>
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <h1 class="brand">Online Registration Portal</h1>
        <nav class="main-nav">
            <a href="index.php">Apply Again</a>
        </nav>
    </div>
</header>

<main class="container">
    <section class="result-section">
        <?php
        session_start();

        if (empty($_SESSION['applicant'])) {
            header('Location: index.php');
            exit;
        }

        $a = $_SESSION['applicant'];
        $uploadInfo = isset($a['resume_uploaded']) && $a['resume_uploaded']
            ? '<p><strong>Resume Uploaded:</strong> ' . htmlspecialchars($a['resume_name']) . ' (' . htmlspecialchars($a['resume_size']) . ' KB)</p>'
            : '<p><em>No resume uploaded.</em></p>';

        // Unset session so refresh doesn't reshow data (optional; comment out to allow refresh)
        // unset($_SESSION['applicant']);
        ?>

        <div class="result-card">
            <div class="result-header">
                <h2>Application Submitted Successfully</h2>
                <p class="submitted-at">Submitted on: <?= htmlspecialchars(date('d M Y, h:i A')) ?></p>
            </div>

            <div class="applicant-details">
                <table class="detail-table">
                    <tr><th>Full Name</th><td><?= htmlspecialchars($a['fullname']) ?></td></tr>
                    <tr><th>Email Address</th><td><?= htmlspecialchars($a['email']) ?></td></tr>
                    <tr><th>Mobile Number</th><td><?= htmlspecialchars($a['mobile']) ?></td></tr>
                    <tr><th>Date of Birth</th><td><?= htmlspecialchars($a['dob']) ?></td></tr>
                    <tr><th>Gender</th><td><?= htmlspecialchars($a['gender']) ?></td></tr>
                    <tr><th>Course / Program</th><td><?= htmlspecialchars($a['course']) ?></td></tr>
                    <tr><th>Address</th><td><?= nl2br(htmlspecialchars($a['address'])) ?></td></tr>
                    <tr><th>Academic Qualifications</th><td><?= !empty($a['qualifications']) ? htmlspecialchars($a['qualifications']) : '<em>Not provided</em>' ?></td></tr>
                    <?php echo $uploadInfo; ?>
                </table>
            </div>

            <div class="result-actions">
                <a href="index.php" class="btn btn-outline">Apply Again</a>
                <button class="btn btn-primary" onclick="window.print()">🖨 Print Confirmation</button>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; <?= date('Y') ?> Online Registration Portal. Built with HTML, CSS, JavaScript, jQuery &amp; PHP.</p>
    </div>
</footer>

</body>
</html>
