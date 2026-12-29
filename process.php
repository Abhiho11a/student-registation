<?php
session_start();

/**
 * Processes a student registration POST request using Post/Redirect/Get (PRG)
 * so browser refreshes never re-submit or duplicate localStorage entries.
 */

function escape_output($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function post_text(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function text_length(string $value): int
{
    $count = preg_match_all('/./us', $value, $matches);
    return $count === false ? strlen($value) : $count;
}

$submissionPayload = null;
$errors = [];
$data = [];
$languages = [];
$isSuccess = false;
$wasPostAttempt = false;

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $submittedToken = post_text('submission_token');
    $expectedToken = $_SESSION['valid_submission_token'] ?? '';

    // If the user somehow re-posts an already-consumed token, redirect cleanly to the last result
    if ($submittedToken !== '' && $submittedToken !== $expectedToken && isset($_SESSION['last_submission'])) {
        header('Location: process.php?submitted=1', true, 303);
        exit;
    }

    $data = [
        'full_name' => post_text('full_name'),
        'dob' => post_text('dob'),
        'gender' => post_text('gender'),
        'email' => post_text('email'),
        'mobile' => post_text('mobile'),
        'address' => post_text('address'),
        'college' => post_text('college'),
        'course' => post_text('course'),
        'semester' => post_text('semester'),
        'cgpa' => post_text('cgpa'),
        'hobbies' => post_text('hobbies'),
    ];

    $requiredLabels = [
        'full_name' => 'Full name', 'dob' => 'Date of birth', 'gender' => 'Gender',
        'email' => 'Email address', 'mobile' => 'Mobile number', 'address' => 'Address',
        'college' => 'College name', 'course' => 'Course / department',
        'semester' => 'Current semester', 'cgpa' => 'Previous semester CGPA',
    ];
    foreach ($requiredLabels as $key => $label) {
        if ($data[$key] === '') {
            $errors[] = $label . ' is required.';
        }
    }

    if ($data['full_name'] !== '' && text_length($data['full_name']) > 100) {
        $errors[] = 'Full name must be 100 characters or fewer.';
    }
    if ($data['email'] !== '' && (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 254)) {
        $errors[] = 'Enter a valid email address.';
    }
    if ($data['mobile'] !== '') {
        $mobileDigits = preg_replace('/\D+/', '', $data['mobile']);
        if (!preg_match('/^[0-9+() .-]+$/', $data['mobile']) || strlen($mobileDigits) < 10 || strlen($mobileDigits) > 15) {
            $errors[] = 'Enter a valid mobile number containing 10 to 15 digits.';
        }
    }
    if ($data['dob'] !== '') {
        $date = DateTime::createFromFormat('!Y-m-d', $data['dob']);
        $dateErrors = DateTime::getLastErrors();
        $validDate = $date && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0)) && $date->format('Y-m-d') === $data['dob'];
        if (!$validDate || ($date && $date > new DateTime('today'))) {
            $errors[] = 'Enter a valid date of birth that is not in the future.';
        }
    }
    $allowedGenders = ['Female', 'Male', 'Other', 'Prefer not to say'];
    if ($data['gender'] !== '' && !in_array($data['gender'], $allowedGenders, true)) {
        $errors[] = 'Select a valid gender option.';
    }
    $allowedCourses = [
        'Computer Science', 'Information Technology', 'Electronics and Communication',
        'Electrical Engineering', 'Mechanical Engineering', 'Civil Engineering',
        'Business Administration', 'Other',
    ];
    if ($data['course'] !== '' && !in_array($data['course'], $allowedCourses, true)) {
        $errors[] = 'Select a valid course / department.';
    }
    if ($data['semester'] !== '' && !in_array($data['semester'], ['1','2','3','4','5','6','7','8'], true)) {
        $errors[] = 'Select a valid semester.';
    }
    if ($data['cgpa'] !== '') {
        if (!is_numeric($data['cgpa']) || (float) $data['cgpa'] < 0 || (float) $data['cgpa'] > 10) {
            $errors[] = 'CGPA must be a number from 0 to 10.';
        }
    }
    foreach (['address' => 500, 'college' => 120, 'hobbies' => 500] as $key => $maxLength) {
        if (text_length($data[$key]) > $maxLength) {
            $errors[] = ucfirst($key) . ' must be ' . $maxLength . ' characters or fewer.';
        }
    }

    $allowedLanguages = ['C', 'C++', 'Java', 'Python', 'JavaScript', 'PHP', 'Other'];
    $submittedLanguages = $_POST['languages'] ?? [];
    if (!is_array($submittedLanguages)) {
        $submittedLanguages = [];
    }
    foreach ($submittedLanguages as $language) {
        if (is_string($language) && in_array($language, $allowedLanguages, true) && !in_array($language, $languages, true)) {
            $languages[] = $language;
        }
    }
    if (count($languages) === 0) {
        $errors[] = 'Select at least one programming language.';
    }

    if (count($errors) === 0) {
        // Consume the token so this POST cannot be duplicated
        unset($_SESSION['valid_submission_token']);

        $payloadId = $submittedToken !== '' ? $submittedToken : bin2hex(random_bytes(8));
        $_SESSION['last_submission'] = [
            'id' => $payloadId,
            'submitted_at' => date('M d, Y · h:i A'),
            'full_name' => $data['full_name'],
            'dob' => $data['dob'],
            'gender' => $data['gender'],
            'email' => $data['email'],
            'mobile' => $data['mobile'],
            'address' => $data['address'],
            'college' => $data['college'],
            'course' => $data['course'],
            'semester' => $data['semester'],
            'cgpa' => number_format((float) $data['cgpa'], 2),
            'languages' => $languages,
            'hobbies' => $data['hobbies'],
        ];

        // Redirect (303 See Other) converts POST -> GET so pressing Refresh never re-submits
        header('Location: process.php?submitted=1', true, 303);
        exit;
    } else {
        http_response_code(422);
        $wasPostAttempt = true;
        $pageTitle = 'Please correct your registration';
    }
} elseif (isset($_GET['submitted']) && isset($_SESSION['last_submission'])) {
    $isSuccess = true;
    $submissionPayload = $_SESSION['last_submission'];
    $data = $submissionPayload;
    $languages = $submissionPayload['languages'];
    $pageTitle = 'Registration successful';
} else {
    http_response_code(405);
    $pageTitle = 'Submit the registration form';
    $message = 'This page only displays a result after the registration form has been submitted.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape_output($pageTitle) ?> | Northstar College</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-shell result-shell">
        <header class="site-header">
            <a class="brand" href="index.php" aria-label="Northstar College registration">
                <span class="brand-mark" aria-hidden="true">N</span>
                <span><strong>Northstar</strong><small>COLLEGE</small></span>
            </a>
            <div class="header-actions">
                <span class="header-note">Admissions · Student Registration</span>
                <button type="button" id="toggleHistoryBtn" class="button button-secondary button-sm" aria-expanded="false" aria-controls="historyDrawer">
                    Past Submissions <span id="historyBadge" class="count-badge">0</span>
                </button>
            </div>
        </header>

        <!-- Collapsible Past Submissions Drawer -->
        <section id="historyDrawer" class="history-drawer" aria-labelledby="history-heading" hidden>
            <div class="history-header">
                <div>
                    <p class="eyebrow">LOCAL BROWSER ARCHIVE</p>
                    <h2 id="history-heading">Previously Submitted Applications</h2>
                </div>
                <div class="history-controls">
                    <button type="button" id="clearHistoryBtn" class="button button-danger-outline button-sm" hidden>Clear All</button>
                    <button type="button" id="closeHistoryBtn" class="button button-secondary button-sm">Hide</button>
                </div>
            </div>
            <div id="historyList" class="history-list"></div>
        </section>

        <?php if (!$isSuccess): ?>
            <section class="result-card error-result" aria-labelledby="result-title">
                <div class="status-icon status-error" aria-hidden="true">!</div>
                <p class="eyebrow">FORM NOT SUBMITTED</p>
                <h1 id="result-title"><?= $wasPostAttempt ? 'Please check your details.' : 'Submit the registration form.' ?></h1>
                <p class="result-lead"><?= $wasPostAttempt ? 'Some information is missing or invalid. Return to the form and correct the items below.' : escape_output($message ?? '') ?></p>
                <?php if ($errors): ?>
                    <div class="alert alert-error server-errors" role="alert">
                        <strong>Items to fix:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?><li><?= escape_output($error) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <div class="result-actions">
                    <button type="button" class="button button-secondary js-open-history">View Past Submissions</button>
                    <a class="button button-primary" href="index.php">Back to Registration <span aria-hidden="true">→</span></a>
                </div>
            </section>
        <?php else: ?>
            <section class="result-card success-result" aria-labelledby="result-title">
                <div class="status-icon status-success" aria-hidden="true">✓</div>
                <p class="eyebrow">APPLICATION RECEIVED · SAVED TO LOCAL STORAGE</p>
                <h1 id="result-title">Registration Successful!</h1>
                <p class="result-lead">Thank you, <?= escape_output($data['full_name']) ?>. Your application has been recorded and archived in your browser's local storage.</p>

                <div class="details-grid">
                    <section class="details-card" aria-labelledby="personal-result-heading">
                        <h2 id="personal-result-heading">Personal information</h2>
                        <dl>
                            <div><dt>Full name</dt><dd><?= escape_output($data['full_name']) ?></dd></div>
                            <div><dt>Date of birth</dt><dd><?= escape_output($data['dob']) ?></dd></div>
                            <div><dt>Gender</dt><dd><?= escape_output($data['gender']) ?></dd></div>
                            <div><dt>Email address</dt><dd><?= escape_output($data['email']) ?></dd></div>
                            <div><dt>Mobile number</dt><dd><?= escape_output($data['mobile']) ?></dd></div>
                            <div><dt>Address</dt><dd><?= nl2br(escape_output($data['address'])) ?></dd></div>
                        </dl>
                    </section>
                    <section class="details-card" aria-labelledby="academic-result-heading">
                        <h2 id="academic-result-heading">Academic information</h2>
                        <dl>
                            <div><dt>College name</dt><dd><?= escape_output($data['college']) ?></dd></div>
                            <div><dt>Course / department</dt><dd><?= escape_output($data['course']) ?></dd></div>
                            <div><dt>Current semester</dt><dd>Semester <?= escape_output($data['semester']) ?></dd></div>
                            <div><dt>Previous semester CGPA</dt><dd><?= escape_output($submissionPayload['cgpa']) ?> / 10</dd></div>
                            <div><dt>Programming languages</dt><dd><?= escape_output(implode(', ', $languages)) ?></dd></div>
                            <div><dt>Hobbies / interests</dt><dd><?= $data['hobbies'] !== '' ? nl2br(escape_output($data['hobbies'])) : 'Not provided' ?></dd></div>
                        </dl>
                    </section>
                </div>
                <div class="result-actions">
                    <button type="button" class="button button-secondary js-open-history">View Past Submissions</button>
                    <a class="button button-primary" href="index.php">Submit Another Application <span aria-hidden="true">→</span></a>
                </div>
                <p class="demo-note">Saved in browser localStorage · Safe to refresh without creating duplicate copies.</p>
            </section>
        <?php endif; ?>
        <footer class="site-footer">© 2026 Northstar College · Student Registration</footer>
    </main>

    <?php if ($submissionPayload !== null): ?>
        <script>
            window.__NEW_SUBMISSION__ = <?= json_encode($submissionPayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        </script>
    <?php endif; ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>
</html>
