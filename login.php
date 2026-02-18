<?php
  $db = new mysqli("localhost","root","","register1") or die("unable to connect");
  session_start();
if(isset($_POST['login']))
{
	$username=$_POST['username'];
	$pw=$_POST['password'];
	$query=mysqli_query($db,"select * from form where name='".$username."'");
	$row=mysqli_fetch_assoc($query);
	
    if(($_POST['username']==$row['name'])&&($_POST['password']==$row['password_1']))
    {
        echo '<script>window.location.href="welcome.php";</script>';
		$_SESSION['username']=$row['name'];
		$_SESSION['vid']=$row['vid'];
		
    }
    else
    {
        echo '<script>alert("Login Failure");</script>';
    }
}
?>

<html>
<head>
    <title>User Login</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
    <style>
        div{
            margin: 10px;
            padding: 5px;
           
        }
        
        
         body{
            margin: 10px auto;
            padding: 5px;
            background-repeat: no-repeat; 
            
            
            background-size: cover;
        }
        tbody{
		  margin: auto;
		  padding: inherit;
		  
		}
	</style>
</head>

<body >
 <div class="container">            
               <form name="login" method="POST" action="">
                     <table align="center" class="table table-striped table-bordered">

                     <h3 align="center"><b>Login</b></h3>
                    
                       
                        <tr>
                            <td><b>Name:</b></td>
                           <td> <input name="username" id="username" type="text"  ></input></td>
                        </tr>
                        <tr>
                            <td><b>Password:</b></td>
                           <td> <input type="password" id="password" name="password" ></input></td>
                        </tr>
                    </table>
                    <div class="container" align="center">
                                 <button type="reset" class="btn btn-danger">Reset</button>
                                 <button type="submit" class="btn btn-success" name="login" onclick="validate()">Submit</button>
                            </div>
               </form>
             <p align="center">  <img src="image\login.jpg" width="100%" height="50%"></p>


</body>
</html>
