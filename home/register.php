<!-- <?php
    require '../connect.php';
?> -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="">
        <h1>SignUP</h1>
        <form action="registerDB.php" method="post">
            <div class="">
                <label for="cusName">Name</label>
                <input type="text" name="cusName" placeholder="">
            </div>
            <div class="">
                <label for="cusTel">Telephone</label>
                <input type="text" name="cusGmail" placeholder="">
            </div>
            <div class="">
                <label for="cusGmail">Email</label>
                <input type="email" name="cusGmail" placeholder="">
            </div>
            <div class="">
                <label for="cusPass">Password</label>
                <input type="password" name="cusPassword" placeholder="">
            </div>
            <div class="">
                <label for="cusPassCon">Password Confirm</label>
                <input type="password" name="cusPassCon" placeholder="">
            </div>
            <div class="">
                <label for="Address">Address</label>
                <input type="text" name="Address" placeholder="">
            </div>
            <button type="submit" name="signup">SignUp</button>
        </form>

            <hr>
            <p>If You have a Account please <a href="login.php">Login</a></p>
    </div>
</body>
</html>