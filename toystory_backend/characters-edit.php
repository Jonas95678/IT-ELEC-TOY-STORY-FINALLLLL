<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Character | Toy Story Admin</title>
    <?php include("css.php");?>
<?php 
    session_start();
    if( !isset($_SESSION['username']) ) {
        header("Location: login.php");
        exit();
    }
    include("conn.php");
    $id=$_GET['sid'];
    $query=mysqli_query($conn, "SELECT * from $tablecharacters WHERE id='$id'");
    $row=mysqli_fetch_array($query);

        $id = $row['id'];
        $name = $row['name'];
        $role = $row['role'];
        $quote = $row['quote'];
        $description = $row['description'];
        $image_path = $row['image_path'];
        $card_class = $row['card_class'];
?>
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="fa-solid fa-pen-to-square me-2"></i>Edit Character</h4>
            </div>
            <div class="card-body">
                <form name="frminfo" action="" method="POST">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($name);?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <input type="text" class="form-control" id="role" name="role" value="<?php echo htmlspecialchars($role);?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="quote" class="form-label">Quote</label>
                        <input type="text" class="form-control" id="quote" name="quote" value="<?php echo htmlspecialchars($quote);?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($description);?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_path" class="form-label">Image Path</label>
                        <input type="text" class="form-control" id="image_path" name="image_path" value="<?php echo htmlspecialchars($image_path);?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="card_class" class="form-label">Card Class</label>
                        <input type="text" class="form-control" id="card_class" name="card_class" value="<?php echo htmlspecialchars($card_class);?>" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fa-solid fa-floppy-disk me-1"></i>UPDATE
                        </button>
                        <a href="characters-index.php" class="btn btn-secondary">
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
    
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $role = mysqli_real_escape_string($conn, $_POST['role']);
        $quote = mysqli_real_escape_string($conn, $_POST['quote']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        $image_path = mysqli_real_escape_string($conn, $_POST['image_path']);
        $card_class = mysqli_real_escape_string($conn, $_POST['card_class']);

        mysqli_query($conn, "UPDATE $tablecharacters SET name = '$name', role = '$role',
        quote = '$quote', description = '$description', image_path = '$image_path', card_class = '$card_class' WHERE id ='$id'");

        $_SESSION['status'] = "Character Successfully Updated!";
        header('location:characters-index.php');
    }
    ?>
    <?php include("js.php");?>

</body>
</html>
