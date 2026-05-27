<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "toystory_db";
$tablelog = "tblmovies";
$tablelogin = "tblusers";
$tablecharacters = "tblcharacters";

//connection string
$conn = mysqli_connect("$server", "$username", "$password", "$dbname")
or die("cannot connect to database");
if (mysqli_connect_error())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
?>
