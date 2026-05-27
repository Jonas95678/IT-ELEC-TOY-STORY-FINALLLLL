<?php 
session_start();
if( !isset($_SESSION['username']) ) {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == "POST") { 
    require_once "conn.php";

    $title      = mysqli_real_escape_string($conn, $_POST['title']);
    $tagline    = mysqli_real_escape_string($conn, $_POST['tagline']);
    $year       = mysqli_real_escape_string($conn, $_POST['year']);
    $duration   = mysqli_real_escape_string($conn, $_POST['duration']);
    $rating     = mysqli_real_escape_string($conn, $_POST['rating']);
    $image_path = mysqli_real_escape_string($conn, $_POST['image_path']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    mysqli_query($conn, "INSERT INTO $tablelog (title, tagline, year, duration, rating, image_path, description) 
        VALUES ('$title', '$tagline', '$year', '$duration', '$rating', '$image_path', '$description')");

    $_SESSION['status'] = "Movie successfully added!";
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie | Toy Story Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <?php include("css.php"); ?>
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fa-solid fa-film me-2"></i>Add Movie</h4>
            </div>
            <div class="card-body">
                <form name="frminfo" action="" method="POST">

                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="tagline" class="form-label">Tagline</label>
                        <input type="text" class="form-control" id="tagline" name="tagline" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" class="form-control" id="year" name="year" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="duration" class="form-label">Duration</label>
                            <input type="text" class="form-control" id="duration" name="duration" placeholder="e.g., 81 min" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating (out of 10)</label>
                        <input type="step" step="0.1" min="0" max="10" class="form-control" id="rating" name="rating" required>
                    </div>

                    <div class="mb-3">
                        <label for="image_path" class="form-label">Image Path</label>
                        <input type="text" class="form-control" id="image_path" name="image_path" placeholder="img/toystory1.webp" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-circle-plus me-1"></i>Add
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left me-1"></i>Back
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php include("js.php"); ?>
</body>
</html>
