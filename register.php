<?php

include "config.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = htmlspecialchars(trim($_POST['username']));

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $role = $_POST['role'];

    if (!in_array($role, ['student', 'admin'], true)) {
        $msg = '<div class="alert alert-danger">Invalid role!</div>';
    } else {
        try {

            $sql = "INSERT INTO users (username, password, role)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $username,
                $password,
                $role
            ]);

            $msg = "<div class='alert alert-success'>
                    Registration successful!
                    <a href='login.php'>Login here</a>
                    </div>";

        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {
                $msg = "<div class='alert alert-danger'>
                        Username already exists!
                        </div>";
            } else {
                $msg = "<div class='alert alert-danger'>
                        Registration failed!
                        </div>";
            }

        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card mx-auto p-4 shadow" style="max-width:450px">

        <h2 class="text-center mb-4">Register</h2>

        <?php echo $msg; ?>

        <form method="POST">

            <div class="mb-3">
                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">

                <label>Role</label>

                <select name="role" class="form-control">

                    <option value="student">Student</option>
                    <option value="admin">Admin</option>

                </select>

            </div>

            <button type="submit"
                    class="btn btn-success w-100">

                Register

            </button>

        </form>

        <p class="text-center mt-3">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</div>

</body>
</html>
