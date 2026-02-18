<?php
$link = mysql_connect('server', 'user', 'password') or die('Cannot connect to database server');
mysql_select_db('register1') or die('Cannot select database');
 
// if this is a postback ...
if(isset($_GET['color'])) {
   // create array of acceptable values
   $ok = array('red', 'green', 'blue', 'black');
   // if we have an acceptable value for color_name ...
   if(in_array($_GET['color'], $ok)) {
      // update the counter for that color
      $q = mysql_query("UPDATE colorcounter SET colorcount = colorcount + 1 WHERE colorname = '" . $_GET['color'] . "'") or die ("Error updating count for " . $_GET['color']);
   }
}

?>