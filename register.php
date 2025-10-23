<?php 
session_start();

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

  <div class="card shadow-lg border-0" style="max-width: 420px; width: 100%;">
    <div class="card-body p-4">
      <h3 class="text-center mb-4">Create an Account</h3>

      <form onsubmit="registerUser(event, 'login.php')" id="registerForm">

        <div class="mb-3">
          <label for="usernameField" class="form-label fw-semibold">Username</label>
          <input type="text" class="form-control" id="usernameField" name="username" required>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="firstnameField" class="form-label fw-semibold">First Name</label>
            <input type="text" class="form-control" id="firstnameField" name="firstname" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="lastnameField" class="form-label fw-semibold">Last Name</label>
            <input type="text" class="form-control" id="lastnameField" name="lastname" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="roleField" class="form-label fw-semibold">User Role</label>
          <select class="form-select" id="roleField" name="role" required>
            <option value="" selected disabled>Select user role</option>
            <option value="0">User</option>
            <option value="1">Admin</option>
          </select>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="passwordField" class="form-label fw-semibold">Password</label>
            <input type="password" class="form-control" id="passwordField" name="password" required>
          </div>
          <div class="col-md-6 mb-3">
            <label for="confirmPasswordField" class="form-label fw-semibold">Confirm Password</label>
            <input type="password" class="form-control" id="confirmPasswordField" name="confirmPassword" required>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
          <small>Already registered? <a href="login.php" class="link-primary text-decoration-none">Login here</a></small>
          <button type="submit" class="btn btn-primary px-4">Register</button>
        </div>
      </form>
    </div>
  </div>

  <script src="scripts/register.js"></script>
</body>
</html>
