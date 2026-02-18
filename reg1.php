<?php
//session_start();
//$username="root";
//$pass="";
//$dbname="register1";
//$errors=array();
  
  $db = new mysqli("localhost","root","","register1") or die("unable to connect");
    
if(isset($_POST['register']))
{
    $name=$_POST['name'];
    
    $password_1=$_POST['password_1'];
    $password_2=$_POST['password_2'];
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $gender1=$_POST['gender1'];
    $bdate=$_POST['bdate'];
    $vid=$_POST['vid'];
    $address=$_POST['address'];
   //if(count($errors)==0)
    //{
        $sql="INSERT INTO form(name, password_1, password_2, email, mobile, gender1,  bdate, vid, address) VALUES ('$name','$password_1','$password_2','$email','$mobile','$gender1','$bdate','$vid','$address')";
       if($db->query($sql)==TRUE)
       {
       //if($result)
        echo "<script>alert('Voter Registered successfully!!!');</script>";
        header("location:login.php");
       }
    
       else
       {
         echo "insertion failed, ".mysqli_error($db);
        }
        //$_SESSION['username']=$username;
        //$_SESSION['success']="you are logged in";
    }

//}
?>