<?php
$query = "UPDATE table SET x = x + 1 WHERE id = '1'";
$q = mysql_query($query);
$selected_radio = $_GET['id'];
$query = "UPDATE table SET $selected_radio = $selected_radio + 1 WHERE id = '1'";
$q = mysql_query($query);
?>