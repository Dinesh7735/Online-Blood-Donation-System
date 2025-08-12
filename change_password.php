<?php
include 'dbcon1.php';
$selId = "SELECT * FROM  donor_register";
$run = mysqli_query($conn,$selId);
$result = mysqli_num_rows($run);


 if(!empty($_POST))
 {
	if($_SERVER['REQUEST_METHOD']=='POST')
	{
		$opwd = trim($_POST['old_pwd']);
		$npwd = trim($_POST['new_pwd']);
		$cpwd = trim($_POST['con_pwd']);
		if($npwd==$cpwd)
		{
        $update_pwd = "UPDATE `donor_register` SET `password`='$npwd' WHERE `password`='$opwd'";
        $run = mysqli_query($conn,$update_pwd);

        if($run)
        {
        	$msg = "password update password!!! ";
        }
        else
        {
        	$msg = "password not Update!!!";
        }
      }

       else
        {
        	$msg = "Password Mismatch";
        }
	}
 } 
?> 
<!DOCTYPE html>
<html>
<head>
<title></title>
<!-- meta_tags-->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="connective login form a Flat Responsive Widget,Login form widgets, Sign up Web forms , Login signup Responsive web form,Flat Pricing table,Flat Drop downs,Registration Forms,News letter Forms,Elements" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Meta_tag_Keywords -->
<link href="css/style2.css" rel="stylesheet" type="text/css" media="all"><!--style_sheet-->
<link href="css/font-awesome.min2.css" rel="stylesheet" type="text/css" media="all"><!--font_awesome_icons-->
<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<!--web_fonts-->
<link href="//fonts.googleapis.com/css?family=Raleway:100,200,300,400,500,600,700,800,900&amp;subset=latin-ext" rel="stylesheet">
<!--//web_fonts-->
</head>
<body>
<div class="form">
<h1></h1>
	<div class="form-content">
		<form action="change_password.php" method="post">
			<div class="form-info">
				<h2>Change Password</h2>
			</div>
			<div class="form-info">
				<p style="color: white; text-align: center;"><?php if(!empty($msg)){ echo $msg;} ?></p>
			</div>
			
			<div class="pass-w3l">
			<!---728x90--->
			<span class="i2"><i class="fa fa-unlock" aria-hidden="true"></i></span>
				<input class="pass" type="password" name="old_pwd" placeholder="Old Password" required="">
			</div>
			<div class="pass-w3l">
			<!---728x90--->
			<span class="i2"><i class="fa fa-unlock" aria-hidden="true"></i></span>
				<input class="pass" type="password" name="new_pwd" placeholder="New Password" required="">
			</div>
			<div class="pass-w3l">
			<!---728x90--->
			<span class="i2"><i class="fa fa-unlock" aria-hidden="true"></i></span>
				<input class="pass" type="password" name="con_pwd" placeholder="Confirm Password" required="">
			</div>
			
			<div class="submit-agileits">
				<input class="login" type="submit" value="Update" >
			</div>
			
			
		</form>
	</div>
</div>
<!---728x90--->
<footer><a href="#"></a></footer>
<!---728x90--->
</body>
</html>