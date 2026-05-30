<html>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./image/invio-logo.png" />
    <link href="./css/invio-main.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
      header {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        position: fixed;
        width: 100%;
        border-bottom: 2px solid #3C3E40;
        background-color: transparent;
        z-index: 999;
        transition: top 0.3s;
      }
      div.invio-logo {
        display: flex;
        gap: 5px;
        align-items: center;
        width: fit-content;
        margin: 5px;
      }
      div.invio-logo:hover {
        opacity: 0.8;
        cursor: pointer;
      }
      .invio-logo img {
        width: 25%;
        height: auto;
      }
      .invio-logo p {
        font-family: Verdana, Geneva, Tahoma, sans-serif;
        font-size: 32px;
        font-weight: bold;
        color: #ffffa1;
      }
      img.profile-img {
        height: 100%;
        max-height: 50px;
        width: auto;
        margin: 5px 15px;
      }
      .profile-img+.material-symbols-outlined {
        position: absolute;
        bottom: 0;
        right: 5px;
        vertical-align: middle;
        color: #9AF764;
      }
      div.drpdwn-content {
        position: absolute;
        right: 0;
        margin-top: 2px;
        width: fit-content;
        background-color: #353839;
        opacity: 0;
        /* Roll Down animation */
        transform: scaleY(0);
        transform-origin: top;
      }
      div.profile-button:hover .drpdwn-content {
        display: flex;
        flex-direction: column;
        /* Dropdown menu appear */
        transform: scaleY(1);
        opacity: 1;
        transition:
          transform 0.25s ease;
        opacity 0.2s ease,
      }
      div.drpdwn-content a {
        font-size: 15px;
        text-decoration: none;
        padding: 5px 10px;
      }
      div.drpdwn-content a:hover {
        background-color: #444648;
      }
    </style>
    <script>
      $(document).ready(function() {
        history.scrollRestoration = "auto";  // Browser default scroll to memory (auto/mannual)
        /*$(window).on("load", function() {  // Auto scroll to top most when reload the page
          $("html, body").animate({ scrollTop: 0 }, 500); // 500ms for a smooth slide
          history.scrollRestoration = "manual";  // Disable browser default scroll to memory
        });*/
        let prevScroll = window.scrollY;
        $(window).on("scroll", function() {  // Header visibility change dynamically
          let currentScroll = window.scrollY;
          if (prevScroll > currentScroll) { // Scrolling Up
            $("header").css("translate", "0px 0px");
            //$("header").css("top", "0");
          } else { // Scrolling Down
            $("header").css("translate", "0px -70px");
            //$("header").css("top", "-70px");
          }
          prevScroll = currentScroll;
        });
      });
    </script>
  </head>
  <header>
    <?php //include "./invio-header.php"; ?>
    <div class="invio-logo" onclick="window.location.href='invio-stock_record.php';">
      <img src="./image/invio-logo.png" alt="logo" />
      <p>Invio</p>
    </div>
    <div class="profile-button">
      <img src="./image/profile.png" onclick="window.location.href='invio-account.php';" class="profile-img" />
      <span class="material-symbols-outlined">badge</span>
      <div class="drpdwn-content">
        <a href="invio-account.php"><span class="material-symbols-outlined"
            style="vertical-align:middle;">account_box</span>Account</a> <!--profile and account view-->
        <a href="invio-account.php"><span class="material-symbols-outlined"
            style="vertical-align:middle;">switch_access_2</span>Switch Account</a>
        <a href="invio-regist.php"><span class="material-symbols-outlined"
            style="vertical-align:middle;">logout</span>Log Out</a>
      </div>
    </div>
  </header>
</html>