
	<?php 
if(!empty($_GET['msg'])){
					$msg = $_GET['msg'];
					
	}
    ?>

<!-- <?php
include 'dbcon1.php';
if($_SERVER_REQUEST_METHOD='GET')
{
	$id=$_GET['id'];
}
$sql="SELECT * FROM donor_register WHERE id='$id'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
?> -->
<!DOCTYPE html>
<html lang="en">
<head>
<title></title>
<!-- Meta tag Keywords -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Perfect Match Register Form Responsive Widget,Login form widgets, Sign up Web forms , Login signup Responsive web form,Flat Pricing table,Flat Drop downs,Registration Forms,News letter Forms,Elements" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false);
function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Meta tag Keywords -->
<!-- css files -->
<link rel="stylesheet" href="css/newstyle.css" type="text/css" media="all" /> <!-- Style-CSS --> 
<link rel="stylesheet" href="css/jquery-ui.css" />
<!-- //css files -->
<!-- web-fonts -->
<link href="//fonts.googleapis.com/css?family=Tangerine:400,700" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=GFS+Neohellenic:400,400i,700,700i&amp;subset=greek" rel="stylesheet">

<link rel="stylesheet" href="//code.jquery.com/inline/1.12.1/themes/jquery-ui.css">
<link rel="stylesheet"  href="/resources/demos/sytyle.css">
<!-- //web-fonts -->
</head>
<style>
select#w3_country, .w3_modal_body_grid input[type="date"] {
    width: 55%;
    font-size: .9em;
    outline: none;
    border: 1px solid #fff;
    padding: .9em .7em;
    letter-spacing: 1px;
    color: #fff;
    background: rgba(0, 0, 0, 0.77);
    float: right;
}
</style>
<body style="height: 50px;">
	<center>
	<div class="center-container " style="background-image: url(img/blood1.jpg)! important;width: 100%;">
		<!--header-->
		<div class="binu">
			<h1 style="font-weight: bold ! important;font-size: 50px! important;color: white! important;">New Register Form</h1>

				<p style="color:white;padding: 8px;"><?php if(!empty($msg)) { echo $msg; } ?></p>
			
		</div>
		<!--//header-->
		<!--main-->
	<div class="agileits-register" style="margin: 5px 350px ! important;    font-size: 18px;
    width: 624px;">
		<form  method="POST" action="register.php" class="a" enctype="multipart/form-data" >
				<div class="w3_modal_body_grid">
					<span>Donor_Name:</span>
					<input type="text" id="name" name="name"  value="<?php echo $row['name'] ?>"placeholder=" Name" required=""/>
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid w3_modal_body_grid1">
					<span>Email_Id:</span>
					<input type="text" id="email" name="email" value="<?php echo $row['email'] ?>" placeholder="email@gmail.com" required="">
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid w3_modal_body_grid1">
					<span>Password </span>
					<input type="text" id="password" name="password" value="<?php echo $row['password'] ?>" placeholder="Password" required="">
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid w3_modal_body_grid1">
					<span>Upload_Image </span>
					<input type="file" id="name" name="fileToUpload" "placeholder="Image" title="" required="" style="    width: 293px;">
					<img scr="upload/<?php echo $row['image'] ?>">
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid w3_modal_body_grid1">
					<span>Phone_Number</span>
					<input type="text" id="phone_number" name="phone_number" value="<?php echo $row['phnumber'] ?>" placeholder="Phone Number" pattern="[0-9]{3}[0-9]{3}[0-9]{4}" required=""/>
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid" >
					<span>Gender:</span>
					<div class="w3_gender">
						<div class="colr ">
							<input <?php if ($row['gender']=='male') echo "checked"; ?> type="radio" name="sex" value="Male">Male
						</div>
						<div class="colr ">
							<input <?php if ($row['gender']=='male') echo "checked"; ?> type="radio" name="sex" value="female">female
						</div>
						
						<div class="colr">
							<input <?php if ($row['gender']=='other') echo "checked"; ?>type="radio" name="sex" value="Other">Other
						</div>
						<div class="clear"> </div>
					</div>
					<div class="clear"> </div>
		         </div>
				<div class="w3_modal_body_grid w3_modal_body_grid1">
					<span>Age</span>
					<!-- <input type="text" name="age" value="<?php echo $row['age'] ?>" placeholder="Age" required=""/> -->
					      <select name="age" style="    width: 366px; float: right; font-size: .9em;
    outline: none;
    border: 1px solid #fff;
    padding: .9em .7em;
    letter-spacing: 1px;
    color: #fff;
    background: rgba(0, 0, 0, 0.77);">
                                        <option <?php if($row['age'] == '18') echo "selected"; ?> value="18">18</option>
                                        <option <?php if($row['age'] == '19') echo "selected"; ?> value="19">19</option>
                                        <option <?php if($row['age'] == '20') echo "selected"; ?> value="20">20</option>
                                        <option <?php if($row['age'] == '21') echo "selected"; ?> value="21">21</option>
                                        <option <?php if($row['age'] == '22') echo "selected"; ?> value="22">22</option>
                                        <option <?php if($row['age'] == '23') echo "selected"; ?> value="23">23</option>
                                        <option <?php if($row['age'] == '24') echo "selected"; ?> value="24">24</option>
                                        <option <?php if($row['age'] == '25') echo "selected"; ?> value="25">25</option>
                                        <option <?php if($row['age'] == '26') echo "selected"; ?> value="26">26</option>
                                        <option <?php if($row['age'] == '27') echo "selected"; ?> value="27">27</option>
                                        <option <?php if($row['age'] == '28') echo "selected"; ?> value="28">28</option>
                                        <option <?php if($row['age'] == '29') echo "selected"; ?> value="29">29</option>
                                        <option <?php if($row['age'] == '30') echo "selected"; ?> value="31">31</option>
                                        <option <?php if($row['age'] == '31') echo "selected"; ?> value="31">31</option>
                                        <option <?php if($row['age'] == '32') echo "selected"; ?> value="32">32</option>
                                        <option <?php if($row['age'] == '33') echo "selected"; ?> value="33">33</option>
                                        <option <?php if($row['age'] == '34') echo "selected"; ?> value="34">34</option>
                                        <option <?php if($row['age'] == '35') echo "selected"; ?> value="35">35</option>
                                        <option <?php if($row['age'] == '36') echo "selected"; ?> value="36">36</option>
                                        <option <?php if($row['age'] == '37') echo "selected"; ?> value="37">37</option>
                                        <option <?php if($row['age'] == '38') echo "selected"; ?> value="38">38</option>
                                        <option <?php if($row['age'] == '39') echo "selected"; ?> value="39">39</option>
                                        <option <?php if($row['age'] == '40') echo "selected"; ?> value="40">40</option>
                                        <option <?php if($row['age'] == '41') echo "selected"; ?> value="41">41</option>
                                        <option <?php if($row['age'] == '42') echo "selected"; ?> value="42">42</option>
                                        <option <?php if($row['age'] == '43') echo "selected"; ?> value="43">43</option>
                                        <option <?php if($row['age'] == '44') echo "selected"; ?> value="44">44</option>
                                        <option <?php if($row['age'] == '45') echo "selected"; ?> value="45">45</option>
                                        <option <?php if($row['age'] == '46') echo "selected"; ?> value="46">46</option>
                                        <option <?php if($row['age'] == '47') echo "selected"; ?> value="47">47</option>
                                        <option <?php if($row['age'] == '48') echo "selected"; ?> value="48">48</option>
                                        <option <?php if($row['age'] == '49') echo "selected"; ?> value="49">49</option>
                                        <option <?php if($row['age'] == '50') echo "selected"; ?> value="50">50</option>
                                        <option <?php if($row['age'] == '51') echo "selected"; ?> value="51">51</option>
                                        <option <?php if($row['age'] == '52') echo "selected"; ?> value="52">52</option>
                                        <option <?php if($row['age'] == '53') echo "selected"; ?> value="53">53</option>
                                        <option <?php if($row['age'] == '54') echo "selected"; ?> value="54">54</option>
                                        <option <?php if($row['age'] == '55') echo "selected"; ?> value="55">55</option>
                                        <option <?php if($row['age'] == '56') echo "selected"; ?> value="56">56</option>
                                        <option <?php if($row['age'] == '57') echo "selected"; ?> value="57">57</option>
                                        <option <?php if($row['age'] == '58') echo "selected"; ?> value="58">58</option>
                                        <option <?php if($row['age'] == '59') echo "selected"; ?> value="59">59</option>
                                        <option <?php if($row['age'] == '60') echo "selected"; ?> value="60">60</option>
                                     </select>

					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid w3_modal_body_grid1">
					<span>Date_Of_Donation:</span>
					<!-- <input class="date" id="datepicker" name="dod" type="text" value="<?php echo $row['dod'] ?>" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = '2/08/2013';}" required="" /> -->
					   <input type="date" class="form-control docs-date" id="datepicker" style=" 
    float: right;" name="dod" value="<?php echo $row['dod'] ?>" placholder="Pick a Date" required="" > 
					<!-- <input type="submit"> -->
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid">
					<span>Blood_Group:</span>
					     <div style="width: 50%; float: right;">
						 <input  <?php if ($row['bgroup']=='A+') echo "checked"; ?> type="radio" name="blood" value="A+">A+
                         <input <?php if ($row['bgroup']=='A-') echo "checked"; ?>  type="radio" name="blood" value="A-"> A-
                         <input <?php if ($row['bgroup']=='B+') echo "checked"; ?> type="radio" name="blood" value="B+"> B+
                         <input <?php if ($row['bgroup']=='B-') echo "checked"; ?> type="radio" name="blood" value="B-">B-
                         <input <?php if ($row['bgroup']=='AB+') echo "checked"; ?> type="radio" name="blood" value="AB+"> AB+
                         <input <?php if ($row['bgroup']=='AB-') echo "checked"; ?> type="radio" name="blood" value="AB-"> AB-
                         <input <?php if ($row['bgroup']=='O+') echo "checked"; ?> type="radio" name="blood" value="O+"> O+
                         <input <?php if ($row['bgroup']=='O-') echo "checked"; ?> type="radio" name="blood" value="0-"> O-  						
				         </div>
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid">
					<span>Address:</span>
					<input type="text" name="address" value="<?php echo $row['address'] ?>" placeholder="Address" required=""/>
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid w3_modal_body_grid1">
					<span>Location:</span>
					<input type="text" name="city"value="<?php echo $row['ctl'] ?>" placeholder="City " required=""/>
					<div class="clear"> </div>
				</div>
				<div class="w3_modal_body_grid w3_modal_body_grid1">
					<span>State:</span>
					<input type="text" name="state"value="<?php echo $row['state'] ?>" placeholder="State " required=""/>
					<div class="clear"> </div>
				</div>

				
				<input type="submit" value="submit" required="Already Register">
				<div class="clear"></div>
			</form>

		</div>
		
		
	<div class="clear"></div>
		<!--//main-->
		<!--footer-->
		<div class="footer">
			
		</div>
		<!--//footer-->
	</div>
	</center>
<div id="eresult"></div>
	<!-- <script type="text/javascript">
	 function validation()
	 {


        var name=document.getElementById('name').value;
        var email=document.getElementById('email').value;
        var password=document.getElementById('password').value;


        if (name=='' || password=='' || email=='')
        {   
        	document.getElementById("eresult").innerHTML="All field Required";
        	return false;
            
        }
        else if(name.length<10)
         {
         	document.getElementById("eresult").innerHTML="Name must be  Atleast 10 charecters";
         	return false;

         }
          else if(password.length<5)
         {
         	document.getElementById("eresult").innerHTML="Name must be  Atleast 5 charecters";
         	return false;

         }

        else
        {
        	return true;
        }
	 }	
	</script>
 -->

</body>
    
</html>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
	$(function(){
		$("datepicker").datepicker();
	} );
</script>