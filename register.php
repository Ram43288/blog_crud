<?php
include 'includes/db.php';

if(isset($_POST['register']))
{
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,
        "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "Username already exists!";
    }
    else
    {
        mysqli_query($conn,
        "INSERT INTO users(username,password)
        VALUES('$username','$password')");

        header("Location: login.php");
        exit();
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="auth-box">

        <h2 class="text-center mb-4">
            User Registration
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
            name="register"
            class="btn btn-primary w-100">

            Register

            </button>

            <p class="mt-3 text-center">
                Already have an account?
                <a href="login.php">Login</a>
            </p>

        </form>

    </div>
</div>

<?php include 'includes/footer.php'; ?>