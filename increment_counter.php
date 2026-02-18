<?php
$link = mysql_connect('server', 'user', 'password') or die('Cannot connect to database server');
mysql_select_db('database') or die('Cannot select database');
 
// if this is a postback ...
if(isset($_GET['color'])) {
   // create array of acceptable values
   $ok = array('person1', 'person2', 'person3', 'person4');
   // if we have an acceptable value for color_name ...
   if(in_array($_GET['color'], $ok)) {
      // update the counter for that color
      $q = mysql_query("UPDATE vote1 SET colorcount = colorcount + 1 WHERE colorname = '" . $_GET['color'] . "'") or die ("Error updating count for " . $_GET['color']);
   }
}
?>