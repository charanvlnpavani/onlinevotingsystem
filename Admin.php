<?php
if(isset($_POST['login']))
{
    if(($_POST['username']=="admin")&&($_POST['password']=="admin123"))
    {
        echo '<script>window.location.href="admin_login.php";</script>';
    }
    else
    {
        echo '<script>alert("Login Failure");</script>';
    }
}
?>

<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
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

                     <h3 align="center"><b>Admin</b></h3>
                    
                       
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
               <p align="center"><img src="image\vote.jpg" width="100%,auto" height="50%,auto"></p>


</body>
</html>
