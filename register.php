<?php
//  $servername = "localhost";
// $username = "root";
// $password = "";
// $database="student";


// // Create connection
// $conn = new mysqli($servername,$username,$password,$database);

// // Check connection
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// } 
// echo "Connected successfully";
include'dbcon1.php';
date_default_timezone_set("Asia/Kolkata");
if($_SERVER['REQUEST_METHOD']=='POST')
{
	$Donor_Name=$_POST['name'];
	$Email=$_POST['email'];
	$Password=$_POST['password'];
	if(isset($_FILES['fileToUpload']['name']))
	{
    $target_dir = "upload/";
    $img_name = $_FILES['fileToUpload']['name'];

    if ($_FILES["fileToUpload"]["size"] > 100000) {
                
                alert("Sorry, your file is too large.");
                $uploadOk = 0;
                 
             }else{
    $target_file = $target_dir . basename($img_name);
    move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
    // header("Location:newregister.php");

    }
                    
       
	}
	$Phone_Number=$_POST['phone_number'];
	$Gender=$_POST['sex'];
	$Age=$_POST['age'];
	$Date_of_Donation=date('Y-m-d',strtotime($_POST['dod']));

	$Blood_Group=$_POST['blood'];
	$Address=$_POST['address'];
	$Location=$_POST['city'];
	$State=$_POST['state'];
	$date = date('Y-m-d');
	$time = date('h:i:s a');

	$CheckQry="SELECT * FROM donor_register WHERE phnumber='$Phone_Number'";
	$re=mysqli_query($conn,$CheckQry);
	$row=mysqli_num_rows($re);
	if($row > 0)
	{
		$msg = "Already Registred";
		header('Location:newregister.php?msg='.$msg);
	}
	else{
	$sql = "INSERT INTO donor_register(name, email, password,image,phnumber,gender,age,dod,bgroup,address,ctl,state,entry_time)
VALUES ('$Donor_Name','$Email','$Password','$img_name','$Phone_Number','$Gender','$Age','$Date_of_Donation','$Blood_Group','$Address','$Location','$State','$time')";
$Result=mysqli_query($conn,$sql);

if ($Result)
 {
	header("Location: loginindex.html");
	die();
}
 else
 {
  	header("Location: donorindex.html");
	die();
}
}
}
?>