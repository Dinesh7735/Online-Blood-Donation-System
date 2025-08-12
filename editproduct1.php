<?php
include'dbcon1.php';
if($_SERVER_REQUEST_METHOD='GET')
{
$id=$_GET['id'];	
}
$sql="SELECT * FROM donor_register WHERE id='$id'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_array($result);
?>
<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="first.css">
    <title>Doctor Appointment Form Flat Responsive widget Template :: w3layouts</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Doctor Appointment Form Widget Responsive, Login form web template,Flat Pricing tables,Flat Drop downs  Sign up Web Templates, Flat Web Templates, Login signup Responsive web template, Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- font files -->
<link href="//fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">
<!-- /font files -->
<!-- css files -->
<link href="css/style3.css?ver=1.3" rel='stylesheet' type='text/css' media="all" />
<!-- /css files -->
<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
<script src="js/jquery.vide.min.js"></script>
</head>
<body>
	<div data-vide-bg="video/patient">
        <div class="center-container">
            <h1 class="header-w3ls">Donor Update</h1>
            
            <div class="content-top"> 
                <div class="content-w3ls">
                    <div class="form-w3ls">
                        <form method="POST" action="update1.php" class="a" enctype="multipart/form-data">
                            <div class="content-wthree1">
                                <div class="grid-agileits1">
                                    <div class="form-control"> 
                                        <label class="header">Donor_Name <span>*</span></label>
                                    </div>
                                    <br>
                                    <div class="form-control">  
                                        <label class="header">Email <span>*</span></label>
                                    </div>
                                    <div class="form-control"> 
                                        <label class="header">Password<span>*</span></label>
                                    </div>
                                    <div class="form-control"> 
                                        <label class="header">Upload_Image<span>*</span></label>
                                    </div>
                                    
                                    <div class="form-control">  
                                        <label class="header">Phone_Number <span>*</span></label>
                                    </div>
                                    <div class="form-control">  
                                     <label class ="header">Gender<span>*</span></label>
                                     </div>
                                     <div class="form-control">
                                     <label class ="header">Age<span>*</span></label>
                                    </div>
                                     <div class="form-control"> 
                                        <label class="header">Date_of_Donation <span>*</span></label>
                                    </div>
                                    <div class="form-control">  
                                     <label class ="header">Blood_Group<span>*</span></label>
                                     </div>
                                    <div class="form-control"> 
                                    <label class="header">Address <span>*</span></label>
                                    </div>
                                    <div class="form-control">  
                                        <label class="header">Location <span>*</span></label>
                                        
                                    </div>
                                    <div class="form-control">  
                                        <label class="header">State<span>*</span></label>
                                        
                                    </div>
                                    <div class="wthreesubmitaits">
                                    <!-- <input type="submit" name="submit" value="Submit"> -->
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="Update">Update</button>
                                    </div>
                                    

                                </div>
                            </div>

                    </div>
                    <div class="form-w3ls-1">
                        <div class="form-group">
                        <input type="text" id="name" name="name" value="<?php echo $row['name'] ?>" placeholder="name" title="Please enter your Full Name" required="">
                        </div>
                        <div class="form-group">
                        <input type="email" id="email" name="email" value="<?php echo $row['email'] ?>" placeholder="Mail@example.com" title="Please enter a Valid Email Address" required="">
                        </div>
                        <div class="form-group">
                        <input type="text" id="name" name="password" value="<?php echo $row['password'] ?>" placeholder="password" title="" required="">
                        </div>
                        <div class="form-group">
                        <input type="file" id="name" name="fileToUpload" placeholder="image" title="" >
                        <img src="upload/<?php echo $row['image'] ?>">
                        </div>
                        <div class="form-group">
                        <input type="text" id="name" name="phone_number" value="<?php echo $row['phnumber'] ?>" placeholder="Phone Number" title="Please enter your Phone Number" required="">
                        </div>
                        <div class="form-group">
                        <input <?php if($row['gender'] == 'male') echo "checked"; ?> type="radio" name="sex" value="male"  >
                         male<input <?php if($row['gender'] == 'female') echo "checked"; ?> type="radio" name="sex" value="female"> female
                        </div>
                        <br>
                        <br>
                        <label>
                        <div class="form-group" >
                               <select name="age" >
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
                                 </div>
                             </label>
                                 <div class="form-group">
                                 <input type="text" id="name" name="dod" value="<?php echo $row['dod'] ?>" placeholder="Date" title="Please enter your Phone Number" required="">
                                  </div>
                                  <div class="form-group">
                                         <input <?php if($row['bgroup'] == 'A+') echo "checked"; ?> type="radio" name="blood" value="A+">A+
                                         <input <?php if($row['bgroup'] == 'A-') echo "checked"; ?> type="radio" name="blood" value="A-"> A-
                                         <input <?php if($row['bgroup'] == 'B+') echo "checked"; ?> type="radio" name="blood" value="B+"> B+
                                         <input <?php if($row['bgroup'] == 'B-') echo "checked"; ?> type="radio" name="blood" value="B-">B-
                                         <input <?php if($row['bgroup'] == 'AB+') echo "checked"; ?> type="radio" name="blood" value="AB+"> AB+
                                         <input <?php if($row['bgroup'] == 'AB-') echo "checked"; ?> type="radio" name="blood" value="AB-"> AB-
                                         <input <?php if($row['bgroup'] == 'O+') echo "checked"; ?> type="radio" name="blood" value="O+"> O+
                                         <input <?php if($row['bgroup'] == 'O-') echo "checked"; ?> type="radio" name="blood" value="0-"> O-
                                         <input <?php if($row['bgroup'] == 'BOMBAY') echo "checked"; ?> type="radio" name="blood" value="BOMBAY"> BOMBAY
                                   </div>
                                   <div class="form-group">
                                   <input type="text" id="name" name="address" value="<?php echo $row['address'] ?>" placeholder="Address" title="Please enter your Address" required="">
                                    </div>
                                    <div class="form-group">
                                     <input type="text" id="name" name="city" value="<?php echo $row['ctl'] ?>" placeholder="City" title="Please enter your city" required="">
                                    </div>
                                    <div class="form-group">
                                    <input type="text" id="name" name="state" value="<?php echo $row['state'] ?>" placeholder="State" title="Please enter your city" required="">
                                    </div>
                                    



                             </div>
                        </form>
                            
                    </div>
                    <div class="clear"></div>
                </div>
                
                    
                    <div class="clear"></div>
                </div>
            </div>  
                
                
        </div>
    </div>

</body>
</html>