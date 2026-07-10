<?php

include "db.php";


$result=mysqli_query(
$conn,
"SELECT candidate,COUNT(*) total
FROM votes
GROUP BY candidate"
);


?>


<html>


<head>


<meta http-equiv="refresh" content="5">


</head>



<body>


<h1>Live Voting Result</h1>


<?php


while($row=mysqli_fetch_assoc($result)){


echo $row['candidate'];

echo " : ";

echo $row['total'];

echo "<br>";


}


?>


</body>


</html>