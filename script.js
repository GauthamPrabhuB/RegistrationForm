$(function () {
  $('#year').text(new Date().getFullYear());
  $('#registrationForm').on('submit', function (event) {
    let valid = true;
    $('.field-error').text('');
    $('.field input, .field select, .field textarea').removeClass('invalid');
    function showError(id, message) {
      $('#' + id).addClass('invalid');
      $('#' + id).closest('.field').find('.field-error').text(message);
      valid = false;
    }
    const name = $('#full_name').val().trim();
    const email = $('#email').val().trim();
    const phone = $('#phone').val().trim();
    if (name.length < 2) showError('full_name', 'Enter your full name.');
    if (!/^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/.test(email)) showError('email', 'Enter a valid email.');
    if (!/^[0-9+\\-\\s()]{7,20}$/.test(phone)) showError('phone', 'Enter a valid phone number.');
    ['dob','gender','course','qualification','address'].forEach(function(id) {
      if (!$('#' + id).val().trim()) showError(id, 'This field is required.');
    });
    if (!$('#declaration').is(':checked')) {
      $('.declaration-error').text('Please accept the declaration before submitting.');
      valid = false;
    }
    if (!valid) {
      event.preventDefault();
      $('.invalid').first().trigger('focus');
    }
  });
  $('#printBtn').on('click', function () { window.print(); });
});