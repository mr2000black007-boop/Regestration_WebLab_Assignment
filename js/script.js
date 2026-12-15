/* =========================================
   Assignment-2: Interactivity (jQuery + JS)
   ========================================= */

$(document).ready(function () {
    // 1. Auto current year (fallback if PHP date not available)
    // (PHP handles the year in the footer, but this covers static previews)

    // 2. Registration form client-side validation + AJAX submission
    $('#registration-form').on('submit', function (e) {
        e.preventDefault();

        var form = this;
        var $status = $('#form-status');
        var $submitBtn = $('#submit-btn');

        // Gather values
        var fullname = $('#fullname').val().trim();
        var email = $('#email').val().trim();
        var mobile = $('#mobile').val().trim();
        var dob = $('#dob').val();
        var gender = $('input[name="gender"]:checked').val();
        var course = $('#course').val();
        var address = $('#address').val().trim();
        var qualifications = $('#qualifications').val().trim();

        // Reset errors
        $('.error-msg').text('');
        $('#fullname, #email, #mobile, #dob, #course, #address').css('border-color', '');
        $('input[name="gender"]').closest('.radio-group').find('label').css('color', '');

        var isValid = true;
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        var mobileRegex = /^[6-9]\d{9}$/;
        var today = new Date().toISOString().split('T')[0];

        if (fullname === '' || fullname.length < 3) {
            $('#err-fullname').text('Full name is required (min 3 chars).');
            $('#fullname').css('border-color', '#dc2626');
            isValid = false;
        }

        if (email === '') {
            $('#err-email').text('Email is required.');
            $('#email').css('border-color', '#dc2626');
            isValid = false;
        } else if (!emailRegex.test(email)) {
            $('#err-email').text('Please enter a valid email address.');
            $('#email').css('border-color', '#dc2626');
            isValid = false;
        }

        if (mobile === '') {
            $('#err-mobile').text('Mobile number is required.');
            $('#mobile').css('border-color', '#dc2626');
            isValid = false;
        } else if (!mobileRegex.test(mobile)) {
            $('#err-mobile').text('Enter a valid 10-digit mobile number.');
            $('#mobile').css('border-color', '#dc2626');
            isValid = false;
        }

        if (dob === '') {
            $('#err-dob').text('Date of birth is required.');
            $('#dob').css('border-color', '#dc2626');
            isValid = false;
        } else if (dob > today) {
            $('#err-dob').text('Date of birth cannot be in the future.');
            $('#dob').css('border-color', '#dc2626');
            isValid = false;
        }

        if (!gender) {
            $('#err-gender').text('Please select a gender.');
            $('input[name="gender"]').closest('.radio-group').find('label').css('color', '#dc2626');
            isValid = false;
        }

        if (course === '') {
            $('#err-course').text('Please select a course / program.');
            $('#course').css('border-color', '#dc2626');
            isValid = false;
        }

        if (address === '' || address.length < 5) {
            $('#err-address').text('Please enter a valid address.');
            $('#address').css('border-color', '#dc2626');
            isValid = false;
        }

        if (!isValid) {
            return;
        }

        // Submit via AJAX to process.php
        $submitBtn.prop('disabled', true).text('Submitting...');

        var formData = new FormData(form);

        $.ajax({
            url: 'process.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    $status.removeClass('error').addClass('success').text(response.message).slideDown(200);
                    setTimeout(function () {
                        window.location.href = 'display.php';
                    }, 800);
                } else {
                    $status.removeClass('success').addClass('error').text(response.message).slideDown(200);
                    $submitBtn.prop('disabled', false).text('Submit Application');
                }
            },
            error: function () {
                $status.removeClass('success').addClass('error').text('Server error. Please try again.').slideDown(200);
                $submitBtn.prop('disabled', false).text('Submit Application');
            }
        });
    });

    // 3. Clear status message on user interaction
    $('#registration-form input, #registration-form select, #registration-form textarea, #registration-form input[type="radio"]').on('input change', function () {
        $('#form-status').slideUp(200);
    });
});
