<?php 
include 'dbcon1.php';
if($_SERVER_REQUEST_METHOD='POST')
{

 
  if(isset($_FILES['fileToUpload']['name']))
  {
    $target_dir = "upload/";
    $img_name = $_FILES['fileToUpload']['name'];
    $target_file = $target_dir . basename($img_name);
    move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
       
  }
   $Email=$_POST['email'];
  $Password=$_POST['password'];
  $id=$_POST['id'];

 $Donor_name=$_POST['name'];
  $Phone_Number=$_POST['phone_number'];
  $Gender=$_POST['sex'];
  $Age=$_POST['age'];
  $Date_of_Donation=$_POST['dod'];
  $Blood_Group=$_POST['blood'];
  $Address=$_POST['address'];
  $City=$_POST['city'];
  $State=$_POST['state'];
  $date = date('Y-m-d');
  $time = date('h:i:s a');
	if($img_name!='')
	{
		 $sql="UPDATE donor_register
              SET name='$Donor_name',
              email='$Email',
              password='$Password',
              image='$img_name',
              phnumber='$Phone_Number',
              gender='$Gender',
              age='$Age',
              dod='$Date_of_Donation',
              bgroup='$Blood_Group',
              address='$Address',
              ctl='$City',
              state='$State'
              WHERE id='$id'";   
                  
	}
	else{
		 $sql="UPDATE donor_register
              SET name='$Donor_name',
              email='$Email',
              password='$Password',
              phnumber='$Phone_Number',
              gender='$Gender',
              age='$Age',
              dod='$Date_of_Donation',
              bgroup='$Blood_Group',
              address='$Address',
              ctl='$City',
              state='$State'
              WHERE id='$id'";

	}


 $result=mysqli_query($conn,$sql);
 if($result)
 {
   header("location:donor_profile.php?id=".$id);
   die();
  // echo "success";
 }
}
?>