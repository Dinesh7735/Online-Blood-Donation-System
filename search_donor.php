<?php

 include 'dbcon1.php';
 if($_SERVER_REQUEST_METHOD='GET')
{
  $bgroup = $_GET['blood_group'];
  $key = $_GET['search_key'];

   $sql="SELECT * FROM donor_register WHERE bgroup='$bgroup' AND ctl LIKE '%$key%'";
 $result=mysqli_query($conn,$sql);
}
 

 ?>
 <head>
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
  <link href="css/style.min.css?ver=1.9" rel="stylesheet">
</head>
 <body>
 	<header>
 		<style type="text/css">
 			.a{
 				text-align: center;
 			}
 		</style>
 		<nav class="navbar navbar-expand-lg navbar-dark  grey darken-4">

  <!-- Navbar brand -->
  <div class="container">
     <a class="navbar-brand" href="#"><img src="img/medical.png"></a>
     <a class="navbar-brand" href="#"><!-- Online Blood Donation System -->LIST OF DONORS</a>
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
        <a class="nav-link" href="index.html">Home
          
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="donorindex.html">Donor</a>
      </li>
      <li class="nav-item active">
        <a class="nav-link" href="homepage1.php">Donor List
        <span class="sr-only">(current)</span>
        </a>
      </li>
      <!-- <li class="nav-item">
        <a class="nav-link" href="#">Admin</a>
      </li> -->
       <li class="nav-item">
        <a class="nav-link" href="aboutus.html">About us</a>
      </li>
    <form class="form-inline" action="search_donor.php" method="get">
        <!-- <input class="form-control mr-sm-2" type="text" placeholder="Search Donor" aria-label="Search"> -->
        <!-- <form action="/action_page.php"> -->
        <!-- <input type="text" placeholder="Search Blood Group" name="search"> -->
        <select class="form-control" name="blood_group">
          <option <?php if($bgroup == 'A+') echo "selected"; ?> value="A+">A+</option>
          <option <?php if($bgroup == 'A-') echo "selected"; ?> value="A-">A-</option>
          <option <?php if($bgroup == 'B+') echo "selected"; ?> value="B+">B+</option>
          <option <?php if($bgroup == 'B-') echo "selected"; ?> value="B-">B-</option>
          <option <?php if($bgroup == 'AB+') echo "selected"; ?> value="AB+">AB+</option>
          <option <?php if($bgroup == 'AB-') echo "selected"; ?> value="AB-">AB-</option>
          <option <?php if($bgroup == 'O+') echo "selected"; ?> value="O+">O+</option>
          <option <?php if($bgroup == 'O-') echo "selected"; ?> value="O-">O-</option>
          <option <?php if($bgroup == 'Bombay') echo "selected"; ?> value="Bombay">Bombay</option>
        </select>
        <input type="text" placeholder="Search City" name="search_key" value="<?php echo $key ?>" class="form-control">  
        <button type="submit" class="btn btn-danger btn-md">Search</button>
    </form>
  

  </div>
  <!-- Collapsible content -->
  </div>

</nav>
 	</header>
 </body>
<table width="100%" class="table table-hover"  border=" ">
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
		
		    <!-- <th>Modification</th> -->
	  </tr>
			

	</thead>
	<tbody>
		<?php
		 while ($data=mysqli_fetch_assoc($result)) {    ?>
		 	<tr class=" ">
		 		<td><img src="upload/<?php echo $data['image']; ?>"width="100px" ></td>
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
  
    <!-- <td><a href="editproduct.php? id=<?php echo $data['id']?>" name="edit" value="edit">edit</a>||<a href="" name="delete" value="delete">delete</a></td>  -->
	</tr>
	<?php }	
	?>
</tfoot>

</table>  
<footer class="page-footer font-small special-color-dark pt-4">

    <!-- Footer Elements -->
    <div class="container">

      <!-- Social buttons -->
      <ul class="list-unstyled list-inline text-center">
        <li class="list-inline-item">
          <a class="btn-floating btn-fb mx-1">
            <i class="fab fa-facebook-f"> </i>
          </a>
        </li>
        <li class="list-inline-item">
          <a class="btn-floating btn-tw mx-1">
            <i class="fab fa-twitter"> </i>
          </a>
        </li>
        <li class="list-inline-item">
          <a class="btn-floating btn-gplus mx-1">
            <i class="fab fa-google-plus-g"> </i>
          </a>
        </li>
        <li class="list-inline-item">
          <a class="btn-floating btn-li mx-1">
            <i class="fab fa-linkedin-in"> </i>
          </a>
        </li>
        <li class="list-inline-item">
          <a class="btn-floating btn-dribbble mx-1">
            <i class="fab fa-dribbble"> </i>
          </a>
        </li>
      </ul>
      <!-- Social buttons -->

    </div>
    <!-- Footer Elements -->

    <!-- Copyright -->
    <div class="footer-copyright text-center py-3">
      <a href="https://mdbootstrap.com/education/bootstrap/"> </a>
    </div>
    <!-- Copyright -->

  </footer>
