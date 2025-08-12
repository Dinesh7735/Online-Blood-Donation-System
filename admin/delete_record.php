<?php 
include 'dbcon1.php';
if($_SERVER['REQUEST_METHOD'] == 'GET')
   {
	$id=$_GET['id'];
	$sql="DELETE FROM donor_register WHERE id='$id'";
	$result=mysqli_query($conn,$sql);
	if($result)
	{
		header('location:doner_list.php?id='.$id);
	}
	else{
		echo "Failed to Delete";
	}
}

?>