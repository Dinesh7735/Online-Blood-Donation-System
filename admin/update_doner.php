<?php 

 include 'dbcon1.php';


  $id=$_GET['id'];

  $available = $_GET['available'];
  if($available =='0')
{
	$status = 1;
}else
{
  $status = 0;
}

 $update = "UPDATE donor_register SET available='$status' WHERE id='$id'";
 $run = mysqli_query($conn,$update);
 if($run)
 {
 	header('Location:doner_list.php?id='.$id);
 }



