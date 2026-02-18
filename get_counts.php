<?php
$link = mysql_connect('server', 'user', 'password') or die('Cannot connect to database server');
mysql_select_db('database') or die('Cannot select database');
 
// get new count totals, pass as JSON
$rs = mysql_query("SELECT * FROM votecount") or die('Cannot get updated click counts');
if(mysql_num_rows($rs) > 0) {
   $out = "{ ";
   while($row = mysql_fetch_array($rs)) {
      $out .= "\"$row[vid]\" : $row[branch], ";
   }
   $out = substr($out, 0, strlen($out) - 2);
   $out .= " }";
    
   header("Content-type: application/json");
   echo $out;
}
?>