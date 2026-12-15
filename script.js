/* jQuery client-side validation. PHP independently validates the submission. */
$(function () {
    const $form = $('#registrationForm');
    const $summary = $('#clientErrors');
    const $errorList = $('#errorList');

    if (!$form.length) return;

    function digitsOnly(value) {
        return value.replace(/\D/g, '');
    }

    function localToday() {
        const now = new Date();
        const pad = function (number) {
            return String(number).padStart(2, '0');
        };

        return now.getFullYear() + '-' +
            pad(now.getMonth() + 1) + '-' +
            pad(now.getDate());
    }

    function showErrors(errors, firstInvalid) {
        $errorList.empty();

        errors.forEach(function (message) {
            $('<li>').text(message).appendTo($errorList);
        });

        $summary.prop('hidden', false);
        $summary[0].scrollIntoView({ behavior: 'smooth', block: 'center' });

        if (firstInvalid) {
            window.setTimeout(function () {
                firstInvalid.focus();
            }, 250);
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

                if (!firstInvalid) {
                    firstInvalid = $field.get(0);
                }
            }
        }

        const fullName = $.trim($('#full_name').val());
        const dob = $('#dob').val();
        const email = $.trim($('#email').val());
        const mobile = $.trim($('#mobile').val());
        const address = $.trim($('#address').val());
        const college = $.trim($('#college').val());
        const cgpaText = $('#cgpa').val();

        if (!fullName) {
            invalid('Full name is required.', '#full_name');
        }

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
        } else if (
            !/^[0-9+() .-]+$/.test(mobile) ||
            mobileDigits.length < 10 ||
            mobileDigits.length > 15
        ) {
            invalid('Enter a valid mobile number containing 10 to 15 digits.', '#mobile');
        }

        if (!address) {
            invalid('Address is required.', '#address');
        }

        if (!college) {
            invalid('College name is required.', '#college');
        }

        if (!$('#course').val()) {
            invalid('Please select a course / department.', '#course');
        }

        if (!$('#semester').val()) {
            invalid('Please select your current semester.', '#semester');
        }

        if (cgpaText === '') {
            invalid('Previous semester CGPA is required.', '#cgpa');
        } else if (
            !Number.isFinite(Number(cgpaText)) ||
            Number(cgpaText) < 0 ||
            Number(cgpaText) > 10
        ) {
            invalid('CGPA must be a number from 0 to 10.', '#cgpa');
        }

        if (!$('input[name="languages[]"]:checked').length) {
            invalid(
                'Select at least one programming language.',
                'input[name="languages[]"]'
            );
        }

        if (errors.length) {
            event.preventDefault();
            showErrors(errors, firstInvalid);
            return;
        }

        $summary.prop('hidden', true);

        if (!window.confirm('Your details look complete. Submit your application now?')) {
            event.preventDefault();
        }
    });

    $form.on('input change', 'input, select, textarea', function () {
        $(this).removeClass('is-invalid');

        if (!$form.find('.is-invalid').length) {
            $summary.prop('hidden', true);
        }
    });

    $form.on('reset', function () {
        window.setTimeout(function () {
            $form.find('.is-invalid').removeClass('is-invalid');
            $summary.prop('hidden', true);
            $errorList.empty();
        }, 0);
    });
});
