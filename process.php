<?php
/**
 * Processes registration form submissions and safely displays the result.
 * This assignment does not save data or use a database.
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
    // Count Unicode characters without requiring the optional mbstring extension.
    $count = preg_match_all('/./us', $value, $matches);
    return $count === false ? strlen($value) : $count;
}

$isPost = (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST');

if (!$isPost) {
    http_response_code(405);
    $pageTitle = 'Submit the registration form';
    $message = 'This page displays a result only after you submit the registration form.';
    $errors = [];
    $data = [];
    $languages = [];
    $isSuccess = false;
} else {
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

    $errors = [];
    $languages = [];

    $requiredLabels = [
        'full_name' => 'Full name',
        'dob' => 'Date of birth',
        'gender' => 'Gender',
        'email' => 'Email address',
        'mobile' => 'Mobile number',
        'address' => 'Address',
        'college' => 'College name',
        'course' => 'Course / department',
        'semester' => 'Current semester',
        'cgpa' => 'Previous semester CGPA',
    ];

    foreach ($requiredLabels as $key => $label) {
        if ($data[$key] === '') {
            $errors[] = $label . ' is required.';
        }
    }

    if ($data['full_name'] !== '' && text_length($data['full_name']) > 100) {
        $errors[] = 'Full name must be 100 characters or fewer.';
    }

    if ($data['email'] !== '' &&
        (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 254)) {
        $errors[] = 'Enter a valid email address.';
    }

    if ($data['mobile'] !== '') {
        $mobileDigits = preg_replace('/\D+/', '', $data['mobile']);
        if (!preg_match('/^[0-9+() .-]+$/', $data['mobile']) ||
            strlen($mobileDigits) < 10 || strlen($mobileDigits) > 15) {
            $errors[] = 'Enter a valid mobile number containing 10 to 15 digits.';
        }
    }

    if ($data['dob'] !== '') {
        $date = DateTime::createFromFormat('!Y-m-d', $data['dob']);
        $dateErrors = DateTime::getLastErrors();

        $validDate = $date &&
            ($dateErrors === false ||
                ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0)) &&
            $date->format('Y-m-d') === $data['dob'];

        if (!$validDate || ($date && $date > new DateTime('today'))) {
            $errors[] = 'Enter a valid date of birth that is not in the future.';
        }
    }

    $allowedGenders = ['Female', 'Male', 'Other', 'Prefer not to say'];
    if ($data['gender'] !== '' && !in_array($data['gender'], $allowedGenders, true)) {
        $errors[] = 'Select a valid gender option.';
    }

    $allowedCourses = [
        'Computer Science',
        'Information Technology',
        'Electronics and Communication',
        'Electrical Engineering',
        'Mechanical Engineering',
        'Civil Engineering',
        'Business Administration',
        'Other',
    ];
    if ($data['course'] !== '' && !in_array($data['course'], $allowedCourses, true)) {
        $errors[] = 'Select a valid course / department.';
    }

    if ($data['semester'] !== '' &&
        !in_array($data['semester'], ['1', '2', '3', '4', '5', '6', '7', '8'], true)) {
        $errors[] = 'Select a valid semester.';
    }

    if ($data['cgpa'] !== '' &&
        (!is_numeric($data['cgpa']) || (float) $data['cgpa'] < 0 || (float) $data['cgpa'] > 10)) {
        $errors[] = 'CGPA must be a number from 0 to 10.';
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
        if (is_string($language) &&
            in_array($language, $allowedLanguages, true) &&
            !in_array($language, $languages, true)) {
            $languages[] = $language;
        }
    }

    if (count($languages) === 0) {
        $errors[] = 'Select at least one programming language.';
    }

    $isSuccess = count($errors) === 0;

    if ($isSuccess) {
        $pageTitle = 'Registration successful';
    } else {
        http_response_code(422);
        $pageTitle = 'Please correct your registration';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape_output($pageTitle) ?> | Bit College</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="page-shell result-shell">
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Bit College registration home">
            <span class="brand-mark" aria-hidden="true">B<span>.</span></span>
            <span class="brand-wordmark">
                <strong>bit college</strong>
                <small>LEARN · BUILD · BECOME</small>
            </span>
        </a>
        <span class="result-header-label">Admissions · Student Registration</span>
    </header>

    <?php if (!$isSuccess): ?>
        <section class="result-card error-result" aria-labelledby="result-title">
            <div class="status-icon status-error" aria-hidden="true">!</div>
            <p class="result-kicker">NOT QUITE YET</p>
            <h1 id="result-title">
                <?= $isPost ? 'Please check your details.' : 'Submit the registration form.' ?>
            </h1>
            <p class="result-lead">
                <?= $isPost
                    ? 'Some information is missing or invalid. Return to the form and correct the items below.'
                    : escape_output($message) ?>
            </p>

            <?php if ($errors): ?>
                <div class="alert alert-error server-errors" role="alert">
                    <strong>Here’s what needs attention:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= escape_output($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <a class="button button-primary" href="index.php">
                Back to registration <span aria-hidden="true">→</span>
            </a>
        </section>
    <?php else: ?>
        <section class="result-card success-result" aria-labelledby="result-title">
            <div class="status-icon status-success" aria-hidden="true">✓</div>
            <p class="result-kicker">APPLICATION RECEIVED</p>
            <h1 id="result-title">You’re on your way, <?= escape_output($data['full_name']) ?>.</h1>
            <p class="result-lead">
                Your Bit College registration has been submitted successfully. Here’s a summary of your details.
            </p>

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
                        <div><dt>Previous semester CGPA</dt><dd><?= escape_output($data['cgpa']) ?> / 10</dd></div>
                        <div><dt>Programming languages</dt><dd><?= escape_output(implode(', ', $languages)) ?></dd></div>
                        <div>
                            <dt>Hobbies / interests</dt>
                            <dd><?= $data['hobbies'] !== '' ? nl2br(escape_output($data['hobbies'])) : 'Not provided' ?></dd>
                        </div>
                    </dl>
                </section>
            </div>

            <div class="result-actions">
                <a class="button button-primary" href="index.php">
                    Back to registration <span aria-hidden="true">→</span>
                </a>
            </div>
            <p class="demo-note">Demo notice: details are shown for this request only and are not saved.</p>
        </section>
    <?php endif; ?>

    <footer class="site-footer">© 2026 Bit College <span>·</span> Student Registration</footer>
</main>
</body>
</html>
