$(document).ready(function() {
    $('#paymentForm').on('submit', function(event) {
        // Check if all required fields are filled
        var isValid = true;
        $('#paymentForm input[required]').each(function() {
            if ($(this).val() === '') {
                isValid = false;
                $(this).css('border', '2px solid red'); // Highlight empty fields
            } else {
                $(this).css('border', '1px solid #5C5470'); // Reset border
            }
        });

        if (!isValid) {
            event.preventDefault(); // Prevent form submission
            alert('Please fill out all required fields.');
        } else {
            event.preventDefault(); // Prevent default form submission to handle via AJAX

            $.post('payment.php', $('#paymentForm').serialize(), function(data) {
                // Show the popup notification on success
                $('#popupNotification').show();
            }).fail(function() {
                alert('Payment processing failed.');
            });
        }
    });

    // Handle popup close button
    $('#closePopup').on('click', function() {
        $('#popupNotification').hide();
        window.location.href = "../index.html"; // Redirect to homepage
    });
});
