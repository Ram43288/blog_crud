<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

include 'includes/db.php';
include 'includes/header.php';

$query = "SELECT * FROM posts ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>All Posts</h2>

        <a href="create.php" class="btn btn-success">
            Add New Post
        </a>
    </div>

    <div class="card p-3">

        <table class="table table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            <?php
            if(mysqli_num_rows($result) > 0)
            {
                while($row = mysqli_fetch_assoc($result))
                {
            ?>

                <tr>

                    <td>
                        <?php echo $row['id']; ?>
                    </td>

                    <td>
                        <?php echo $row['title']; ?>
                    </td>

                    <td>
                        <?php echo $row['content']; ?>
                    </td>

                    <td>
                        <?php echo $row['created_at']; ?>
                    </td>

                    <td>

                        <a href="edit.php?id=<?php echo $row['id']; ?>"
                           class="btn btn-warning btn-sm">
                           Edit
                        </a>

                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this post?')">
                           Delete
                        </a>

                    </td>

                </tr>

            <?php
                }
            }
            else
            {
                echo "<tr>
                        <td colspan='5' class='text-center'>
                            No Posts Found
                        </td>
                      </tr>";
            }
            ?>

            </tbody>

        </table>

    </div>

</div>

<?php include 'includes/footer.php'; ?>