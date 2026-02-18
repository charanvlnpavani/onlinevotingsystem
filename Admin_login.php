<!DOCTYPE html>

<html>
<head>
    <title>Admin Control Panel</title>
    <script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <style>
    h1{
        color: Red;
        font-family: "Times New Roman", Times, serif;
    }
    
        div{
            margin: 10px;
            padding: 5px;
           color: blue;
        }
        a{
            color: white;
            
        }
        a:hover{
            color: green;
            background-color: white;
        }
                 body{
           
            background-image: url('image/eb.jpg');
            background-repeat: no-repeat;
            background-attachment:fixed;
            background-position: center;
            background-size: 100%;
            display: inline;
            background-color:black;
            
    
        
            
        }
        h3{
            color: #80ff00;
            font-family: "Times New Roman", Times, serif;
        }
        
    </style>
</head>

<body >
   <div>
    <h1 align="center"> Android Voting System</h1>
    <div class="btn-group">
    <p align="center">
    
  <div class="container-fluid">
  
  
  <nav class="navbar navbar-expand beta-menu ">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" href="addparties.php" >Add Parties</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="graph.php">Voting Graph</a>
        
    </li>
    <li class="nav-item">
      <a class="nav-link"  href="logout.php">Logout</a>
        
    </li>
       
  </ul>
</nav>
</div>
</div>
    <div >
        <h3 align="center" >Welcome <?php echo "Admin"; ?></h3> 
    </div>
</div>



</body>
</html>
