<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie | Toy Story Admin</title>
    <?php include("css.php");?>
<?php 
    session_start();
    if( !isset($_SESSION['username']) ) {
        header("Location: login.php");
        exit();
    }
    include("conn.php");
    $id=$_GET['sid'];
    $query=mysqli_query($conn, "SELECT * from $tablelog WHERE id='$id'");
    $row=mysqli_fetch_array($query);

        $id = $row['id'];
        $title = $row['title'];
        $tagline = $row['tagline'];
        $year = $row['year'];
        $duration = $row['duration'];
        $rating = $row['rating'];
        $image_path = $row['image_path'];
        $description = $row['description'];
?>
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Movie</h4>
            </div>
            <div class="card-body">
                <form name="frminfo" action="" method="POST">

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($title);?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="tagline" class="form-label">Tagline</label>
                        <input type="text" class="form-control" id="tagline" name="tagline" value="<?php echo htmlspecialchars($tagline);?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" class="form-control" id="year" name="year" value="<?php echo htmlspecialchars($year);?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="duration" class="form-label">Duration</label>
                            <input type="text" class="form-control" id="duration" name="duration" value="<?php echo htmlspecialchars($duration);?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating (out of 10)</label>
                        <input type="step" step="0.1" min="0" max="10" class="form-control" id="rating" name="rating" value="<?php echo htmlspecialchars($rating);?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="image_path" class="form-label">Image Path</label>
                        <input type="text" class="form-control" id="image_path" name="image_path" value="<?php echo htmlspecialchars($image_path);?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($description);?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fa-solid fa-floppy-disk me-1"></i>UPDATE
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left me-1"></i>Back
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") { 
        require_once "conn.php";
    
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $tagline = mysqli_real_escape_string($conn, $_POST['tagline']);
        $year = mysqli_real_escape_string($conn, $_POST['year']);
        $duration = mysqli_real_escape_string($conn, $_POST['duration']);
        $rating = mysqli_real_escape_string($conn, $_POST['rating']);
        $image_path = mysqli_real_escape_string($conn, $_POST['image_path']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);

        mysqli_query($conn, "UPDATE $tablelog SET title = '$title', tagline = '$tagline',
        year = '$year', duration = '$duration', rating = '$rating', image_path = '$image_path', description = '$description' WHERE id ='$id'");

        $_SESSION['status'] = "Movie Successfully Updated!";
        header('location:index.php');
    }
    ?>
    <?php include("js.php");?>

</body>
</html>
