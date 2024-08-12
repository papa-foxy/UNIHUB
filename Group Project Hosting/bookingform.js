$(document).ready(function() {
    $('#bookingForm').on('submit', function(event) {
        event.preventDefault(); // Prevent default form submission

        var vname = $('#vname').val().trim();
        var sname = $('#sname').val().trim();
        var shopType = $('#type').val();  
        var address = $('#address').val().trim();
        var lot = $('#lot').val();

        if (vname === '' || sname === '' || shopType === '' || address === '' || lot === '') {
            alert('Please fill in all fields in the booking form.');
            return;
        }

        // Proceed with form submission
        var formData = $('#bookingForm').serialize();

        $.ajax({
            type: 'POST',
            url: 'addBook.php',
            data: formData,
            success: function(response) {
                console.log(response); // Log the response for debugging
                //alert('Your information has been submitted, proceed to payment form.');
                //window.location.href = 'http://localhost/dashboard/GROUP PROCJECT 264 FINALIZE/Booking Lot/payment.html'; // Redirect to payment.html
                                        
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText); // Log detailed error message
                alert('Error submitting the form. Please try again.');
            }
        });
    });
});
