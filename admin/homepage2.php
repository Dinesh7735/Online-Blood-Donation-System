<!DOCTYPE HTML>
<html>
<head>
<title>Deactive Donor</title>
<style type="text/css">
  #datewise{
          display: none;
  }
  #citywise{
    display: none;
  }
 img {
  width: 100px;
  height: 100px;
  object-fit: cover;
}
</style>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Glance Design Dashboard Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
SmartPhone Compatible web template, free WebDesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>

<!-- Bootstrap Core CSS -->
 <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />

<!-- Custom CSS -->
<link href="css/style.css" rel='stylesheet' type='text/css' />

<!-- font-awesome icons CSS -->
<link href="css/font-awesome.css" rel="stylesheet"> 
<!-- //font-awesome icons CSS-->

<!-- side nav css file -->
<link href='css/SidebarNav.min.css' media='all' rel='stylesheet' type='text/css'/>
<!-- //side nav css file -->
 
 <!-- js-->
<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/modernizr.custom.js"></script>

<!--webfonts-->
<link href="//fonts.googleapis.com/css?family=PT+Sans:400,400i,700,700i&amp;subset=cyrillic,cyrillic-ext,latin-ext" rel="stylesheet">
<!--//webfonts--> 

<!-- chart -->
<script src="js/Chart.js"></script>
<!-- //chart -->

<!-- Metis Menu -->
<script src="js/metisMenu.min.js"></script>
<script src="js/custom.js"></script>
<link href="css/custom.css" rel="stylesheet">
<!--//Metis Menu -->
<style>
#chartdiv {
  width: 100%;
  height: 295px;
}
.table>tbody>tr>td {
    border-bottom: 1px solid black ! important;
}
img {
  width: 100px;
  height: 100px;
  object-fit: cover;
}
</style>
<!--pie-chart --><!-- index page sales reviews visitors pie chart -->
<script src="js/pie-chart.js" type="text/javascript"></script>
 <script type="text/javascript">

        $(document).ready(function () {
            $('#demo-pie-1').pieChart({
                barColor: '#2dde98',
                trackColor: '#eee',
                lineCap: 'round',
                lineWidth: 8,
                onStep: function (from, to, percent) {
                    $(this.element).find('.pie-value').text(Math.round(percent) + '%');
                }
            });

            $('#demo-pie-2').pieChart({
                barColor: '#8e43e7',
                trackColor: '#eee',
                lineCap: 'butt',
                lineWidth: 8,
                onStep: function (from, to, percent) {
                    $(this.element).find('.pie-value').text(Math.round(percent) + '%');
                }
            });

            $('#demo-pie-3').pieChart({
                barColor: '#ffc168',
                trackColor: '#eee',
                lineCap: 'square',
                lineWidth: 8,
                onStep: function (from, to, percent) {
                    $(this.element).find('.pie-value').text(Math.round(percent) + '%');
                }
            });

           
        });

    </script>
<!-- //pie-chart --><!-- index page sales reviews visitors pie chart -->

  <!-- requried-jsfiles-for owl -->
          <link href="css/owl.carousel.css" rel="stylesheet">
          <script src="js/owl.carousel.js"></script>
            <script>
              $(document).ready(function() {
                $("#owl-demo").owlCarousel({
                  items : 3,
                  lazyLoad : true,
                  autoPlay : true,
                  pagination : true,
                  nav:true,
                });
              });
            </script>
          <!-- //requried-jsfiles-for owl -->
</head> 
<body class="cbp-spmenu-push">
  <div class="main-content">
  <div class="cbp-spmenu cbp-spmenu-vertical cbp-spmenu-left" id="cbp-spmenu-s1">
    <!--left-fixed -navigation-->
    <aside class="sidebar-left">
      <nav class="navbar navbar-inverse">
         <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target=".collapse" aria-expanded="false">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            </button>
             <h1><a class="navbar-brand" href="index.html"><span class="fa fa-area-chart"></span> Admin<span class="dashboard_text"></span></a></h1>
          </div>
          <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="sidebar-menu">
              <li class="header">MAIN NAVIGATION</li>
              <li class="treeview">
                <a href="doner_list.php">
                <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
              </li>
       <!--  <li class="treeview">
                <a href="#">
                <i class="fa fa-laptop"></i>
                <span>Components</span>
                <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu">
                  <li><a href="grids.html"><i class="fa fa-angle-right"></i> Grids</a></li>
                  <li><a href="media.html"><i class="fa fa-angle-right"></i> Media Css</a></li>
                </ul>
              </li> -->
              <li class="treeview">
                <a href="homepage1.php">
                   <i class="fa fa-laptop"></i>
                   <span>Active Donor</span>

                </a>
               </li>
               <li class="treeview">
                <a href="homepage2.php">
                   <i class="fa fa-laptop"></i>
                   <span>Deactive Donor</span>

                </a>
               </li>
                <li class="treeview">
                <a href="City.php">
                   <i class="fa fa-laptop"></i>
                   <span>City</span>

                </a>
               </li>

            

          <!- -->- /.navbar-collapse -->
      </ul>
  </div>
      </nav>

    </aside>
  </div>
    <!--left-fixed -navigation-->
    
    <!-- header-starts -->
    <div class="sticky-header header-section ">
      <div class="header-left">
        <!--toggle button start-->
        <button id="showLeftPush" style="margin-left: 12px; margin-top: 24px;"><i class="fa fa-bars"></i></button>
        <form action="../index.html">
        <button id="showLeftPush" style="margin-left: 12px; margin-top: 24px;"><i class="fa fa-home"></i></button>
        <!--toggle button end-->
        </form>
        <!--toggle button end-->
        <div class="profile_details_left"><!--notifications of menu start -->
          
          <div class="clearfix"> </div>
        </div>
        <!--notification menu end -->
        <div class="clearfix"> </div>
      </div>
      <div class="header-right">
        
        <div class="profile_details">   
          <ul>
            <li class="dropdown profile_details_drop">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                <div class="profile_img"> 
                  <span class="prfil-img"><img src="images/avtar.png" alt="" style="height: auto; width: 50px;"> </span> 
                  <div class="user-name">
                    <p>Admin Name</p>
                    <span>Administrator</span>
                  </div>
                  <i class="fa fa-angle-down lnr"></i>
                  <i class="fa fa-angle-up lnr"></i>
                  <div class="clearfix"></div>  
                </div>  
              </a>
              <ul class="dropdown-menu drp-mnu">
                <!-- <li> <a href="#"><i class="fa fa-cog"></i> Settings</a> </li> 
                <li> <a href="#"><i class="fa fa-user"></i> My Account</a> </li> 
                <li> <a href="#"><i class="fa fa-suitcase"></i> Profile</a> </li>  -->
                <li> <a href="login.html"><i class="fa fa-sign-out"></i> Logout</a> </li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="clearfix"> </div>       
      </div>
      <div class="clearfix"> </div> 
    </div>
    <!-- //header-ends -->
    <!-- main content start-->
    <div id="page-wrapper">
  <div class="main-page">
<div class="row">
  <div class="col-md-12">
            <center><h2 style="padding: 14px;">All Deactive Donor List</h2></center>
                <?php

 include 'dbcon1.php';
 $sql="SELECT * FROM donor_register WHERE status=0";
 $result=mysqli_query($conn,$sql);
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
  <link href="css/style.min.css?ver=1.8" rel="stylesheet">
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
  <div class="container-fluid" id="sdon">

      
        <div class="col-md-3" style="color:white">
            <select class="form-control" onchange="get_seldon(this.value)" name="seldon" >
              <option value="0">Search Donor</option>
               <option value="1">Select Citywise</option>
               <option value="2">Select TimeWise</option>
             </select>
        
        </div>
          <div class="col-md-10" style="color:white;padding-top: 4px;" id="datewise" >
            <form action="search_donor2.php">
            <div class="col-md-3">
               <input type="text" placeholder="From Date" id="datepicker1" name="f_date" class="form-control" required="" > 
            </div>
               <div class="col-md-3">
               <input type="text" placeholder="To Date" id="datepicker2" name="t_date" class="form-control" required=""> 
            </div>
            <div class="col-md-3">
               <button type="submit" class="btn btn-danger btn-sm" >Search</button>
            </div>
            </form>
          </div>
        <div class="col-md-10" style="color:white;padding-top: 4px;" id="citywise" >
          <form action="search_donor.php">
               <div class="col-md-3"  >
                <select class="form-control" name="blood_group">
                       <option value="A+">A+</option>
                       <option value="A-">A-</option>
                       <option value="B+">B+</option>
                       <option value="B-">B-</option>
                       <option value="AB+">AB+</option>
                       <option value="AB-">AB-</option>
                       <option value="O+">O+</option>
                       <option value="O-">O-</option>
                       <option value="Bombay">Bombay</option>
                </select>
             </div>
            <div class="col-md-3" >
               <input type="text" placeholder="Search City" name="search_key" class="form-control">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-danger btn-sm" >Search</button>
            </div>
          </form>
        </div>
            <form method="GET" id="search_donor" action="search.php" role="form" style="border-radius: 40px !important">   
        <div id="datewise">
      
      
      
      
    </div>
     </form>
      </div>
    
    <form class="form-inline" action="search_donor.php" method="get">
        <!-- <input class="form-control mr-sm-2" type="text" placeholder="Search Donor" aria-label="Search"> -->
        <!-- <form action="/action_page.php"> -->
        <!-- <input type="text" placeholder="Search Blood Group" name="search"> -->
        <div class="col-md-12" style="float: left;" id="citywise">
        <select class="form-control" name="blood_group">
          <option value="A+">A+</option>
          <option value="A-">A-</option>
          <option value="B+">B+</option>
          <option value="B-">B-</option>
          <option value="AB+">AB+</option>
          <option value="AB-">AB-</option>
          <option value="O+">O+</option>
          <option value="O-">O-</option>
          <option value="Bombay">Bombay</option>
        </select>
        <input type="text" placeholder="Search City" name="search_key" class="form-control">  
        <button type="submit" class="btn btn-danger btn-md">Search</button>
      </div>

   
  </div>

  

  </div>
  <!-- Collapsible content -->
  </div>

</nav>
      <div style="float: right;"> 
     <?php
      $count="SELECT COUNT(id) as max_id FROM donor_register WHERE status=0";
$run1 =  mysqli_query($conn,$count);
$count_data=mysqli_fetch_assoc($run1);

 ?>
      <h5>No of Donor :<span style="color:green;"><?php echo  $count_data['max_id']; ?></span></h5>
 
      
      </div>
  </header>
 </body>
<table width="100%" class="table table-hover" border=" ">
  <!-- <center><h1>List 0f Donor</h1></center> -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
  <thead>
    <tr class=" red darken-1" >
      <th>Slno</th>
      <th>Image</th>
      <th>Name</th>
      <th>Email</th>
      <th>phone number</th>
        <th>Gender</th>
        <th>Age</th>
        <th>Date 0f Donation</th>
      <th>Blood Group</th>
        <!-- <th>Address</th>
        <th>City/Town/Location</th>
        <th>State</th>
      <th>Entry Time</th>
        <th>Available</th>
        <th>Status</th> -->
        <th>Modification</th>
        <th>Availability</th>
    </tr>
      

  </thead>
  <tbody>
    <?php
    $i=1;
     while ($data=mysqli_fetch_assoc($result)) {    ?>
      <tr class=" ">
        <td><?php echo $i++; ?></td>
        <td><img src="../upload/<?php echo $data['image']; ?>"width="100px" ></td>
  <td><?php echo $data['name']; ?></td>
  <td><?php echo $data['email']; ?></td>
    <!-- <td><img src="upload/<?php echo $data['image']; ?>"width="100px" ></td> -->
    <td><?php echo $data['phnumber']; ?></td>
    <td><?php echo $data['gender']; ?></td>
    <td><?php echo $data['age']; ?></td>
    <td><?php echo $data['dod']; ?></td>
    <td><?php echo $data['bgroup']; ?></td>
    <!-- <td><?php echo $data['address']; ?></td>
    <td><?php echo $data['ctl']; ?></td>
    <td><?php echo $data['state']; ?></td>
    <td><?php echo $data['entry_time']; ?></td>
    <td><?php echo $data['available']; ?></td>
    <td><?php echo $data['status']; ?></td> -->
    <td><a onclick="return confirm('Are You Sure To Edit');" class="btn btn-info btn-md" style=" width: 30px; padding: 6px; margin-left: 10px;"  href="newregister2.php? id=<?php echo $data['id']?>" name="edit" value="edit"><i class="fa fa-edit"></i></a><a  onclick="return confirm('Are You Sure To View More');" class="btn btn-warning btn-md" style=" width: 30px; padding: 6px; margin-left: 10px;" href="view_more.php? id=<?php echo $data['id']?>" name="edit" value="edit"><i class="fa fa-eye"></i></a><a  onclick="return confirm('Are You Sure To Delete');" title="delete" class="btn btn-danger btn-xs" style=" width: 30px; padding: 2px; margin-left: 10px;" href="delete_record.php? id=<?php echo $data['id']?>" " name="delete" value="delete"><i class="fa fa-trash"></i></a></td> 
    <td>

      <?php if($data['available'] == 1) { $anc = "Available";}else{ $anc = "Not Available"; } ?>

      <a class="act_deactive" href="update_doner.php?id=<?php echo $data['id']?>&available=<?php echo $data['available']?>" ><?php echo $anc; ?></a>
    <!--   <form method="post" action="doner_list.php? id=<?php echo $data['id']?>" id="myform" name="myform" >
    <select name="available" id="mySelect" class="form-control" >
        <option <?php if($data['available'] == 1) echo "selected"; ?> value="1">Available</option>
        <option <?php if($data['available'] == 0) echo "selected"; ?> value="0">Not Available</option>
    </select>
    <input type="hidden" name="id" value="<?php echo $id?>">
</form> -->
    </td>
  </tr>
  <?php } 
  ?>
  
  
  </tr>
</tfoot>

</table>  
<!-- <footer class="page-footer font-small special-color-dark pt-4" style="width: 100%">

    <!-- Footer Elements -->
   
      <!-- Social buttons

    </div>
    <!-- Footer Elements -->

    <!-- Copyright -->
   <!--  <div class="footer-copyright text-center py-3">
      <a href="https://mdbootstrap.com/education/bootstrap/"> </a>
    </div>
    <!-- Copyright -->


        
  
  <!-- for amcharts js -->
      <script src="js/amcharts.js"></script>
      <script src="js/serial.js"></script>
      <script src="js/export.min.js"></script>
      <link rel="stylesheet" href="css/export.css" type="text/css" media="all" />
      <script src="js/light.js"></script>
  <!-- for amcharts js -->

    <script  src="js/index1.js"></script>
  
    <!-- <div class="charts">   
      <div class="mid-content-top charts-grids"> -->
        <!-- <div class="middle-content">
            <h4 class="title">Carousel Slider</h4>
          <!-- start content_slider
          
          <!--//sreen-gallery-cursual---->
    
  
    <script src="js/Chart.bundle.js"></script>
    <script src="js/utils.js"></script>
  
  <script>
        var MONTHS = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        var color = Chart.helpers.color;
        var barChartData = {
            labels: ["January", "February", "March", "April", "May", "June", "July"],
            datasets: [{
                label: 'Dataset 1',
                backgroundColor: color(window.chartColors.red).alpha(0.5).rgbString(),
                borderColor: window.chartColors.red,
                borderWidth: 1,
                data: [
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor()
                ]
            }, {
                label: 'Dataset 2',
                backgroundColor: color(window.chartColors.blue).alpha(0.5).rgbString(),
                borderColor: window.chartColors.blue,
                borderWidth: 1,
                data: [
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor(),
                    randomScalingFactor()
                ]
            }]

        };

        window.onload = function() {
            var ctx = document.getElementById("canvas").getContext("2d");
            window.myBar = new Chart(ctx, {
                type: 'bar',
                data: barChartData,
                options: {
                    responsive: true,
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Chart.js Bar Chart'
                    }
                }
            });

        };

        document.getElementById('randomizeData').addEventListener('click', function() {
            var zero = Math.random() < 0.2 ? true : false;
            barChartData.datasets.forEach(function(dataset) {
                dataset.data = dataset.data.map(function() {
                    return zero ? 0.0 : randomScalingFactor();
                });

            });
            window.myBar.update();
        });

        var colorNames = Object.keys(window.chartColors);
        document.getElementById('addDataset').addEventListener('click', function() {
            var colorName = colorNames[barChartData.datasets.length % colorNames.length];;
            var dsColor = window.chartColors[colorName];
            var newDataset = {
                label: 'Dataset ' + barChartData.datasets.length,
                backgroundColor: color(dsColor).alpha(0.5).rgbString(),
                borderColor: dsColor,
                borderWidth: 1,
                data: []
            };

            for (var index = 0; index < barChartData.labels.length; ++index) {
                newDataset.data.push(randomScalingFactor());
            }

            barChartData.datasets.push(newDataset);
            window.myBar.update();
        });

        document.getElementById('addData').addEventListener('click', function() {
            if (barChartData.datasets.length > 0) {
                var month = MONTHS[barChartData.labels.length % MONTHS.length];
                barChartData.labels.push(month);

                for (var index = 0; index < barChartData.datasets.length; ++index) {
                    //window.myBar.addData(randomScalingFactor(), index);
                    barChartData.datasets[index].data.push(randomScalingFactor());
                }

                window.myBar.update();
            }
        });

        document.getElementById('removeDataset').addEventListener('click', function() {
            barChartData.datasets.splice(0, 1);
            window.myBar.update();
        });

        document.getElementById('removeData').addEventListener('click', function() {
            barChartData.labels.splice(-1, 1); // remove the label first

            barChartData.datasets.forEach(function(dataset, datasetIndex) {
                dataset.data.pop();
            });

            window.myBar.update();
        });
    </script>
  <!-- new added graphs chart js-->
  
  <!-- Classie --><!-- for toggle left push menu script -->
    <script src="js/classie.js"></script>
    <script>
      var menuLeft = document.getElementById( 'cbp-spmenu-s1' ),
        showLeftPush = document.getElementById( 'showLeftPush' ),
        body = document.body;
        
      showLeftPush.onclick = function() {
        classie.toggle( this, 'active' );
        classie.toggle( body, 'cbp-spmenu-push-toright' );
        classie.toggle( menuLeft, 'cbp-spmenu-open' );
        disableOther( 'showLeftPush' );
      };
      

      function disableOther( button ) {
        if( button !== 'showLeftPush' ) {
          classie.toggle( showLeftPush, 'disabled' );
        }
      }
    </script>
  <!-- //Classie --><!-- //for toggle left push menu script -->
    
  <!--scrolling js-->
  <script src="js/jquery.nicescroll.js"></script>
  <script src="js/scripts.js"></script>
  <!--//scrolling js-->
  
  <!-- side nav js -->
  <script src='js/SidebarNav.min.js' type='text/javascript'></script>
  <script>
      $('.sidebar-menu').SidebarNav()
    </script>
  <!-- //side nav js -->
  
  <!-- for index page weekly sales java script -->
  <script src="js/SimpleChart.js"></script>
    <script>
        var graphdata1 = {
            linecolor: "#CCA300",
            title: "Monday",
            values: [
            { X: "6:00", Y: 10.00 },
            { X: "7:00", Y: 20.00 },
            { X: "8:00", Y: 40.00 },
            { X: "9:00", Y: 34.00 },
            { X: "10:00", Y: 40.25 },
            { X: "11:00", Y: 28.56 },
            { X: "12:00", Y: 18.57 },
            { X: "13:00", Y: 34.00 },
            { X: "14:00", Y: 40.89 },
            { X: "15:00", Y: 12.57 },
            { X: "16:00", Y: 28.24 },
            { X: "17:00", Y: 18.00 },
            { X: "18:00", Y: 34.24 },
            { X: "19:00", Y: 40.58 },
            { X: "20:00", Y: 12.54 },
            { X: "21:00", Y: 28.00 },
            { X: "22:00", Y: 18.00 },
            { X: "23:00", Y: 34.89 },
            { X: "0:00", Y: 40.26 },
            { X: "1:00", Y: 28.89 },
            { X: "2:00", Y: 18.87 },
            { X: "3:00", Y: 34.00 },
            { X: "4:00", Y: 40.00 }
            ]
        };
        var graphdata2 = {
            linecolor: "#00CC66",
            title: "Tuesday",
            values: [
              { X: "6:00", Y: 100.00 },
            { X: "7:00", Y: 120.00 },
            { X: "8:00", Y: 140.00 },
            { X: "9:00", Y: 134.00 },
            { X: "10:00", Y: 140.25 },
            { X: "11:00", Y: 128.56 },
            { X: "12:00", Y: 118.57 },
            { X: "13:00", Y: 134.00 },
            { X: "14:00", Y: 140.89 },
            { X: "15:00", Y: 112.57 },
            { X: "16:00", Y: 128.24 },
            { X: "17:00", Y: 118.00 },
            { X: "18:00", Y: 134.24 },
            { X: "19:00", Y: 140.58 },
            { X: "20:00", Y: 112.54 },
            { X: "21:00", Y: 128.00 },
            { X: "22:00", Y: 118.00 },
            { X: "23:00", Y: 134.89 },
            { X: "0:00", Y: 140.26 },
            { X: "1:00", Y: 128.89 },
            { X: "2:00", Y: 118.87 },
            { X: "3:00", Y: 134.00 },
            { X: "4:00", Y: 180.00 }
            ]
        };
        var graphdata3 = {
            linecolor: "#FF99CC",
            title: "Wednesday",
            values: [
              { X: "6:00", Y: 230.00 },
            { X: "7:00", Y: 210.00 },
            { X: "8:00", Y: 214.00 },
            { X: "9:00", Y: 234.00 },
            { X: "10:00", Y: 247.25 },
            { X: "11:00", Y: 218.56 },
            { X: "12:00", Y: 268.57 },
            { X: "13:00", Y: 274.00 },
            { X: "14:00", Y: 280.89 },
            { X: "15:00", Y: 242.57 },
            { X: "16:00", Y: 298.24 },
            { X: "17:00", Y: 208.00 },
            { X: "18:00", Y: 214.24 },
            { X: "19:00", Y: 214.58 },
            { X: "20:00", Y: 211.54 },
            { X: "21:00", Y: 248.00 },
            { X: "22:00", Y: 258.00 },
            { X: "23:00", Y: 234.89 },
            { X: "0:00", Y: 210.26 },
            { X: "1:00", Y: 248.89 },
            { X: "2:00", Y: 238.87 },
            { X: "3:00", Y: 264.00 },
            { X: "4:00", Y: 270.00 }
            ]
        };
        var graphdata4 = {
            linecolor: "Random",
            title: "Thursday",
            values: [
              { X: "6:00", Y: 300.00 },
            { X: "7:00", Y: 410.98 },
            { X: "8:00", Y: 310.00 },
            { X: "9:00", Y: 314.00 },
            { X: "10:00", Y: 310.25 },
            { X: "11:00", Y: 318.56 },
            { X: "12:00", Y: 318.57 },
            { X: "13:00", Y: 314.00 },
            { X: "14:00", Y: 310.89 },
            { X: "15:00", Y: 512.57 },
            { X: "16:00", Y: 318.24 },
            { X: "17:00", Y: 318.00 },
            { X: "18:00", Y: 314.24 },
            { X: "19:00", Y: 310.58 },
            { X: "20:00", Y: 312.54 },
            { X: "21:00", Y: 318.00 },
            { X: "22:00", Y: 318.00 },
            { X: "23:00", Y: 314.89 },
            { X: "0:00", Y: 310.26 },
            { X: "1:00", Y: 318.89 },
            { X: "2:00", Y: 518.87 },
            { X: "3:00", Y: 314.00 },
            { X: "4:00", Y: 310.00 }
            ]
        };
        var Piedata = {
            linecolor: "Random",
            title: "Profit",
            values: [
              { X: "Monday", Y: 50.00 },
            { X: "Tuesday", Y: 110.98 },
            { X: "Wednesday", Y: 70.00 },
            { X: "Thursday", Y: 204.00 },
            { X: "Friday", Y: 80.25 },
            { X: "Saturday", Y: 38.56 },
            { X: "Sunday", Y: 98.57 }
            ]
        };
        $(function () {
            $("#Bargraph").SimpleChart({
                ChartType: "Bar",
                toolwidth: "50",
                toolheight: "25",
                axiscolor: "#E6E6E6",
                textcolor: "#6E6E6E",
                showlegends: true,
                data: [graphdata4, graphdata3, graphdata2, graphdata1],
                legendsize: "140",
                legendposition: 'bottom',
                xaxislabel: 'Hours',
                title: 'Weekly Profit',
                yaxislabel: 'Profit in $'
            });
            $("#sltchartype").on('change', function () {
                $("#Bargraph").SimpleChart('ChartType', $(this).val());
                $("#Bargraph").SimpleChart('reload', 'true');
            });
            $("#Hybridgraph").SimpleChart({
                ChartType: "Hybrid",
                toolwidth: "50",
                toolheight: "25",
                axiscolor: "#E6E6E6",
                textcolor: "#6E6E6E",
                showlegends: true,
                data: [graphdata4],
                legendsize: "140",
                legendposition: 'bottom',
                xaxislabel: 'Hours',
                title: 'Weekly Profit',
                yaxislabel: 'Profit in $'
            });
            $("#Linegraph").SimpleChart({
                ChartType: "Line",
                toolwidth: "50",
                toolheight: "25",
                axiscolor: "#E6E6E6",
                textcolor: "#6E6E6E",
                showlegends: false,
                data: [graphdata4, graphdata3, graphdata2, graphdata1],
                legendsize: "140",
                legendposition: 'bottom',
                xaxislabel: 'Hours',
                title: 'Weekly Profit',
                yaxislabel: 'Profit in $'
            });
            $("#Areagraph").SimpleChart({
                ChartType: "Area",
                toolwidth: "50",
                toolheight: "25",
                axiscolor: "#E6E6E6",
                textcolor: "#6E6E6E",
                showlegends: true,
                data: [graphdata4, graphdata3, graphdata2, graphdata1],
                legendsize: "140",
                legendposition: 'bottom',
                xaxislabel: 'Hours',
                title: 'Weekly Profit',
                yaxislabel: 'Profit in $'
            });
            $("#Scatterredgraph").SimpleChart({
                ChartType: "Scattered",
                toolwidth: "50",
                toolheight: "25",
                axiscolor: "#E6E6E6",
                textcolor: "#6E6E6E",
                showlegends: true,
                data: [graphdata4, graphdata3, graphdata2, graphdata1],
                legendsize: "140",
                legendposition: 'bottom',
                xaxislabel: 'Hours',
                title: 'Weekly Profit',
                yaxislabel: 'Profit in $'
            });
            $("#Piegraph").SimpleChart({
                ChartType: "Pie",
                toolwidth: "50",
                toolheight: "25",
                axiscolor: "#E6E6E6",
                textcolor: "#6E6E6E",
                showlegends: true,
                showpielables: true,
                data: [Piedata],
                legendsize: "250",
                legendposition: 'right',
                xaxislabel: 'Hours',
                title: 'Weekly Profit',
                yaxislabel: 'Profit in $'
            });

            $("#Stackedbargraph").SimpleChart({
                ChartType: "Stacked",
                toolwidth: "50",
                toolheight: "25",
                axiscolor: "#E6E6E6",
                textcolor: "#6E6E6E",
                showlegends: true,
                data: [graphdata3, graphdata2, graphdata1],
                legendsize: "140",
                legendposition: 'bottom',
                xaxislabel: 'Hours',
                title: 'Weekly Profit',
                yaxislabel: 'Profit in $'
            });

            $("#StackedHybridbargraph").SimpleChart({
                ChartType: "StackedHybrid",
                toolwidth: "50",
                toolheight: "25",
                axiscolor: "#E6E6E6",
                textcolor: "#6E6E6E",
                showlegends: true,
                data: [graphdata3, graphdata2, graphdata1],
                legendsize: "140",
                legendposition: 'bottom',
                xaxislabel: 'Hours',
                title: 'Weekly Profit',
                yaxislabel: 'Profit in $'
            });
        });

    </script>
  <!-- //for index page weekly sales java script -->
  
  
  <!-- Bootstrap Core JavaScript -->
   <script src="js/bootstrap.js"> </script>
  <!-- //Bootstrap Core JavaScript -->
  <script type="text/javascript">
   function get_seldon($val)
   {
    if($val == 1)
    {
      $('#datewise').hide();
      $('#sdon').show();
      $('#citywise').show();

    }else if($val == 2){
      $('#citywise').hide();
      $('#sdon').show();
      $('#datewise').show();
    }
   }
  </script>
  
</body>
</html>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script>
  $( function() {
    $( "#datepicker1" ).datepicker();
  } );
  </script>
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script>
  $( function() {
    $( "#datepicker2" ).datepicker();
  } );
  </script>
  <script>
    $('.act_deactive').click(function(ev){
          
            
             var  dis = this;
             
             $.post($(this).attr('href'),{'sts':$(this).attr('title')},function(resp){
                 
                 if(resp == 0){
                    $(dis).html("available");
                    $(dis).attr("title",resp);
                 }else if(resp == 1){
                    $(dis).html("Not available");
                    $(dis).attr("title",resp);
                 }
                 
             });  
         });
  </script>