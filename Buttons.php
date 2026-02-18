<!DOCTYPE html>
<?php
    session_start();
  $db = new mysqli("localhost","root","","register1") or die("unable to connect");
    $username=$_SESSION['vid'];
  if(isset($_POST['submit'])){
    $vote=$_POST['branch'];
    $p1='Person1';
    $p2='Person2';
    $p3='Person3';
    $p4='Person4';
    
   // echo "<script>alert('$vote');</script>";
    if($vote==$p1)
    {
        echo "<script>alert('Voted succesfully...Logging out');</script>";
    $selq=mysqli_query($db,"select * from vote1");
    while($count=mysqli_fetch_assoc($selq))
    {
    $count1=$count['count'];
    }
    $count1++;
    $selrow=mysqli_fetch_assoc($selq);
    $insq=mysqli_query($db,"insert into vote1(count,vid) values('$count1','$username')");
     header('location:sinout.php');
    
    }
    if($vote==$p2)
    {
    $selq=mysqli_query($db,"select count from vote2");
    while($count=mysqli_fetch_assoc($selq))
    {
    $count2=$count['count'];
    }
    $count2++;
    $selrow=mysqli_fetch_assoc($selq);
   
    $count=$selrow['count'];
    $count1=$count+1;
    $insq=mysqli_query($db,"insert into vote2(count,vid) values('$count2','$username')");
     header('location:sinout.php');
    }
    if($vote==$p3)
    {
    $selq=mysqli_query($db,"select count from vote1");
    while($count=mysqli_fetch_assoc($selq))
    {
    $count3=$count['count'];
    }
    $count3++;
    $selrow=mysqli_fetch_assoc($selq);

    $count=$selrow['count'];
    $count1=$count+1;
    $insq=mysqli_query($db,"insert into vote3(count,vid) values('$count3','$username')");
     header('location:sinout.php');
    }
    if($vote==$p4)
    {
    $selq=mysqli_query($db,"select count from vote1");
    while($count=mysqli_fetch_assoc($selq))
    {
    $count4=$count['count'];
    }
    $count4++;
    $selrow=mysqli_fetch_assoc($selq);
  
    $count=$selrow['count'];
    $count1=$count+1;
    $insq=mysqli_query($db,"insert into vote4(count,vid) values('$count4','$username')");
     header('location:sinout.php');
    }
  }
?>
<html>
<head>
    <title> Select Voting </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="count.js" type="text/javascript"></script>
    <style>
       
        div{
            margin: 5px;
            padding: 5px;
           
        }
        a{
            color: white;
            
        }
        
        
     body{
           
            
            background-repeat: no-repeat;
            background-attachment:fixed;
            background-position: center;
            background-size: 100%;
            display: inline;
            background-color:white;
        }
    </style>
</head>


<body >
       <div style="background-color:#00ffff">
    <br>
   <h5 id="welcome" align="center"><a style="color:#8B008B"><b>Welcome to </b><?php echo $_SESSION['username']; ?></a></h5>
        <h5 id="vote" name="vid" ><b><p style="color:#4B0082; text-align: center;" >Voter Id :-</b><?php echo $_SESSION['vid'];?></p></h5>
  <br>
</div>
    
     <div class="container">
    <a href="Admin_login.php" ></a>
</div>
    
    <div id="button">
    <div><p align="center" >  <img src="image\voteback.jpg" width="100%" height="50%"></p></div>
    <div style="overflow-x: auto;"  >
        <form  method="POST" >
            <table  class="table table-bordered" >
                <tr>
                    
                    <th><h4><b>Contestents</b></h4></th>
                    <th><h4><b>Voting</b></h4></th>
                    
                </tr>
                
                    <td><b>Person1</b></td>
                    <td> <input type="radio"   name="branch" value="Person1" required></input></td>
                    
                </tr>
                
                    <td><b>Person2</b></td>
                    <td> <input type="radio"  name="branch" value="Person2"  required></input></td>
                </tr>
                <tr>
                    <td><b>Person3</b></td>
                    <td> <input type="radio"   name="branch" value="Person3"  "required></input></td>
                </tr>
                <tr>
                    <td><b>Person4</b></td>
                    <td> <input type="radio"   name="branch"  value="Person4" required></input></td>
                </tr>
               
                    
            </table>
            
            <p align="center"> <button type="submit" name="submit" class="btn btn-success"  >Voting</button></p>
        </form>
    
        
        </div>
    </div>
    

</body>
</html>
   