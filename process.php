<?php
// process.php — Server-side handling for the registration form
session_start();

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Helper: sanitize input
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// Collect raw inputs
$fullname     = trim($_POST['fullname'] ?? '');
$email        = trim($_POST['email'] ?? '');
$mobile       = trim($_POST['mobile'] ?? '');
$dob          = trim($_POST['dob'] ?? '');
$gender       = trim($_POST['gender'] ?? '');
$course       = trim($_POST['course'] ?? '');
$address      = trim($_POST['address'] ?? '');
$qualifications = trim($_POST['qualifications'] ?? '');

$errors = [];

// --- Validation ---

if ($fullname === '' || strlen($fullname) < 3) {
    $errors[] = 'Full name is required and must be at least 3 characters.';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if ($mobile === '' || !preg_match('/^[6-9]\d{9}$/', $mobile)) {
    $errors[] = 'Please enter a valid 10-digit mobile number.';
}

if ($dob === '') {
    $errors[] = 'Date of birth is required.';
} else {
    $dobTimestamp = strtotime($dob);
    if ($dobTimestamp === false || $dobTimestamp > time()) {
        $errors[] = 'Date of birth must be a valid past date.';
    }
}

if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Please select a gender.';
}

if ($course === '') {
    $errors[] = 'Please select a course / program.';
}

if ($address === '' || strlen($address) < 5) {
    $errors[] = 'Please enter a valid correspondence address.';
}

// --- File upload handling (optional) ---
$resumeUploaded = false;
$resumeName = '';
$resumeSizeKB = '';

if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
    $fileTmp     = $_FILES['resume']['tmp_name'];
    $fileName    = basename($_FILES['resume']['name']);
    $fileSize    = $_FILES['resume']['size'];
    $fileType    = mime_content_type($fileTmp);
    $allowedExt  = ['pdf', 'doc', 'docx'];
    $ext         = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $maxSize     = 2 * 1024 * 1024; // 2 MB

    if (!in_array($ext, $allowedExt, true)) {
        $errors[] = 'Resume must be a PDF, DOC, or DOCX file.';
    } elseif ($fileSize > $maxSize) {
        $errors[] = 'Resume file size must not exceed 2 MB.';
    } else {
        // Move upload to a safe location outside web root if possible; here we just record info
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $dest = $uploadDir . uniqid('resume_', true) . '.' . $ext;
        if (move_uploaded_file($fileTmp, $dest)) {
            $resumeUploaded = true;
            $resumeName = $fileName;
            $resumeSizeKB = round($fileSize / 1024, 2);
        } else {
            $errors[] = 'Failed to upload resume file.';
        }
    }
} elseif (isset($_FILES['resume']) && $_FILES['resume']['error'] !== UPLOAD_ERR_NO_FILE) {
    $errors[] = 'There was an error uploading the resume file.';
}

// --- If errors, redirect back to form with input preserved ---
if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_input'] = $_POST;
    header('Location: index.php?' . http_build_query(array_merge($_GET, $_POST)));
    exit;
}

// --- Success: store sanitized data in session and redirect to display ---
$_SESSION['applicant'] = [
    'fullname'       => clean($fullname),
    'email'          => clean($email),
    'mobile'         => clean($mobile),
    'dob'            => clean($dob),
    'gender'         => clean($gender),
    'course'         => clean($course),
    'address'        => clean($address),
    'qualifications' => clean($qualifications),
    'resume_uploaded' => $resumeUploaded,
    'resume_name'    => clean($resumeName),
    'resume_size'    => $resumeSizeKB,
    'submitted_at'   => date('d M Y, h:i A'),
];

// Clear any old errors/input
unset($_SESSION['form_errors']);
unset($_SESSION['form_input']);

header('Location: display.php');
exit;
