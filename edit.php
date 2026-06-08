<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

$id = $_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM posts WHERE id=$id"
);

$post = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    mysqli_query(
        $conn,
        "UPDATE posts
         SET title='$title',
             content='$content'
         WHERE id=$id"
    );

    header("Location: index.php");
    exit();
}

include 'includes/header.php';
?>

<div class="container mt-5">

    <div class="card p-4">

        <h2 class="text-center mb-4">
            Edit Post
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Title
                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="<?php echo $post['title']; ?>"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Content
                </label>

                <textarea
                    name="content"
                    class="form-control"
                    rows="5"
                    required><?php echo $post['content']; ?></textarea>

            </div>

            <button
                type="submit"
                name="update"
                class="btn btn-primary">
                Update Post
            </button>

            <a href="index.php"
               class="btn btn-secondary">
               Cancel
            </a>

        </form>

    </div>

</div>

<?php include 'includes/footer.php'; ?>