<?php
include'dbcon1.php';
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
	$Email=$_POST['email'];
	$Password=$_POST['password'];
	$sql= "SELECT * FROM admin_register WHERE reg_id='$Email' AND password='$Password'";
$result=mysqli_query($conn,$sql);
$row=mysqli_num_rows($result);
$data=mysqli_fetch_assoc($result);

if($row==1) 
{
	header('location:doner_list.php?id='.$data['id']);
}
else
{
	echo "unsucessful";
}
 }

?>