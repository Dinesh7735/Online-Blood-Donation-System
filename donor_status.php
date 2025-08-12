<?php
include "dbcon1.php"; 
if(empty($_GET['id']))
{
	$id=$_GET['id'];
}
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	 <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" >
  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- Material Design Bootstrap -->
  <link href="css/mdb.min.css" rel="stylesheet">
  <!-- Your custom styles (optional) -->
  <link href="css/style.min.css?ver=1.4" rel="stylesheet">
</head>
<body>
    <form action="donor_profile.php" method="POST">
    	<input type="radio" name="status" value="0">Deactive
        <input type="radio" name="status" value="1">Active
        <input type="submit" name="submit">
    </form>
</body>
</html>