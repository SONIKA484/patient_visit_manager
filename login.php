<?php

session_start();

include 'config/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];

    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE username = ?
            AND password = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $username,
        $password
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['user_id'];

        $_SESSION['username'] = $row['username'];

        $_SESSION['role'] = $row['role'];

        header("Location: index.php");

        exit();

    } else {

        $error = "Invalid Username or Password";
    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="card p-4 shadow-lg border-0 rounded-4">

                <h3 class="text-center mb-4">
                    Login
                </h3>

                <?php if($error != "") { ?>

                    <div class="alert alert-danger">

                        <?php echo $error; ?>

                    </div>

                <?php } ?>

                <form method="POST">

                    <div class="mb-3">

                        <label>
                            Username
                        </label>

                        <input type="text"
                               name="username"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">

                        Login

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>

</html>