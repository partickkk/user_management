<?php 
session_start();

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SESSION['is_admin'] !== 1) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
        <a class="navbar-brand fw-bold" href="index.php">User Management</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <a href="index.php" class="btn btn-outline-light me-2">Home</a>
            <a href="logout.php" class="btn btn-warning text-dark">Logout</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?> 👋</h2>

        <div class="mb-4">
            <label for="searchField" class="form-label fw-semibold">Search User</label>
            <div class="input-group">
                <input type="text" class="form-control" id="searchField" placeholder="Type a name to search...">
                <button class="btn btn-primary" id="searchButton">Search</button>
                <button class="btn btn-outline-secondary" id="clearSearchButton">Clear</button>
                <button class="btn btn-success ms-auto" id="addUserButton" data-bs-toggle="modal" data-bs-target="#addUserModal">+ Add User</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Is Admin</th>
                        <th>Date Added</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <!-- Dynamic rows go here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal: Add User -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-2">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-semibold" id="addUserLabel">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form onsubmit="registerUser(event, 'all_users.php')" id="addUserForm" class="p-3">
                    <div class="mb-3">
                        <label for="usernameField" class="form-label">Username</label>
                        <input type="text" class="form-control" id="usernameField" name="username" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="firstnameField" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="firstnameField" name="firstname" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="lastnameField" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="lastnameField" name="lastname" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="roleField" class="form-label">User Role</label>
                        <select class="form-select" id="roleField" name="role" required>
                            <option value="" disabled selected>Select Role</option>
                            <option value="0">User</option>
                            <option value="1">Admin</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="passwordField" class="form-label">Password</label>
                            <input type="password" class="form-control" id="passwordField" name="password" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirmPasswordField" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirmPasswordField" name="confirmPassword" required>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">Add User</button>
                        <button type="button" class="btn btn-outline-danger ms-2" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="scripts/script.js"></script>
    <script src="scripts/register.js"></script>
</body>
</html>
