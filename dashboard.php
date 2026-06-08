<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

include 'includes/db.php';
include 'includes/header.php';

$post_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM posts")
);

$user_count = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users")
);
?>

<div class="container mt-5">

    <h2 class="dashboard-title">
        Welcome, <?php echo $_SESSION['user']; ?>
    </h2>

    <div class="row mt-4">

        <div class="col-md-6">
            <div class="card p-4 text-center">
                <h4>Total Posts</h4>
                <h1><?php echo $post_count; ?></h1>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 text-center">
                <h4>Total Users</h4>
                <h1><?php echo $user_count; ?></h1>
            </div>
        </div>

    </div>

    <div class="mt-4">

        <a href="create.php" class="btn btn-success">
            Add New Post
        </a>

        <a href="index.php" class="btn btn-primary">
            View Posts
        </a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

</div>

<?php include 'includes/footer.php'; ?>