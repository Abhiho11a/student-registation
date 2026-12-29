# Online Student Registration Application

A beginner-friendly college Programming Assignment 2 built with HTML5, CSS3, vanilla JavaScript, jQuery, and PHP 8+. It accepts a registration form over POST, validates it in the browser and again on the server, then displays a dynamically generated confirmation page. It does not use a database and does not save registrations.

## Folder structure

```text
student-registration/
├── index.php
├── process.php
├── css/
│   └── style.css
├── js/
│   └── script.js
└── README.md
```

## Files

- **`index.php`** — registration form markup, labels, fieldsets, select options, input types, and links to the CSS and JavaScript. Its form sends a POST request to `process.php`.
- **`process.php`** — accepts POST only, checks required values and allowed options, validates date, email, mobile number, and CGPA, and renders either a server-side error page or the successful registration details. User-submitted values are encoded with `htmlspecialchars()` before they are printed. It does not store data.
- **`css/style.css`** — responsive editorial-style layout, navy-and-warm-neutral palette, form controls, buttons, validation styles, and result cards. It uses system-font fallbacks and does not require external font assets.
- **`js/script.js`** — jQuery-powered client-side validation and error summary, plus a confirmation prompt before submitting. Server-side PHP validation remains authoritative.
- **`README.md`** — project overview, local setup, deployment guide, and test plan.

## Form behavior and validation

Required: full name, date of birth, gender, email, mobile number, address, college name, course, semester, CGPA, and at least one programming-language checkbox. Hobbies/interests is optional. Mobile numbers may contain spaces, `+`, parentheses, and hyphens, and must contain 10–15 digits. CGPA must be from 0 through 10.

Client-side checks help students catch mistakes early. Since browser checks can be bypassed, `process.php` checks the request method, required values, allowed radio/select/checkbox options, valid email/date, mobile digits, CGPA range, and field lengths independently. Displayed text is HTML-escaped to prevent markup injection.

## Run locally with XAMPP

1. Install XAMPP for your operating system. PHP 8 or later is recommended.
2. Copy the whole `student-registration` folder into XAMPP's `htdocs` directory. For example:
   - Windows: `C:\xampp\htdocs\student-registration\`
   - macOS: `/Applications/XAMPP/htdocs/student-registration/`
   - Linux: `/opt/lampp/htdocs/student-registration/`
3. Open the XAMPP Control Panel and click **Start** beside **Apache**. MySQL is not needed.
4. In a browser, visit `http://localhost/student-registration/` (or `http://localhost/student-registration/index.php`).
5. Complete the form and submit it. The browser first runs client validation and asks for confirmation; after confirmation, Apache runs `process.php` and displays a result page.
6. To test the direct-access case, visit `http://localhost/student-registration/process.php`. It should show a friendly message and a Back to Registration button, with an HTTP 405 status.

The form loads jQuery 3.7.1 from the official jQuery CDN, so an internet connection is needed for the jQuery client-side enhancements. PHP validation still protects the submission if client-side checks are unavailable. If you need offline testing, download a compatible jQuery 3.x release and change the script reference in `index.php` to its local file path.

## Cloud hosting with PHP (InfinityFree or another PHP host)

Do **not** use Netlify for this project: its standard static hosting does not execute PHP. Choose a host that explicitly supports PHP 8 or a compatible version and serves `.php` files through PHP.

1. Create an account with a PHP-compatible provider (for example, InfinityFree) and create/activate a hosting account and domain or subdomain.
2. Find the provider's file manager or FTP/SFTP details. Open its website document root (commonly `htdocs`, `public_html`, or a provider-specific equivalent).
3. Upload the **contents** of this project so the document root contains `index.php`, `process.php`, `css/`, and `js/`. Keep the folder names and relative paths unchanged. If you upload the enclosing directory instead, the site URL will include `/student-registration/`.
4. No database setup, PHP framework, or build step is needed. Ensure the host has PHP enabled and uses PHP 8+ if possible.
5. Open the assigned HTTPS URL and submit a valid test registration. Confirm that the successful page shows your submitted values and that invalid entries are rejected. Also try opening `/process.php` directly.
6. If PHP source code is shown instead of a rendered page, stop using that URL and contact the hosting provider: PHP has not been enabled for that site. Never publish this assignment on static-only hosting for PHP execution.

**Deployment status:** this project is prepared for deployment, but it has not been uploaded or deployed to a hosting provider.

## Manual test plan

Run these checks through the local Apache/PHP server; do not open the `.php` files directly from the filesystem.

| Test | How to test | Expected result |
|---|---|---|
| 1. Valid registration | Fill all required fields with valid values and choose one or more languages. Submit and confirm. | `process.php` shows **Registration Successful!**, all submitted details, selected languages, and hobbies (or “Not provided”). |
| 2. Empty required fields | Leave required fields blank and submit. | jQuery shows a validation summary and prevents the POST. If browser scripting is disabled/bypassed, PHP responds with a list of missing fields. |
| 3. Invalid email | Enter an invalid email (for example `student@`) and complete the rest. | Client-side validation blocks it; PHP also rejects a manually submitted invalid email. |
| 4. Invalid mobile | Enter letters or a number with fewer than 10 / more than 15 digits. | Client-side validation blocks it; PHP reports that the mobile number must contain 10–15 digits. |
| 5. No gender | Leave every gender radio button unselected. | Validation identifies Gender as required; PHP also rejects a POST without a valid gender. |
| 6. No programming languages | Leave every language checkbox unselected. | Validation requires at least one language; PHP also rejects a POST with none. |
| 7. Special characters | For example use `<script>alert('x')</script>` in a text field and submit otherwise valid details. | The result shows the characters as text; the markup is escaped and no script executes. |
| 8. Direct `process.php` access | Open the process URL without submitting the form. | A friendly “Submit the registration form” page with a back link is displayed; no registration data is shown. |

## Submission flow (practical-exam explanation)

1. The student enters personal, academic, and additional details in the HTML form on `index.php`.
2. The browser loads the local stylesheet and the jQuery script. On submit, `script.js` checks required fields, email, mobile format, radio selection, checkbox selection, date, and CGPA.
3. If a client-side check fails, JavaScript stops the request and displays a readable error list. If the checks pass, a confirmation prompt asks the student to proceed.
4. On confirmation, the form sends its values with the HTTP **POST** method to `process.php`.
5. PHP verifies that the request is POST, reads and trims text values, independently checks required values and permitted options, and validates email, date, mobile digits, and CGPA. No raw submitted text is trusted.
6. If invalid, PHP returns a styled error page with a list of problems and a link to the form. If valid, PHP builds an HTML confirmation page from that request's POST data.
7. Before output, user-provided text is passed through `htmlspecialchars()` (and multiline text is formatted with `nl2br()` after escaping). This prevents submitted HTML from being interpreted as page markup. The data is displayed but not stored.

## Technology requirement checklist

- [x] HTML5 form and appropriate input types / labels
- [x] CSS3 responsive design with a light background, white cards, blue buttons, spacing, borders, and subtle shadows
- [x] Vanilla JavaScript syntax with jQuery used for validation and interaction
- [x] PHP POST processing and independent server-side validation
- [x] Escaped user content in dynamic PHP output
- [x] Successful result page and back-to-registration link
- [x] Direct-access handling for `process.php`
- [x] No database, authentication, framework, or unnecessary service
- [x] XAMPP and PHP-hosting instructions included; no deployment is claimed
