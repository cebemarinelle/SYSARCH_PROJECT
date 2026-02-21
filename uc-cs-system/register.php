<?php
include "includes/db.php";

if (isset($_POST['register'])) {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname, username, email, password)
            VALUES ('$fullname', '$username', '$email', '$password')";

    if ($conn->query($sql)) {
        echo "<script>alert('Registration Successful');</script>";
    } else {
        echo "<script>alert('Error: Username or Email already exists');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card mx-auto" style="width:400px;">
        <div class="card-body">
            <h3 class="text-center">Register</h3>

            <form method="POST">
                <input type="text" name="fullname" class="form-control mb-2" placeholder="Full Name" required>
                <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                <button name="register" class="btn btn-primary w-100">Register</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>