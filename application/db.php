<?php


$conn = mysqli_connect(
"localhost",
"voteuser",
"password123",
"voting"
);


if(!$conn){

die("Database Connection Failed");

}


?>