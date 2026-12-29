<?php
// The form is deliberately self-contained: process.php handles the POST request.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online student registration form">
    <title>Student Registration | Bit College</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="page-shell">
        <header class="site-header">
            <a class="brand" href="index.php" aria-label="Northstar College home">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" focusable="false"><path d="M7 24V8h3.2l11.6 10.8V8H25v16h-3L10.4 13V24H7Z"/></svg></span>
                <span class="brand-wordmark"><strong>Northstar</strong><small>COLLEGE</small></span>
            </a>
            <div class="header-right"><span class="header-note"><span class="online-dot"></span> Admissions portal</span><span class="header-divider"></span><span class="secure-label">Secure application</span></div>
        </header>

        <section class="intro" aria-labelledby="page-title">
            <div class="intro-copy">
                <p class="eyebrow"><span class="eyebrow-line"></span> THE FIRST STEP</p>
                <h1 id="page-title">Your future<br><em>starts here.</em></h1>
                <p class="intro-description">A few details are all it takes to begin. Tell us about yourself and your academic journey.</p>
                <div class="intro-meta"><span class="meta-icon" aria-hidden="true">✦</span><span>About 3 minutes to complete</span><span class="meta-separator">·</span><span>Required fields marked <b>*</b></span></div>
            </div>
            <aside class="intro-art" aria-label="Application overview">
                <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
                <div class="art-stamp">N<span>°</span></div>
                <div class="art-card">
                    <div class="art-card-top"><span class="art-card-label">YOUR APPLICATION</span><span class="art-card-status"><i></i> READY TO BEGIN</span></div>
                    <div class="art-illustration" aria-hidden="true">
                        <svg viewBox="0 0 260 150" role="img" focusable="false">
                            <path class="art-sun" d="M183 29a19 19 0 1 0 0 38 19 19 0 0 0 0-38Z"/>
                            <path class="art-hill-back" d="M0 119 54 66l34 34 40-57 73 76H0Z"/>
                            <path class="art-hill-front" d="m71 119 47-56 62 56H71Z"/>
                            <path class="art-page" d="M104 40h40a8 8 0 0 1 8 8v56h-56V48a8 8 0 0 1 8-8Z"/>
                            <path class="art-page-line" d="M109 57h28M109 67h28M109 77h18"/>
                            <path class="art-cap" d="m91 47 33-14 34 14-34 15-33-15Z"/>
                            <path class="art-cap-tassel" d="M158 47v17m0 0h-5"/>
                            <circle class="art-spark" cx="64" cy="52" r="3"/><circle class="art-spark" cx="203" cy="85" r="2.5"/>
                        </svg>
                    </div>
                    <div class="art-card-bottom"><div><strong>One form.</strong><span>A world of possibilities.</span></div><span class="art-arrow" aria-hidden="true">↗</span></div>
                </div>
                <div class="art-note"><span class="note-check">✓</span><span><strong>Your details,</strong><br>handled with care</span></div>
            </aside>
        </section>

        <form id="registrationForm" class="form-card" action="process.php" method="post" novalidate>
            <div id="clientErrors" class="alert alert-error" role="alert" aria-live="polite" hidden>
                <strong>Please review the following:</strong>
                <ul id="errorList"></ul>
            </div>

            <section class="form-section" aria-labelledby="personal-heading">
                <div class="section-heading">
                    <span class="section-number">01</span>
                    <div><h2 id="personal-heading">Personal information</h2><p>Tell us a little about yourself.</p></div>
                </div>
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="full_name">Full name <span class="required-mark">*</span></label>
                        <input type="text" id="full_name" name="full_name" placeholder="e.g. Aanya Sharma" autocomplete="name" maxlength="100" required>
                        <small class="field-hint">Enter your name as it appears on official documents.</small>
                    </div>
                    <div class="field">
                        <label for="dob">Date of birth <span class="required-mark">*</span></label>
                        <input type="date" id="dob" name="dob" autocomplete="bday" required>
                    </div>
                    <fieldset class="field gender-field">
                        <legend>Gender <span class="required-mark">*</span></legend>
                        <div class="choice-row">
                            <label class="choice"><input type="radio" name="gender" value="Female" required><span>Female</span></label>
                            <label class="choice"><input type="radio" name="gender" value="Male"><span>Male</span></label>
                            <label class="choice"><input type="radio" name="gender" value="Other"><span>Other</span></label>
                            <label class="choice"><input type="radio" name="gender" value="Prefer not to say"><span>Prefer not to say</span></label>
                        </div>
                    </fieldset>
                    <div class="field">
                        <label for="email">Email address <span class="required-mark">*</span></label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email" maxlength="254" required>
                    </div>
                    <div class="field">
                        <label for="mobile">Mobile number <span class="required-mark">*</span></label>
                        <input type="tel" id="mobile" name="mobile" placeholder="e.g. +91 98765 43210" autocomplete="tel" maxlength="20" aria-describedby="mobile-hint" required>
                        <small class="field-hint" id="mobile-hint">Include 10–15 digits; spaces, +, and hyphens are okay.</small>
                    </div>
                    <div class="field field-full">
                        <label for="address">Address <span class="required-mark">*</span></label>
                        <textarea id="address" name="address" rows="3" placeholder="House / street, city, state, PIN code" maxlength="500" autocomplete="street-address" required></textarea>
                    </div>
                </div>
            </section>

            <section class="form-section" aria-labelledby="academic-heading">
                <div class="section-heading">
                    <span class="section-number">02</span>
                    <div><h2 id="academic-heading">Academic information</h2><p>Share your current education details.</p></div>
                </div>
                <div class="form-grid">
                    <div class="field field-full">
                        <label for="college">College name <span class="required-mark">*</span></label>
                        <input type="text" id="college" name="college" placeholder="Your current or previous college" maxlength="120" required>
                    </div>
                    <div class="field">
                        <label for="course">Course / department <span class="required-mark">*</span></label>
                        <select id="course" name="course" required>
                            <option value="">Select a course</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Electronics and Communication">Electronics and Communication</option>
                            <option value="Electrical Engineering">Electrical Engineering</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Business Administration">Business Administration</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="semester">Current semester <span class="required-mark">*</span></label>
                        <select id="semester" name="semester" required>
                            <option value="">Select semester</option>
                            <option value="1">Semester 1</option><option value="2">Semester 2</option>
                            <option value="3">Semester 3</option><option value="4">Semester 4</option>
                            <option value="5">Semester 5</option><option value="6">Semester 6</option>
                            <option value="7">Semester 7</option><option value="8">Semester 8</option>
                        </select>
                    </div>
                    <div class="field field-full">
                        <label for="cgpa">Previous semester CGPA <span class="required-mark">*</span></label>
                        <input type="number" id="cgpa" name="cgpa" placeholder="e.g. 8.25" min="0" max="10" step="0.01" inputmode="decimal" required>
                        <small class="field-hint">Enter a value from 0.00 to 10.00.</small>
                    </div>
                </div>
            </section>

            <section class="form-section" aria-labelledby="additional-heading">
                <div class="section-heading">
                    <span class="section-number">03</span>
                    <div><h2 id="additional-heading">Additional information</h2><p>What do you enjoy learning or doing?</p></div>
                </div>
                <fieldset class="field language-field">
                    <legend>Programming languages known <span class="required-mark">*</span></legend>
                    <p class="field-hint">Choose at least one.</p>
                    <div class="choice-row language-choices">
                        <label class="choice"><input type="checkbox" name="languages[]" value="C"><span>C</span></label>
                        <label class="choice"><input type="checkbox" name="languages[]" value="C++"><span>C++</span></label>
                        <label class="choice"><input type="checkbox" name="languages[]" value="Java"><span>Java</span></label>
                        <label class="choice"><input type="checkbox" name="languages[]" value="Python"><span>Python</span></label>
                        <label class="choice"><input type="checkbox" name="languages[]" value="JavaScript"><span>JavaScript</span></label>
                        <label class="choice"><input type="checkbox" name="languages[]" value="PHP"><span>PHP</span></label>
                        <label class="choice"><input type="checkbox" name="languages[]" value="Other"><span>Other</span></label>
                    </div>
                </fieldset>
                <div class="field field-full hobbies-field">
                    <label for="hobbies">Hobbies / interests <span class="optional-label">Optional</span></label>
                    <textarea id="hobbies" name="hobbies" rows="3" placeholder="For example: reading, sports, music, volunteering..." maxlength="500"></textarea>
                </div>
            </section>

            <div class="form-footer">
                <p class="privacy-note"><span aria-hidden="true">🔒</span> Your details are only used for this registration demonstration.</p>
                <div class="button-row">
                    <button type="reset" class="button button-secondary">Reset form</button>
                    <button type="submit" class="button button-primary">Submit application <span aria-hidden="true">→</span></button>
                </div>
            </div>
        </form>
        <footer class="site-footer">© 2026 Northstar College · Student Registration</footer>
    </main>

    <!-- jQuery is used by js/script.js for form validation and confirmation. Internet is required for this CDN file. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>
