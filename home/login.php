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
        <h1>Login</h1>
        <form action="loginDB.php" method="post">
            <div class="">
                <label for="email">Email</label>
                <input type="email" name="cusGmail" placeholder="example@gmai.com">
            </div>
                <!-- <br> -->
            <div class="">
                <label for="password">Password</label>
                <input type="password" name="cusPassword">
            </div>
            <button type="submit" name="login">LogIn</button>
        </form>

            <hr>
            <p>You don't have a Account please <a href="register.php">SignUp</a></p>
    </div>
</body>
</html>