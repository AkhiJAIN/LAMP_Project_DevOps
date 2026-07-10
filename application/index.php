<html>

<head>

<title>DevOps Voting App</title>

</head>


<body>


<h1>Vote Your Favourite DevOps Tool</h1>


<form action="vote.php" method="POST">


<input type="radio" 
name="candidate" 
value="AWS">AWS


<br>


<input type="radio" 
name="candidate" 
value="Docker">Docker


<br>


<input type="radio"
name="candidate"
value="Kubernetes">Kubernetes


<br><br>


<button type="submit">

Vote

</button>


</form>


<a href="results.php">

View Results

</a>


</body>

</html>