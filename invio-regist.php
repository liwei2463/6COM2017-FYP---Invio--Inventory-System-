<html>
    <head>
        <link rel="icon" href="./image/invio-logo.png"/>
        <title>Create Account</title>
        <link href="./css/invio-main.css" rel="stylesheet"/>
        <link href="./css/invio-register,login.css" rel="stylesheet"/>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    </head>
    <body>
        <?php include "./invio-header.php"; ?>
        <div class="regist-container">
            <div class="header-title">
                <p class="s-title">New Account</p>
                <p class="go-login">Already have account? <a href="invio-login.php">Login</a></p>
            </div>
            <form action="" class="fill-in-form">
                <div class="form-flexbox">
                    <div>
                        <label for="name">Full Name</label>
                        <input type="text" name="uname" id="uname" required placeholder="Enter your name">
                    </div>
                    <div>
                        <label for="email">Business Email</label>
                        <input type="email" name="email" id="email" required placeholder="Enter your email">
                    </div>
                    <div>
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required placeholder="Enter your password">
                        <input type="password" name="cpassword" id="cpassword" required placeholder="Confirm your password">
                    </div>
                    <div style="display: flex;">
                        <label for="userPosition">Position:&nbsp;</label>
                        <select name="userPosition" id="userPosition">
                            <option value="">Choose position</option>
                            <option value="Staff">Staff</option>
                            <option value="Admin">Admin</option>
                            <option value="Supervisor">Supervisor</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>
                    <br/>
                    <div>
                        <input type="checkbox" id="agree"/>
                        <label for="agree">By creating an account, you agree to our <a href="#">Terms & Privacy</a>.</label>
                    </div>
                    <!-- <p> Remember me </p> -->
                    <input type="submit" value="Create Account" id="register-btn"/>
                </div>
            </form>
        </div>
    </body>
</html>