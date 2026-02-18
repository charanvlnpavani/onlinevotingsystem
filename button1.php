
<?php
$conn=new mysqli("localhost","root","","register1");


$branch=$_POST['branch'];

    $sql=$conn->query("insert into vote1(branch) values('$branch') ");
    $sql_1=$conn->query("insert into vote2(branch) values('$branch') ");
    $sql_2=$conn->query("insert into vote3(branch) values('$branch') ");
    $sql_3=$conn->query("insert into vote4(branch) values('$branch') ");







if($sql)
echo "Person1 Inserted Successfully";
elseif($sql_1)
echo "Person2 Inserted Successfully";
elseif($sql_2)
echo "Person3 Inserted Successfully";
elseif($sql_3)
echo "Person4 Inserted Successfully"

else
echo "<script type='text/javascript'>alert('your already voted');
</script>";
?>
<html>
    <head>
        <script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <br><br>
      <p align="center"> <a href="sinout.php"> <button class="btn btn-outline-danger">logout</button></a></p> 
    </body>
</html>