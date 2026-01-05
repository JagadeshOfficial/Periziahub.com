<?php
session_start(); // Start the session at the beginning of the file
include('config/db.php'); // Include the database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  header('Content-Type: application/json'); // Send JSON response
  $response = []; // Prepare the response array

  if (isset($_POST['email']) && isset($_POST['password'])) { // Check for email and password
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // Corrected key name to 'password'

    // Query the database for matching credentials
    $query = mysqli_query($conn, "SELECT * FROM admin_login WHERE admin_email='$email' AND admin_pass='$password'");

    if ($query && mysqli_num_rows($query) > 0) {
      // Set session variables after successful login
      $_SESSION['email'] = $email; // Store email in the session
      $_SESSION['loggedin'] = true; // Track login status

      $response['status'] = 'success';
      $response['redirect'] = 'admin/admin_dashboard.php'; // Redirect URL
    } else {
      $response['status'] = 'error';
      $response['message'] = 'Invalid email or password';
    }
  } else {
    $response['status'] = 'error';
    $response['message'] = 'Missing email or password';
  }

  echo json_encode($response); // Send JSON response
  exit; // Terminate the script after handling the AJAX request
}
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Sign In</title>

  <!-- Bootstrap core CSS -->
  <link href="https://getbootstrap.com/docs/4.0/dist/assets/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Custom styles -->
  <link href="assets/css/signin.css" rel="stylesheet">
</head>

<body class="text-center">
  <form id="login_form" class="form-signin" method="POST">
    <img class="mb-4" src="https://getbootstrap.com/docs/4.0/assets/brand/bootstrap-solid.svg" alt="" width="72"
      height="72">
    <h1 class="h3 mb-3 font-weight-normal">Please sign in</h1>

    <!-- Email input -->
    <label for="inputEmail" class="sr-only">Email address</label>
    <input type="email" id="inputEmail" name="email" class="form-control" placeholder="Email address" required autofocus>

    <!-- Password input -->
    <label for="inputPassword" class="sr-only">Password</label>
    <input type="password" id="inputPassword" name="password" class="form-control" placeholder="Password" required>

    <!-- Submit button -->
    <button class="btn btn-lg btn-primary btn-block" type="submit">Sign In</button>
    <p class="mt-5 mb-3 text-muted">&copy; 2017-2018</p>
  </form>

  <script>
    $(document).ready(function() {
      // Attach submit event to the form
      $('#login_form').on('submit', function(e) {
        e.preventDefault(); // Prevent default form submission

        // Send form data using AJAX
        $.ajax({
          url: '', // Use the same page (PHP script)
          method: 'POST',
          data: $(this).serialize(), // Serialize form data
          dataType: 'json', // Expect JSON response
          success: function(response) {
            if (response.status === 'success') {
              alert('Login successful!');
              // Redirect to the dashboard or another page
              window.location.href = response.redirect;
            } else {
              alert(response.message || 'Login failed!');
            }
          },
          error: function() {
            alert('An error occurred. Please try again.');
          }
        });
      });
    });
  </script>
</body>

</html>
