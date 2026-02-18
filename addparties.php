<!DOCTYPE html>
<?php
if(!isset($error_message)) {
if(!isset($_POST["gender"])) {
$error_message = " All Fields are required";
}
}


?>

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<style>
.marginTop{margin-top:20px;width:350px;text-align:left;}
#xxx_add_r{width:350px;text-align:left;}
</style>

    <title>Add Parties</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
    <style>
        div{
            margin: 10px;
            padding: 5px;
           
        }
        a{
            color: white;
            
        }
        body{
            margin: 10px;
            padding: 5px;
            background-color: black;
            color: white;
        }
        b{
            color: white;
        }
    </style>
</head>

<body >
   <h1 align="center" style="color: red">Add Parties</h1>
<br><br>

<!-- PriteshP23 -->
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<body id="page_bg">
<div class="center" align="center">
    <div id="wrapper_r">
        <div class="fullWidth header">
            <table>
                <tr>
                    <td colspan="2">Add Party names<td>
                </tr>
                <tr>
                    <input type="text"  placeholder="enter value" id="xxx_add_t" name="vote"/>
                    <td><input type="button" name="add" id="add" value="Add" /></td>
                    <td><input type="button" name="delete" id="delete" value="Delete" /></td>
                    
                </tr>
            </table>
            <div id="main">
            </div>
        </div>
    </div>
</div>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js" type="text/javascript"></script>
<script type="text/javascript">
jQuery(function(){
    jQuery('#add').click(function(){
        if(jQuery('#xxx_add_e').length){
            return false;
        }else{
            //var name = jQuery.trim(jQuery('#radio').val());
            var elem = '<input type="radio" name="" id="xxx_add_e" />';
            var row = '<div id="xxx_add_r"><span>'+elem+'</span><span id="xxx_add_label"></span> <span id="xxx_add_btns"><span><input type="button" value="okay" id="xxx_add_y" onclick="xaddElement();" /></span> <span><input type="button" value="cancel" id="xxx_add_n" onclick="xcancelElement();" /></span></span></div>';
            jQuery('#main').prepend(row);
        }
    });
    jQuery('#delete').click(function(){
        for(var i=0; i<jQuery(':radio').length; i++){
            var rad = jQuery(':radio')[i];
            if(jQuery(rad).is(':checked')){
                //make an ajax call here to delete record from database
                jQuery('#'+jQuery(rad).attr('id')+'_r').remove();
            }
        }
    });
});
function xaddElement(){
        var val = jQuery('#xxx_add_t').val();
        ////Make an ajax call to add element data in database
        jQuery('#xxx_add_btns').remove();
        jQuery('#xxx_add_label').text(val);
        jQuery('#xxx_add_label').attr('id',val+'_label');
        jQuery('#xxx_add_r').attr('class','marginTop');
        jQuery('#xxx_add_r').attr('id',val+'_r');
        jQuery('#xxx_add_e').attr('name',val);
        jQuery('#xxx_add_e').attr('id',val);
}
function xcancelElement(){
    jQuery('#xxx_add_r').remove();
}
</script>
<p align="center">
  <a href="Admin_login.php" ><button type="button" class="btn btn-outline-info">Back</button></a></p>


    </div>



</body>
</html>
