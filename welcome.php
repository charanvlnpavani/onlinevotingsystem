<?php
session_start();
?>

<html>
<head>
    <title>Welcome User</title>
     <script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <style>
        div{
            margin: 5px auto;
            padding: 2px auto;
           
        }
        a{
            color: black;
            
        }
       
        body{
           
            background-image: url('image/vote1.jpg');
            background-repeat: no-repeat;
            background-attachment:fixed;
            background-position: center;
            background-size: 100%;
            display: inline;
            background-color:white;
        }
        .one{
             margin:auto;
            padding: 0px;
            text-align: center;
            
            
            
            background-color: green;
        }.two{
            margin:auto;
            padding: 0px;
            color: red;
        
        }
        p{
            text-align: justify;
            color: black;
            
        }
        h2{
            font-family: "Times New Roman", Times, serif;
        }
        
        
    </style>
</head>

<body>
   <div><br>
    <h2 align="center">Welcome to Android Voting System</h2>
  
  <nav class="navbar navbar-expand-sm bg-dark navbar-dark" align="center">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" href="#aboutus">About-us</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="Buttons.php#button" >Vote</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="custumerlogout.php">Logout</a>
      
    </li>
   
  </ul>
</nav>
  <div class="container-fluid one" >
    
        <h5 id="welcome" align="center"><a style="color:skyblue"><b>Welcome  </b><?php echo $_SESSION['username']; ?></a></h5>
        <h5 id="vote" name="vid" ><b><p style="color:yellow; text-align: center;" >Voter Id :-</b><?php echo $_SESSION['vid'];?></p></h5>
    </div>
  
</div>
    
         
    <div class="container-fluid two" id=>
      <section id="aboutus"><a name="project">  <h1 align="center" >About us</h1>
        <p style="color:blue;">The Project is named as Online Voting System which is an content based site. The aim of this project is to provide help to the people of different location. The technology used for the creation of this project is JAVA as the Front - End and the MY SQL as the back - End for the storage of data. The word Voteâ means to choose from a list , to elect or to determine. </p><p style="color:green">The main goal of voting (in a scenario involving the citizens of a given country) is to come up with leaders of the peopleâs choice. Most countries, India not an exception have problems when it comes to voting .</p><p style="color: black"> Some of the problems involved include ridging votes during election , insecure or inaccessible polling stations, inadequate polling materials and also inexperienced personnel. This online voting/polling system seeks to address the above issues. It should be noted that with this system in place, the users, citizens in this case shall be given ample time during the voting period. They shall also be trained on how to vote online before the election time.</p></a>
        </section>
    </div>
    <div>
        <p>
          

<script>
function myFunction() {
    var x = document.getElementById("myDIV").innerHTML;
    document.getElementById("vote").innerHTML = x;
}
</script>
        </p>
    </div>

</body>
</html>
