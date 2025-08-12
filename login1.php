<?php
include'dbcon1.php';
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
	$Email=$_POST['email'];
	// $Branch=$_POST['branch'];
	$Password=$_POST['password'];
	// $Gender=$_POST['gender'];
	$sql= "SELECT *FROM donor_register WHERE email='$Email' AND password='$Password'";
$result=mysqli_query($conn,$sql);
$row=mysqli_num_rows($result);
$data=mysqli_fetch_assoc($result);

if($row==1) 
{
	header('location:donor_profile.php?id='.$data['id']);
}
else
{
	header('location:donorindex.html');
	// echo"login unsucessful";
}
 }
?>