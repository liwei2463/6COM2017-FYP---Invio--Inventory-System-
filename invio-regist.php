<html>
    <head>
        <title>Register Account</title>
        <link href="./css/invio-main.css" rel="stylesheet"/>
        <link href="./css/invio-register,login.css" rel="stylesheet"/>
    </head>
    <body>
        <?php include "./invio-header.php"; ?>
        <?php include "./invio-sidebar.php"; ?>
        <!-- <br><br><br><br><br><br><br><br><br><br><br><br>
        <br><br><br><br><br><br><br><br><br><br><br><br>
        <br><br><br><br><br><br><br><br><br><br><br><br>
        <br><br><br><br><br><br><br><br><br><br><br><br>
        <br><br><br><br><br><br><br><br><br><br><br><br>
        <br><br><br><br><br><br><br><br><br><br><br><br> -->
        <div class="border-box">
            <div class="header-title">
                <p class="s-title">Register Account</p>
                <p class="go-login">Already have account? <a href="invio-login.php">Login</a></p>
            </div>
            <form action="" class="fill-in-form">
                <div class="form-flexbox">
                    <label for="fname">First name : </label>
                    <input type="text" id="fname" value="John"/>
                    <label for="lname">Last name : </label>
                    <input type="text" id="lname" value="Doe"/>
                    <br/>
                    <div>
                        <input type="checkbox" id="agree"/>
                        <label for="agree">By creating an account, you agree to our <a href="#">Terms & Privacy</a>.</label>
                    </div>
                    <!-- <p> Remember me </p> -->
                    <input type="submit" value="Register" class="register-btn"/>
                </div>
            </form>
        </div>
    </body>
</html>