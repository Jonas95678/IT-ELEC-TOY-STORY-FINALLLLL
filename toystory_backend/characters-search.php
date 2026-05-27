<title>Search Characters | Toy Story Admin</title>
<?php include("css.php"); ?>
</head>
<?php

session_start();
if( !isset($_SESSION['username']) ) {
    header("Location: login.php");
    exit();
}
require_once "conn.php";

?>
<body class="bg-light">
<div class="container mt-4">
<form action="" method="post" class="card shadow-sm p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <a href="characters-index.php" class="link-danger link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">
                    <i class="fa-solid fa-house">&nbsp;&nbsp;Home</i>
                </a>
            </div>
            <div class="col">
                <input type="text" name="key" class="form-control" placeholder="Search characters..." maxlength="50" required />
            </div>
            <div class="col-auto">
                <input type="submit" name="search" id="search" class="btn btn-danger" value="SEARCH"/>
            </div>
        </div>
</form>

  <table class="table table-striped table-hover mb-0 card shadow-sm">
                <thead class="table-warning">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Quote</th>
                        <th>Image Path</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                     <?php
                        if(isset($_POST["search"])){

                        $key = $_POST['key'];

                        $sql = "SELECT * FROM $tablecharacters WHERE name LIKE '%$key%' OR role LIKE '%$key%' OR quote LIKE '%$key%'";
                        $results = mysqli_query($conn,$sql);
                        if ($results){
                        while($row = mysqli_fetch_array($results)){
                        $id = $row['id'];
                        $name = $row['name'];
                        $role = $row['role'];
                        $quote = $row['quote'];
                        $image_path = $row['image_path'];
                    ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $role; ?></td> 
                        <td><?php echo substr($quote, 0, 40); ?>...</td>
                        <td><?php echo $image_path; ?></td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="characters-edit.php?sid=<?php echo $id; ?>">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>

                            <a class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Are you sure you want to delete this record?');"
                               href="characters-delete.php?sid=<?php echo $id; ?>">
                                <i class="fa-regular fa-trash-can"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php } }}?>
                </tbody>
            </table>
</div>
<?php include("js.php"); ?>
