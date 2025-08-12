<?php 

 include 'dbcon1.php';

if(isset($_POST['status']))
{
 
  $d_id = $_POST['id'];

  $status = $_POST['status'];
 $update = "UPDATE donor_register SET status='$status' WHERE id='$d_id'";
 mysqli_query($conn,$update);

}



$id=$_GET['id'];
$sql="SELECT * FROM donor_register WHERE id='$id'";
$result=mysqli_query($conn,$sql);



?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Material Design Bootstrap</title>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" >
  <!-- Bootstrap core CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <!-- Material Design Bootstrap -->
  <link href="css/mdb.min.css" rel="stylesheet">
  <!-- Your custom styles (optional) -->
  <link href="css/style.min.css?ver=1.4" rel="stylesheet">
 




</head>
<body>
      <header>
  <!--Navbar-->
<nav class="navbar navbar-expand-lg navbar-dark  grey darken-4">

  <!-- Navbar brand -->
  <div class="container">
     <a class="navbar-brand" href="index.html"><img src="../img/medical.png"></a>
     <a class="navbar-brand" href="index.html">Online Blood Donation System</a>
  <!-- Collapse button -->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#basicExampleNav"
    aria-controls="basicExampleNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <!-- Collapsible content -->
  <div class="collapse navbar-collapse" id="basicExampleNav">

    <!-- Links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item ">
        <a class="nav-link" href="index.html">Home</a>
      </li>
      <li class="nav-item active">
        <a class="nav-link" href="#">Profile 
        <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Log Out</a>
      </li>
      <!-- <li class="nav-item">
        <a class="nav-link" href="#">Admin</a>
      </li> -->
       <li class="nav-item">
        <a class="nav-link" href="aboutus.html">About</a>
      </li>
  </div>
  <!-- Collapsible content -->
  </div>

</nav>
<!--/.Navbar-->
</header>
</body>
<table width="100%" class="table table-hover" border="">
	<!-- <center><h1>List 0f Donor</h1></center> -->
	<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
	<thead>
		<tr class=" red darken-1" >
			<th>Image</th>
			<th>Name</th>
			<th>Email</th>
			<th>phone number</th>
		    <th>Gender</th>
		    <th>Age</th>
		    <th>Date 0f Donation</th>
			  <th>Blood Group</th>
		    <th>Address</th>
		    <th>City/Town/Location</th>
		    <th>State</th>
			  <th>Entry Time</th>
		    <th>Available</th>
		    <th>Status</th>
		    <th>Modification</th>
	  </tr>
			

	</thead>
	<tbody>
		<?php  
		 while ($data=mysqli_fetch_assoc($result)) { $status = $data['status'];   ?>
		 	<tr class=" ">
		 		<td><img src="../upload/<?php echo $data['image']; ?>"width="100px" ></td>
 	<td><?php echo $data['name']; ?></td>
 	<td><?php echo $data['email']; ?></td>
    <!-- <td><img src="upload/<?php echo $data['image']; ?>"width="100px" ></td> -->
    <td><?php echo $data['phnumber']; ?></td>
    <td><?php echo $data['gender']; ?></td>
    <td><?php echo $data['age']; ?></td>
    <td><?php echo $data['dod']; ?></td>
    <td><?php echo $data['bgroup']; ?></td>
    <td><?php echo $data['address']; ?></td>
    <td><?php echo $data['ctl']; ?></td>
    <td><?php echo $data['state']; ?></td>
    <td><?php echo $data['entry_time']; ?></td>
    <td><?php echo $data['available']; ?></td>
    <!-- <td><?php if($data['status'] == 0) { $output = "Deactive"; }else{ $output = "Active"; } ?> <a class="btn btn-info btn-sm" href="donor_status.php?id=<?php echo $data['id']?>"><?php echo $output; ?></a></td>
    <td><a class="btn btn-warning btn-sm" href="editproduct1.php? id=<?php echo $data['id']?>" name="edit" value="edit">edit</a></td> -->
    <td>
    <form method="post" action="donor_profile.php? id=<?php echo $data['id']?>" name="myform" >
    <select name="status" id="mySelect" class="btn btn-info btn-sm" >
        <option <?php if($data['status'] == 1) echo "selected"; ?> value="1">Active</option>
        <option <?php if($data['status'] == 0) echo "selected"; ?> value="0">Deactive</option>
    </select>
    <input type="hidden" name="id" value="<?php echo $id?>">
</form>
</td> 
<td><a class="btn btn-warning btn-sm" href="newregister2.php? id=<?php echo $data['id']?>" name="edit" value="edit">edit</a></td>
	</tr>
	<?php }	
	?>
	
		<td></td>
	</tr>
</tfoot>

</table>  
 <script type="text/javascript" src="jquery.js"></script>
<script>
    $(document).ready(function(){
        $('#mySelect').change(function(){
            myform.submit();
        });
    });
</script>
</html>