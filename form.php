
<!DOCTYPE html>
<html>
<body>

<h1>Registration Form</h1>

<form method="post">

    Username: <input type="text" name="username"><br><br>

    Password: <input type="password" name="pass"><br><br>

    Confirm Password: <input type="password" name="cpass"><br><br>

    Email: <input type="email" name="email"><br><br>

    <input type="submit" name="register" value="Register">

</form>

<?php

if(isset($_POST['register']))
{
    if(empty($_POST['username']) ||
       empty($_POST['pass']) ||
       empty($_POST['cpass']) ||
       empty($_POST['email']))
    {
        die("Please fill all required fields");
    }

    if($_POST['pass'] != $_POST['cpass'])
    {
        echo "Password and confirm password should match";
    }
    else
    {
        echo "Successful registration";
    }
}

?>

</body>
</html>
