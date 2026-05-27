<?php 
session_start();
if( !isset($_SESSION['username']) ) {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == "POST") { 
    require_once "conn.php";

    $name       = mysqli_real_escape_string($conn, $_POST['name']);
    $role       = mysqli_real_escape_string($conn, $_POST['role']);
    $quote      = mysqli_real_escape_string($conn, $_POST['quote']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image_path = mysqli_real_escape_string($conn, $_POST['image_path']);
    $card_class = mysqli_real_escape_string($conn, $_POST['card_class']);

    mysqli_query($conn, "INSERT INTO $tablecharacters (name, role, quote, description, image_path, card_class) 
        VALUES ('$name', '$role', '$quote', '$description', '$image_path', '$card_class')");

    $_SESSION['status'] = "Character successfully added!";
    header('Location: characters-index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Character | Toy Story Admin</title>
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
                <h4 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i>Add Character</h4>
            </div>
            <div class="card-body">
                <form name="frminfo" action="" method="POST">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <input type="text" class="form-control" id="role" name="role" placeholder="e.g., The Cowboy Leader" required>
                    </div>

                    <div class="mb-3">
                        <label for="quote" class="form-label">Quote</label>
                        <input type="text" class="form-control" id="quote" name="quote" placeholder="e.g., You've got a friend in me!" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_path" class="form-label">Image Path</label>
                        <input type="text" class="form-control" id="image_path" name="image_path" placeholder="img/woody.jpg" required>
                    </div>

                    <div class="mb-3">
                        <label for="card_class" class="form-label">Card Class</label>
                        <input type="text" class="form-control" id="card_class" name="card_class" placeholder="e.g., woody" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-circle-plus me-1"></i>Add
                        </button>
                        <a href="characters-index.php" class="btn btn-secondary">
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
