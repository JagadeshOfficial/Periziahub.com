$(document).ready(function () {
    $('#admin_login').on('submit', function (e) {
        e.preventDefault(); // Prevent default form submission

        var email = $("#email").val().trim();
        var pass = $("#pass").val().trim();

        if (email === "" || pass === "") {
            alert("Please enter both email and password.");
            return;
        }

        // Send the form data via AJAX
        $.ajax({
            url: 'admin_login.php', // Handle the request here
            method: 'POST',
            data: {
                email: email,
                pass: pass
            },
            dataType: 'json',
            success: function (response) {
                if (response.status === 'success') {
                    alert('Login successful!');
                    window.location.href = 'admin_dashboard.php'; // Redirect after successful login
                } else {
                    alert(response.message || 'Login failed!');
                }
            },
            error: function () {
                alert('An error occurred. Please try again.');
            }
        });
    });
});
