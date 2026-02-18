<?php
/* Form Required Field Validation */
foreach($_POST as $key=>$value) {
	if(empty($_POST[$key])) {
	$error_message = "All Fields are required";
	break;
	}
}


/* Password Matching Validation */
if($_POST['password'] != $_POST['confirm_password']){ 
$error_message = 'Passwords should be same<br>'; 
}



/* Email Validation */
if(!isset($error_message)) {
	if (!filter_var($_POST["userEmail"], FILTER_VALIDATE_EMAIL)) {
	$error_message = "Invalid Email Address";
	}
}



/* Validation to check if gender is selected */
if(!isset($error_message)) {
if(!isset($_POST["gender"])) {
$error_message = " All Fields are required";
}
}



//Mobile
$phoneNumber = $_POST['mobileno'];

if(!empty($phoneNumber)) // phone number is not empty
{
    if(preg_match('/^\d{10}$/',$phoneNumber)) // phone number is valid
    {
      $phoneNumber = '0' . $phoneNumber;

      // your other code here
    }
    else // phone number is not valid
    {
      echo 'Phone number invalid !';
    }
}
else // phone number is empty
{
  echo 'You must provid a phone number !';
}



//Date
if (isset($_POST['bdate'])){
    $bdate = $_POST['bdate'];
    $age = (date("Y-m-d") - $bdate);



}  //if age if 17 or younger error msg
if ($age < 18) {
    echo "Must 18 or older.";
}
else{ //if age is 120 or greather error msg
    if ($age > 120) {
        echo "Real age please.";
    }
    else{
        echo "$age";
    }
}


//Name
if(!preg_match("/^[a-zA-Z'-]+$/", $name)){
    echo '<h4 class="error">Name is not valid! It must not contain numbers   or special characters. <br> No letters or special characters allowed!</h4><a href="contact.php" class="button block">Go back and try again.</a>';
exit;



//Address validation
function fnc_address_validation($strFncAddress)
  {
    if (strlen($strFncAddress) > 50)
      {
        return '50 characters maximum';
      }
    elseif (strlen($strFncAddress) < 5)
      {
        return '5 characters minimum';
      }
    elseif (preg_match("/^[A-z0-9 ]+$/", $strFncAddress) != 1)
      {
        return 'Invalid characters: Allowed 0-9, A-z, space';
      }
    else
      {
        return false;
      }
  }

?>