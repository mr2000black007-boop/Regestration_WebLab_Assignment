<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Registration Form</title>
    <meta name="description" content="Online application / registration form built with HTML, CSS, JavaScript, jQuery and PHP">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQnZYk+qImNgWZ0Vx+zv+c7WzJ3tA97A8pmNv8=" crossorigin="anonymous"></script>
    <script src="js/script.js" defer></script>
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <h1 class="brand">Online Registration Portal</h1>
        <nav class="main-nav">
            <a href="index.php">Application Form</a>
        </nav>
    </div>
</header>

<main class="container">
    <section class="form-section">
        <div class="form-card">
            <div class="form-header">
                <h2>Application / Registration Form</h2>
                <p>Please fill in all required details. Upon successful submission, your information will be displayed on a confirmation page.</p>
            </div>

            <?php
            // Display validation errors if passed back from process.php
            if (!empty($_GET['error'])): ?>
                <div class="alert alert-error">
                    Please correct the following errors:
                    <ul>
                        <?php foreach ($_GET['error'] as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($_GET['success'])): ?>
                <div class="alert alert-success">
                    Registration submitted successfully! Redirecting to your confirmation page...
                </div>
            <?php endif; ?>

            <form id="registration-form" action="process.php" method="POST" enctype="multipart/form-data" novalidate>

                <div class="form-grid">
                    <!-- Personal Information -->
                    <fieldset>
                        <legend>Personal Information</legend>
                        <div class="form-group">
                            <label for="fullname">Full Name <span class="required">*</span></label>
                            <input type="text" id="fullname" name="fullname" value="<?= isset($_GET['fullname']) ? htmlspecialchars($_GET['fullname']) : '' ?>" required placeholder="e.g. Aarav Sharma">
                            <span class="error-msg" id="err-fullname"></span>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="<?= isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '' ?>" required placeholder="you@example.com">
                            <span class="error-msg" id="err-email"></span>
                        </div>
                        <div class="form-group">
                            <label for="mobile">Mobile Number <span class="required">*</span></label>
                            <input type="tel" id="mobile" name="mobile" value="<?= isset($_GET['mobile']) ? htmlspecialchars($_GET['mobile']) : '' ?>" required placeholder="+91 98765 43210">
                            <span class="error-msg" id="err-mobile"></span>
                        </div>
                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="required">*</span></label>
                            <input type="date" id="dob" name="dob" value="<?= isset($_GET['dob']) ? htmlspecialchars($_GET['dob']) : '' ?>" required>
                            <span class="error-msg" id="err-dob"></span>
                        </div>
                        <div class="form-group gender-group">
                            <label>Gender <span class="required">*</span></label>
                            <div class="radio-group">
                                <label><input type="radio" name="gender" value="Male" <?= (isset($_GET['gender']) && $_GET['gender'] === 'Male') ? 'checked' : '' ?>> Male</label>
                                <label><input type="radio" name="gender" value="Female" <?= (isset($_GET['gender']) && $_GET['gender'] === 'Female') ? 'checked' : '' ?>> Female</label>
                                <label><input type="radio" name="gender" value="Other" <?= (isset($_GET['gender']) && $_GET['gender'] === 'Other') ? 'checked' : '' ?>> Other</label>
                            </div>
                            <span class="error-msg" id="err-gender"></span>
                        </div>
                    </fieldset>

                    <!-- Application Details -->
                    <fieldset>
                        <legend>Application Details</legend>
                        <div class="form-group">
                            <label for="course">Course / Program <span class="required">*</span></label>
                            <select id="course" name="course" required>
                                <option value="">-- Select Program --</option>
                                <option value="B.Tech Computer Science" <?= (isset($_GET['course']) && $_GET['course'] === 'B.Tech Computer Science') ? 'selected' : '' ?>>B.Tech Computer Science</option>
                                <option value="B.Tech Information Technology" <?= (isset($_GET['course']) && $_GET['course'] === 'B.Tech Information Technology') ? 'selected' : '' ?>>B.Tech Information Technology</option>
                                <option value="BCA" <?= (isset($_GET['course']) && $_GET['course'] === 'BCA') ? 'selected' : '' ?>>BCA</option>
                                <option value="MCA" <?= (isset($_GET['course']) && $_GET['course'] === 'MCA') ? 'selected' : '' ?>>MCA</option>
                                <option value="Other" <?= (isset($_GET['course']) && $_GET['course'] === 'Other') ? 'selected' : '' ?>>Other</option>
                            </select>
                            <span class="error-msg" id="err-course"></span>
                        </div>
                        <div class="form-group">
                            <label for="address">Correspondence Address <span class="required">*</span></label>
                            <textarea id="address" name="address" rows="4" required><?= isset($_GET['address']) ? htmlspecialchars($_GET['address']) : '' ?></textarea>
                            <span class="error-msg" id="err-address"></span>
                        </div>
                        <div class="form-group">
                            <label for="qualifications">Academic Qualifications</label>
                            <input type="text" id="qualifications" name="qualifications" value="<?= isset($_GET['qualifications']) ? htmlspecialchars($_GET['qualifications']) : '' ?>" placeholder="e.g. HSC 88%, SSC 91%">
                        </div>
                        <div class="form-group">
                            <label for="resume">Upload Resume / Document</label>
                            <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx">
                            <span class="file-hint">Optional. Allowed: PDF, DOC, DOCX (max 2 MB)</span>
                        </div>
                    </fieldset>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="submit-btn">Submit Application</button>
                    <button type="reset" class="btn btn-outline">Reset Form</button>
                </div>
            </form>

            <div id="form-status" class="status-msg"></div>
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
