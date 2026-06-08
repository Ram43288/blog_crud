<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

if(isset($_POST['save']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $query = "INSERT INTO posts(title, content)
              VALUES('$title', '$content')";

    if(mysqli_query($conn, $query))
    {
        header("Location: index.php");
        exit();
    }
}

include 'includes/header.php';
?>

<div class="container mt-5">

    <div class="card p-4">

        <h2 class="text-center mb-4">
            Create New Post
        </h2>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">
                    Post Title
                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Post Content
                </label>

                <textarea
                    name="content"
                    class="form-control"
                    rows="5"
                    required></textarea>
            </div>

            <button
                type="submit"
                name="save"
                class="btn btn-success">
                Save Post
            </button>

            <a href="dashboard.php"
               class="btn btn-secondary">
               Back
            </a>

        </form>

    </div>

</div>

<?php include 'includes/footer.php'; ?>