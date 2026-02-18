
<!DOCTYPE html>

<html>
<head>
    <title>Voter Registeration</title>
    <script src="js/bootstrap.js"></script>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
    <script src="js/jquery.js"></script>
    <style>
        div{
            margin: 10px;
            padding: 5px;
           
        }
        
        
		 body{
           
            
            background-repeat: no-repeat;
            background-attachment:fixed;
            background-position: center;
            background-size: 100%;
            display: inline;
            background-color:black;
        }
        table{
            margin-top: 20px;
            margin-bottom: 30px;
            text-align: center;
            color: white;
		    
        }
    </style>
</head>

<body >
        <div class="container ">            
               <form name="frmRegistration" method="post" action="reg1.php" onsubmit="return password(this);">
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
                     <h3 align="center" style="color: white";>Enter Your Details</h3>
                    <table align="center" class="table table-hover">
                        
						
                       
                            <tr>
                            <td><b>Name:</b></td>
                           <td> <input type="text"  name="name" required placeholder="Enter your Name" ></input></td>
                        </tr>
                       
                        <tr>
                            <td><b>Password:</b></td>
                           <td> <input type="password" name="password_1" id="pass1" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" placeholder="Example@123"  onchange="form.password_2.pattern "= RegExp.escape(this.value);"required ></input></td><p>
                        </tr>
                        <tr>
                            <td><b>Confirm-Password:</b></td>
                           <td> <input type="password" name="password_2" id="pass2" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}" placeholder="Example@123" maxlength="16" onkeyup="checkPass()"></input></td>
                        </tr>
                        <tr>
                            <td><b>Email:</b></td>
                           <td> <input type="email" name="email" required placeholder="Example@gmail.com" pattern="[a-zA-Z0-9!#$%&'*+\/=?^_`{|}~.-]+@[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)*"
    required></input></td>
                        </tr>
                        <tr>
                            <td><b>Mobile:</b></td>
                           <td> <input type="number" id="phone"name="mobile"  placeholder="Enter your Mobile number" required="10"></input></td>
                        </tr>
                        
                        <tr>
                            <td><b>Gender:</b></td>
                           <td> <input type="radio"  name="gender1" value="Male" required>Male</input>
                           <input type="radio" name="gender1"  value="Fe-Male" required>Fe-Male</input></td>
                        </tr>
                        <tr>
                            <td><b>Day of Birth:</b></td>
                           <td> <input type="date" name="bdate" required></input></td>
                        </tr>
                        <tr>
                            <td><b>Voter id:</b></td>
                           <td> <input type="text" name="vid" id="vid1" placeholder="Enter ur id"  required="10" ></input></td>
                           
                        </tr>
                        <tr>
                            <td><b>Adderss:</b></td>
                           <td> <input type="text-box" width="20px" height=100px" name="address" placeholder="place your Adderss" required></input></td>
                           
                        </tr>
                        
                    </table>
                            <div class="container" align="center">
                                 <button type="reset"class="btn btn-danger">Reset</button>
                                 <button type="submit" class="btn btn-success" name="register" value="register">Register</button>
                            </div>
                </form>
            
            
        </div>


</body>
</html>
<script>
function checkPass()
{
    //Store the password field objects into variables ...
    var pass1 = document.getElementById('pass1');
    var pass2 = document.getElementById('pass2');
    //Store the Confimation Message Object ...

    //Set the colors we will be using ...
    var goodColor = "#66cc66";
    var badColor = "#ff6666";
    //Compare the values in the password field 
    //and the confirmation field
    if(pass1.value == pass2.value){
        //The passwords match. 
        //Set the color to the good color and inform
        //the user that they have entered the correct password 
        pass2.style.backgroundColor = goodColor;
        
    }else{
        //The passwords do not match.
        //Set the color to the bad color and
        //notify the user.
        pass2.style.backgroundColor = badColor;
        message.style.color = badColor;
        
    }
} 
function validatephone(phone) 
{
    var maintainplus = '';
    var numval = phone.value
    if ( numval.charAt(0)=='+' )
    {
        var maintainplus = '';
    }
    curphonevar = numval.replace(/[\\A-Za-z!"£$%^&\,*+_={};:'@#~,.Š\/<>?|`¬\]\[]/g,'');
    phone.value = maintainplus + curphonevar;
    var maintainplus = '';
    phone.focus;
}
// validates text only
function Validate(txt) {
    txt.value = txt.value.replace(/[^a-zA-Z-'\n\r.]+/g, '');
}
// validate email
function email_validate(email)
{
var regMail = /^([_a-zA-Z0-9-]+)(\.[_a-zA-Z0-9-]+)*@([a-zA-Z0-9-]+\.)+([a-zA-Z]{2,3})$/;

    if(regMail.test(email) == false)
    {
    document.getElementById("status").innerHTML    = "<span class='warning'>Email address is not valid yet.</span>";
    }
    else
    {
    document.getElementById("status").innerHTML	= "<span class='valid'>Thanks, you have entered a valid Email address!</span>";	
    }
}
// validate date of birth
function dob_validate(dob)
{
var regDOB = /^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/;

    if(regDOB.test(dob) == false)
    {
    document.getElementById("statusDOB").innerHTML	= "<span class='warning'>DOB is only used to verify your age.</span>";
    }
    else
    {
    document.getElementById("statusDOB").innerHTML	= "<span class='valid'>Thanks, you have entered a valid DOB!</span>";	
    }
}
// validate address
function add_validate(address)
{
var regAdd = /^(?=.*\d)[a-zA-Z\s\d\/]+$/;
  
    if(regAdd.test(address) == false)
    {
    document.getElementById("statusAdd").innerHTML	= "<span class='warning'>Address is not valid yet.</span>";
    }
    else
    {
    document.getElementById("statusAdd").innerHTML	= "<span class='valid'>Thanks, Address looks valid!</span>";	
    }
}


</script>
