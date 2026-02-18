<?php
   $servername="localhost";
   $username="root";
   $password="";
   $dbname="register1";
   $con=mysqli_connect($servername,$username,$password,$dbname);
   $sql="select count (person1||person2||person3||person4||person5) as total from vote1";
   $result=mysqli_query($con.$sql);
   $values=mysqli_fetch_assoc($result);
   $num=$values['total'];
   echo $num;
   ?>