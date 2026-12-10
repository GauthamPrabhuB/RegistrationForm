
$(function () {

    // Display current year
    $('#year').text(new Date().getFullYear());

    // Form validation
    $('#registrationForm').on('submit', function (event) {

        let valid = true;

        // Clear previous errors
        $('.field-error').text('');
        $('.field input, .field select, .field textarea').removeClass('invalid');

        // Error display function
        function showError(id, message) {
            $('#' + id).addClass('invalid');
            $('#' + id).closest('.field').find('.field-error').text(message);
            valid = false;
        }

        // Get form values
        const name = $('#full_name').val().trim();
        const email = $('#email').val().trim();
        const phone = $('#phone').val().trim();

        // Validate full name
        if (name.length < 2) {
            showError('full_name', 'Enter your full name.');
        }

        // Validate email address
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            showError('email', 'Enter a valid email.');
        }

        // Validate phone number
        const phonePattern = /^[0-9+\-\s()]{7,20}$/;

        if (!phonePattern.test(phone)) {
            showError('phone', 'Enter a valid phone number.');
        }

        // Validate required fields
        ['dob', 'gender', 'course', 'qualification', 'address'].forEach(function (id) {

            if (!$('#' + id).val().trim()) {
                showError(id, 'This field is required.');
            }

        });

        // Validate declaration checkbox
        if (!$('#declaration').is(':checked')) {

            $('.declaration-error').text(
                'Please accept the declaration before submitting.'
            );

            valid = false;
        }

        // Prevent submission if validation fails
        if (!valid) {

            event.preventDefault();

            $('.invalid').first().trigger('focus');

        }

    });

    // Print application
    $('#printBtn').on('click', function () {

        window.print();

    });

});
