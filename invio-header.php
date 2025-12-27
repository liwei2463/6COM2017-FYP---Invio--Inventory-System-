<html>
    <head>
        <meta charset="UTF-8">
        <link href="./css/invio-main.css" rel="stylesheet"/>
        <style>
            div.header-container{
                display: flex;
                flex-direction: row;
                justify-content: space-between;
                position: fixed;
                top: 0; left: 0;
                width: 100%;
                background-color: #2c2e30;
                transition: top 0.3s;
            }
            div.invio-logo{
                display: flex;
                gap: 5px;
                align-items: center;
                width: fit-content;
                margin: 5px;
            }
            div.invio-logo:hover{
                opacity: 0.8;
                cursor: pointer;
            }
            .invio-logo img{
                width: 25%;
                height: auto;
            }
            .invio-logo p{
                font-family: Verdana, Geneva, Tahoma, sans-serif; 
                font-size: 32px;
                font-weight: bold;
                color: #ffffa1;
            }
            img.profile-img{
                height: 100%;
                max-height: 45px;
                width: auto;
                margin: 5px 15px;
            }
            div.drpdwn-content{
                position: absolute;
                right: 0;
                width: 150px;
                background-color: #353839;
                /* Roll Down animation */
                transform: scaleY(0);
                transform-origin: top;
                opacity: 0;
                overflow: hidden;
            }
            div.profile-button:hover .drpdwn-content{
                display: flex;
                flex-direction: column;
                /* Dropdown menu appear */
                transform: scaleY(1);
                opacity: 1;
                transition:
                    transform 0.25s ease;
                    opacity 0.2s ease,
            }
            div.drpdwn-content a{
                font-size: 15px;
                text-decoration: none;
                padding: 5px 10px;
            }
            div.drpdwn-content a:hover{
                background-color: #444648;
            }
        </style>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                let prevScroll = window.pageYOffset || window.scrollY;
                window.onscroll = function() {
                    const header = document.querySelector(".header-container"); 
                    let currentScroll = window.pageYOffset || window.scrollY;
                    if (prevScroll > currentScroll) {
                        header.style.top = "0";
                    } else {
                        header.style.top = "-60px";
                    }
                    prevScroll = currentScroll;
                }
            });
        </script>
    </head>
    <body>
        <?php //include "./invio-header.php"; ?>
        <div class="header-container">
            <div class="invio-logo">
                <img src="./image/invio-logo.png" onclick="window.location.href='invio-home.php';" alt="logo"/>
                <p>Invio</p>
            </div>
            <div class="profile-button">
                <img src="./image/profile.png" onclick="window.location.href='invio-profile.php';" class="profile-img"/>
                <div class="drpdwn-content">
                    <a href="invio-account.php">Account</a>
                    <a href="invio-account.php">Switch Account</a>
                    <a href="invio-login.php">Log Out</a>
                </div>
            </div>
        </div>
    </body>
</html>