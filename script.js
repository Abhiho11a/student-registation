/* Client-side form validation + localStorage history manager using jQuery. */
$(function () {
    const STORAGE_KEY = 'northstar_student_registrations';

    // --- 1. LocalStorage Helper Functions ---
    function loadSubmissions() {
        try {
            const raw = window.localStorage.getItem(STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (err) {
            console.error('Unable to read localStorage:', err);
            return [];
        }
    }

    function saveSubmissions(list) {
        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
        } catch (err) {
            console.error('Unable to write to localStorage:', err);
        }
    }

    function escapeHtml(value) {
        return $('<div>').text(value == null ? '' : String(value)).html();
    }

    // Save the validated submission exactly once (matched by unique submission_token ID)
    if (window.__NEW_SUBMISSION__ && window.__NEW_SUBMISSION__.id) {
        const existing = loadSubmissions();
        const alreadySaved = existing.some(function (item) {
            return item.id === window.__NEW_SUBMISSION__.id;
        });
        if (!alreadySaved) {
            existing.unshift(window.__NEW_SUBMISSION__);
            saveSubmissions(existing);
        }
    }

    // --- 2. Render Past Submissions Drawer ---
    const $drawer = $('#historyDrawer');
    const $historyList = $('#historyList');
    const $badge = $('#historyBadge');
    const $toggleBtn = $('#toggleHistoryBtn');
    const $clearBtn = $('#clearHistoryBtn');

    function renderHistory() {
        const items = loadSubmissions();
        $badge.text(items.length);
        $clearBtn.prop('hidden', items.length === 0);
        $historyList.empty();

        if (items.length === 0) {
            $historyList.html(
                '<div class="history-empty">' +
                '<p><strong>No saved submissions yet.</strong></p>' +
                '<p>Once you submit the registration form, a copy will appear here automatically.</p>' +
                '</div>'
            );
            return;
        }

        items.forEach(function (item, index) {
            const langs = Array.isArray(item.languages)
                ? item.languages.map(function (l) {
                      return '<span class="lang-tag">' + escapeHtml(l) + '</span>';
                  }).join('')
                : '';

            const hobbiesText = item.hobbies && item.hobbies.trim() !== ''
                ? escapeHtml(item.hobbies)
                : '<span class="muted-text">Not provided</span>';

            const cardHtml =
                '<article class="history-item" data-id="' + escapeHtml(item.id) + '">' +
                    '<div class="history-item-top">' +
                        '<div class="history-identity">' +
                            '<div class="history-title-row">' +
                                '<span class="history-index">#' + (items.length - index) + '</span>' +
                                '<h3>' + escapeHtml(item.full_name) + '</h3>' +
                                '<span class="cgpa-pill">CGPA ' + escapeHtml(item.cgpa) + '</span>' +
                            '</div>' +
                            '<p class="history-meta">' +
                                escapeHtml(item.course) + ' · Semester ' + escapeHtml(item.semester) +
                                ' · ' + escapeHtml(item.college) +
                            '</p>' +
                            '<p class="history-timestamp">Submitted: ' + escapeHtml(item.submitted_at) + '</p>' +
                        '</div>' +
                        '<div class="history-item-actions">' +
                            '<button type="button" class="button button-secondary button-sm js-toggle-details" aria-expanded="false">Details</button>' +
                            '<button type="button" class="button button-danger-outline button-sm js-delete-item" title="Remove this entry">Delete</button>' +
                        '</div>' +
                    '</div>' +
                    '<div class="history-tags">' + langs + '</div>' +
                    '<div class="history-details" hidden>' +
                        '<dl class="history-dl">' +
                            '<div><dt>Email</dt><dd>' + escapeHtml(item.email) + '</dd></div>' +
                            '<div><dt>Mobile</dt><dd>' + escapeHtml(item.mobile) + '</dd></div>' +
                            '<div><dt>Date of Birth</dt><dd>' + escapeHtml(item.dob) + '</dd></div>' +
                            '<div><dt>Gender</dt><dd>' + escapeHtml(item.gender) + '</dd></div>' +
                            '<div class="full-span"><dt>Address</dt><dd>' + escapeHtml(item.address) + '</dd></div>' +
                            '<div class="full-span"><dt>Hobbies</dt><dd>' + hobbiesText + '</dd></div>' +
                        '</dl>' +
                    '</div>' +
                '</article>';

            $historyList.append(cardHtml);
        });
    }

    function openDrawer() {
        renderHistory();
        $drawer.prop('hidden', false);
        $toggleBtn.attr('aria-expanded', 'true');
        $drawer[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function closeDrawer() {
        $drawer.prop('hidden', true);
        $toggleBtn.attr('aria-expanded', 'false');
    }

    $toggleBtn.on('click', function () {
        if ($drawer.prop('hidden')) {
            openDrawer();
        } else {
            closeDrawer();
        }
    });

    $('.js-open-history').on('click', function () {
        openDrawer();
    });

    $('#closeHistoryBtn').on('click', function () {
        closeDrawer();
    });

    // Expand/collapse individual record details
    $historyList.on('click', '.js-toggle-details', function () {
        const $btn = $(this);
        const $details = $btn.closest('.history-item').find('.history-details');
        const isHidden = $details.prop('hidden');
        $details.prop('hidden', !isHidden);
        $btn.attr('aria-expanded', String(isHidden)).text(isHidden ? 'Hide Details' : 'Details');
    });

    // Delete single record
    $historyList.on('click', '.js-delete-item', function () {
        const id = $(this).closest('.history-item').data('id');
        const updated = loadSubmissions().filter(function (item) {
            return item.id !== id;
        });
        saveSubmissions(updated);
        renderHistory();
    });

    // Clear all records
    $clearBtn.on('click', function () {
        if (window.confirm('Clear all saved student submissions from this browser?')) {
            saveSubmissions([]);
            renderHistory();
        }
    });

    // Initial badge count sync on page load
    renderHistory();

    // --- 3. Form Validation (only runs on index.php) ---
    const $form = $('#registrationForm');
    const $summary = $('#clientErrors');
    const $errorList = $('#errorList');

    if (!$form.length) return;

    function digitsOnly(value) {
        return value.replace(/\D/g, '');
    }

    function localToday() {
        const now = new Date();
        const pad = function (number) { return String(number).padStart(2, '0'); };
        return now.getFullYear() + '-' + pad(now.getMonth() + 1) + '-' + pad(now.getDate());
    }

    function showErrors(errors, firstInvalid) {
        $errorList.empty();
        errors.forEach(function (message) {
            $('<li>').text(message).appendTo($errorList);
        });
        $summary.prop('hidden', false);
        $summary[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (firstInvalid) {
            window.setTimeout(function () { firstInvalid.focus(); }, 250);
        }
    }

    $form.on('submit', function (event) {
        const errors = [];
        let firstInvalid = null;
        $form.find('.is-invalid').removeClass('is-invalid');

        function invalid(message, selector) {
            errors.push(message);
            if (selector) {
                const $field = $(selector);
                $field.addClass('is-invalid');
                if (!firstInvalid) firstInvalid = $field.get(0);
            }
        }

        const fullName = $.trim($('#full_name').val());
        const dob = $('#dob').val();
        const email = $.trim($('#email').val());
        const mobile = $.trim($('#mobile').val());
        const address = $.trim($('#address').val());
        const college = $.trim($('#college').val());
        const cgpaText = $('#cgpa').val();

        if (!fullName) invalid('Full name is required.', '#full_name');
        if (!dob) {
            invalid('Date of birth is required.', '#dob');
        } else if (dob > localToday()) {
            invalid('Date of birth cannot be in the future.', '#dob');
        }
        if (!$('input[name="gender"]:checked').length) {
            invalid('Please select a gender option.', 'input[name="gender"]');
        }
        if (!email) {
            invalid('Email address is required.', '#email');
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) {
            invalid('Please enter a valid email address.', '#email');
        }
        const mobileDigits = digitsOnly(mobile);
        if (!mobile) {
            invalid('Mobile number is required.', '#mobile');
        } else if (!/^[0-9+() .-]+$/.test(mobile) || mobileDigits.length < 10 || mobileDigits.length > 15) {
            invalid('Enter a valid mobile number containing 10 to 15 digits.', '#mobile');
        }
        if (!address) invalid('Address is required.', '#address');
        if (!college) invalid('College name is required.', '#college');
        if (!$('#course').val()) invalid('Please select a course / department.', '#course');
        if (!$('#semester').val()) invalid('Please select your current semester.', '#semester');
        if (cgpaText === '') {
            invalid('Previous semester CGPA is required.', '#cgpa');
        } else if (!Number.isFinite(Number(cgpaText)) || Number(cgpaText) < 0 || Number(cgpaText) > 10) {
            invalid('CGPA must be a number from 0 to 10.', '#cgpa');
        }
        if (!$('input[name="languages[]"]:checked').length) {
            invalid('Select at least one programming language.', 'input[name="languages[]"]');
        }

        if (errors.length) {
            event.preventDefault();
            showErrors(errors, firstInvalid);
            return;
        }

        $summary.prop('hidden', true);
    });

    $form.on('input change', 'input, select, textarea', function () {
        $(this).removeClass('is-invalid');
        if (!$form.find('.is-invalid').length) $summary.prop('hidden', true);
    });

    $form.on('reset', function () {
        window.setTimeout(function () {
            $form.find('.is-invalid').removeClass('is-invalid');
            $summary.prop('hidden', true);
            $errorList.empty();
        }, 0);
    });
});