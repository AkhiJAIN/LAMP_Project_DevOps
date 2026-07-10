<?php


include "db.php";


$candidate=$_POST['candidate'];



$query="
INSERT INTO votes(candidate)
VALUES('$candidate')
";


mysqli_query($conn,$query);



header("Location: results.php");


?>