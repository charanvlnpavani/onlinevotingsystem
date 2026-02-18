<?php
$dbpwd="";
$servername="localhost";
$username="root";
$password="";
$dbname="register1";
$conn=new mysqli($servername,$username,$password,$dbname);
if(!$conn)
{
	die("could not connected:".mysqli_error());

}
$username=$_POST['username'];
$password=$_POST['password'];
$result=$conn->query("select * from admin where username='$username' and password='$password'")
or die("could not connect");
$row=mysqli_fetch_array($result);
if($row['username']==$username && $row['password']==$password)

{	header("Location:Register1.php");
		exit;
	}
	else 
	{
		echo " username does not exist";
	}

?>