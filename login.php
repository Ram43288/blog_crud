<?php
session_start();
include 'includes/db.php';

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE username='$username'"
    );

    if(mysqli_num_rows($result) > 0)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password']))
        {
            $_SESSION['user'] = $user['username'];

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            $message = "Invalid Password!";
        }
    }
    else
    {
        $message = "User Not Found!";
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="auth-box">

        <h2 class="text-center mb-4">
            User Login
        </h2>

        <?php
        if(isset($message))
        {
            echo "<div class='alert alert-danger'>$message</div>";
        }
        ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">
                    Username
                </label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required>
            </div>

            <button
                type="submit"
                name="login"
                class="btn btn-success w-100">
                Login
            </button>

            <p class="mt-3 text-center">
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

        </form>

    </div>
</div>

<?php include 'includes/footer.php'; ?>