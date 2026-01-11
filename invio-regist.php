<html>
    <head>
        <title>Register Account</title>
        <link href="./css/invio-main.css" rel="stylesheet"/>
        <link href="./css/invio-register,login.css" rel="stylesheet"/>
    </head>
    <body>
        <?php include "./invio-header.php"; ?>
        <?php include "./invio-sidebar.php"; ?>
        <div class="regist-container">
            <div class="header-title">
                <p class="s-title">Register Account</p>
                <p class="go-login">Already have account? <a href="invio-login.php">Login</a></p>
            </div>
            <form action="" class="fill-in-form">
                <div class="form-flexbox">
                    <input type="text" name="name" required placeholder="Enter your name">
                    <input type="email" name="email" required placeholder="Enter your email">
                    <input type="password" name="password" required placeholder="Enter your password">
                    <input type="password" name="cpassword" required placeholder="Confirm your password">
                    <select name="partCourse" style="padding: 1px;">
                        <option value="DIS">DIS</option>
                        <option value="DFT">DFT</option>
                        <option value="DCS">DCS</option>
                    </select>
                    <input type="submit" name="submit" value="Register now" class="form-btn">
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