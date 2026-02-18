<?php
  $db = new mysqli("localhost","root","","register1") or die("unable to connect");
  
  $p1db=mysqli_query($db,"select * from vote1");
  $p2db=mysqli_query($db,"select * from vote2");
  $p3db=mysqli_query($db,"select * from vote3");
  $p4db=mysqli_query($db,"select * from vote4");
  $p1count=0;
  $p2count=0;
  $p3count=0;
  $p4count=0;
  while($row=mysqli_fetch_assoc($p1db)){
	$p1count=$row['count'];
  }
  while($row=mysqli_fetch_assoc($p2db)){
	$p2count=$row['count'];
  }
  while($row=mysqli_fetch_assoc($p3db)){
	$p3count=$row['count'];
  }
  while($row=mysqli_fetch_assoc($p4db)){
	$p4count=$row['count'];
  }
  $x=10;
  echo '<script>
window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title:{
		text: "Voting System"
	},
	axisY: {
		title: "Persons are Voted"
	},
	data: [{        
		type: "column",  
		showInLegend: true, 
		legendMarkerColor: "grey",
		legendText: "MMbbl = one million barrels",
		dataPoints: [      
			{ y: '.$p1count.', label: "person1" },
			{ y: '.$p2count.',  label: "person2" },
			{ y: '.$p3count.',  label: "person3" },
			{ y: '.$p4count.',  label: "person4" },
			
		]
	}]
});
chart.render();

}
</script>';
?><!DOCTYPE HTML>
<html>
<head>
	<script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graphical Result</title>
<style>
	body{
		background-color: black;
		alignment-baseline: central;	
	}
</style>
</head>

<body >
	
  
</p><br><br><br><br><br>
<div id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
  
<script src="graph.js"></script><br><br><br>
<p align="center">
  <a href="Admin_login.php" ><button type="button" class="btn btn-outline-info">Back</button></a></p>

</body>
</html>