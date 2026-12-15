<?php
// Registration form. The form submits to process.php using POST.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online student registration form for Bit College">
    <title>Student Registration | Bit College</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="page-shell">
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Bit College registration home">
            <span class="brand-mark" aria-hidden="true">B<span>.</span></span>
            <span class="brand-wordmark">
                <strong>bit college</strong>
                <small>LEARN · BUILD · BECOME</small>
            </span>
        </a>
        <div class="header-right">
            <span class="portal-status"><i></i> Admissions portal</span>
            <span class="header-divider"></span>
            <span class="secure-label">Student application</span>
        </div>
    </header>

    <section class="hero" aria-labelledby="page-title">
        <div class="hero-copy">
            <p class="hero-kicker"><span></span> YOUR NEXT CHAPTER</p>
            <h1 id="page-title">Big ideas start<br>with <em>one step.</em></h1>
            <p class="hero-description">
                Tell us a little about yourself and your academic journey.
                Your future at Bit College begins here.
            </p>
            <div class="hero-meta">
                <span class="hero-spark" aria-hidden="true">✦</span>
                <span>About 3 minutes</span>
                <b aria-hidden="true">·</b>
                <span>Required fields marked <strong>*</strong></span>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <div class="visual-orbit orbit-a"></div>
            <div class="visual-orbit orbit-b"></div>
            <div class="visual-dot dot-a"></div>
            <div class="visual-dot dot-b"></div>
            <div class="visual-card">
                <div class="visual-card-head">
                    <span class="mini-logo">B.</span>
                    <span class="mini-status"><i></i> READY TO BEGIN</span>
                </div>
                <div class="visual-card-content">
                    <div class="visual-lines">
                        <span></span><span></span><span></span>
                    </div>
                    <div class="visual-avatar">✦</div>
                    <div class="visual-graphic">
                        <svg viewBox="0 0 190 100" focusable="false">
                            <path class="svg-back" d="M0 91 47 43l27 28 35-51 55 71H0Z"/>
                            <path class="svg-front" d="m57 91 43-46 49 46H57Z"/>
                            <path class="svg-paper" d="M78 23h36a6 6 0 0 1 6 6v48H72V29a6 6 0 0 1 6-6Z"/>
                            <path class="svg-paper-line" d="M82 39h33M82 48h27M82 57h22"/>
                            <path class="svg-cap" d="m63 31 33-14 34 14-34 15-33-15Z"/>
                            <path class="svg-tassel" d="M130 31v17m0 0h-5"/>
                            <circle class="svg-star" cx="40" cy="27" r="3"/>
                            <circle class="svg-star" cx="159" cy="48" r="2"/>
                        </svg>
                    </div>
                </div>
                <div class="visual-card-foot">
                    <div><strong>Your story starts here.</strong><span>Make room for what’s next.</span></div>
                    <span class="visual-arrow">↗</span>
                </div>
            </div>
            <div class="floating-note"><span>✓</span> A brighter future, one step at a time</div>
        </div>
    </section>

    <form id="registrationForm" class="form-card" action="process.php" method="post" novalidate>
        <div id="clientErrors" class="alert alert-error" role="alert" aria-live="polite" hidden>
            <strong>Please review the following:</strong>
            <ul id="errorList"></ul>
        </div>

        <section class="form-section" aria-labelledby="personal-heading">
            <div class="section-heading">
                <span class="section-number">01</span>
                <div>
                    <h2 id="personal-heading">Personal information</h2>
                    <p>First, let’s get to know you.</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="field field-full">
                    <label for="full_name">Full name <span class="required-mark">*</span></label>
                    <input type="text" id="full_name" name="full_name"
                           placeholder="e.g. Aanya Sharma" autocomplete="name"
                           maxlength="100" required>
                    <small class="field-hint">Use the name shown on your official documents.</small>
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
                    <input type="email" id="email" name="email"
                           placeholder="you@example.com" autocomplete="email"
                           maxlength="254" required>
                </div>

                <div class="field">
                    <label for="mobile">Mobile number <span class="required-mark">*</span></label>
                    <input type="tel" id="mobile" name="mobile"
                           placeholder="e.g. +91 98765 43210" autocomplete="tel"
                           maxlength="20" aria-describedby="mobile-hint" required>
                    <small class="field-hint" id="mobile-hint">Enter 10–15 digits. Spaces, +, and hyphens are okay.</small>
                </div>

                <div class="field field-full">
                    <label for="address">Address <span class="required-mark">*</span></label>
                    <textarea id="address" name="address" rows="3"
                              placeholder="House / street, city, state, PIN code"
                              maxlength="500" autocomplete="street-address" required></textarea>
                </div>
            </div>
        </section>

        <section class="form-section" aria-labelledby="academic-heading">
            <div class="section-heading">
                <span class="section-number">02</span>
                <div>
                    <h2 id="academic-heading">Academic information</h2>
                    <p>Share a little about your studies.</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="field field-full">
                    <label for="college">College name <span class="required-mark">*</span></label>
                    <input type="text" id="college" name="college"
                           placeholder="Your current or previous college"
                           maxlength="120" required>
                </div>

                <div class="field">
                    <label for="course">Course / department <span class="required-mark">*</span></label>
                    <select id="course" name="course" required>
                        <option value="">Choose your course</option>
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
                        <option value="">Choose semester</option>
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                        <option value="3">Semester 3</option>
                        <option value="4">Semester 4</option>
                        <option value="5">Semester 5</option>
                        <option value="6">Semester 6</option>
                        <option value="7">Semester 7</option>
                        <option value="8">Semester 8</option>
                    </select>
                </div>

                <div class="field field-full">
                    <label for="cgpa">Previous semester CGPA <span class="required-mark">*</span></label>
                    <input type="number" id="cgpa" name="cgpa" placeholder="e.g. 8.25"
                           min="0" max="10" step="0.01" inputmode="decimal" required>
                    <small class="field-hint">Enter a value from 0.00 to 10.00.</small>
                </div>
            </div>
        </section>

        <section class="form-section" aria-labelledby="additional-heading">
            <div class="section-heading">
                <span class="section-number">03</span>
                <div>
                    <h2 id="additional-heading">A little more about you</h2>
                    <p>What do you enjoy learning or doing?</p>
                </div>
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
                <textarea id="hobbies" name="hobbies" rows="3"
                          placeholder="Reading, sports, music, volunteering..."
                          maxlength="500"></textarea>
            </div>
        </section>

        <div class="form-footer">
            <p class="privacy-note"><span aria-hidden="true">✦</span> Your details are used for this registration demonstration only.</p>
            <div class="button-row">
                <button type="reset" class="button button-secondary">Reset form</button>
                <button type="submit" class="button button-primary">Submit application <span aria-hidden="true">→</span></button>
            </div>
        </div>
    </form>

    <footer class="site-footer">© 2026 Bit College <span>·</span> Student Registration</footer>
</main>

<!-- jQuery powers the client-side interactions in js/script.js. Internet is needed for this CDN. -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
        crossorigin="anonymous"></script>
<script src="js/script.js"></script>
</body>
</html>
