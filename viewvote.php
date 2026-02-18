<!DOCTYPE html>

<html>
<head>
    <title>Voting System</title>
    <script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        div{
            margin: 20px;
            padding: 20px;
           
        }
        a{
            color: white;
            
        }
        body{
            margin: 20px;
            padding: 20px;
        }
        
    </style>
</head>

<body >
   <div>
    <div class="btn-group">

  <button type="button" class="btn btn-primary"><a href="addparties.php">Add Parties</a></button>
  <button type="button" class="btn btn-primary"><a href="viewvote.php">View Vote</a></button>
  <button type="button" class="btn btn-primary"><a href="logout.php">Logout</a></button>
  
  
</div>

    <div >
<div style="overflow-x: auto;" >
        <form action="button1.php" method="POST">
            <table  class="table table-bordered">
                <tr>
                    
                    <th><h2><b align="center">Contestant</b></h2></th>
                    <th><h2><b align="center">Voter id</b></h2></th>
                </tr>
                <?php
                $connection = mysqli_connect("localhost", "root", "","register1"); // Establishing Connection with Server
                //$db = mysqli_select_db("register1", $connection); // Selecting Database
                //MySQL Query to read data
                $query = mysqli_query( $connection,"select * from vote1");
                while ($row = mysqli_fetch_array($query)) {
                echo "<tr>
                            <td>".$row['person1']."</td>
                            
                </tr>";
                }
                ?>
              
</div>

            </table>
            
                 </form>
    
        
        </div>


    </div>

    <div>


    </div>

<div>


    </div>



</body>
</html>
