<html>
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./image/invio-logo.png"/>
    <link href="./css/invio-main.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-25..0"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
      span.sidebar-overlay{
        display: contents;
        position: fixed; top: 65px;
        width: 100%; height: 100%;
        background-color: #474e5d80;
        backdrop-filter: blur(2px);
        z-index: 1;
      }
      aside.sidebar-container{
        position: fixed; top: 65px;
        width: fit-content; height: calc(100vh - 60px);;
        z-index: 2;
      }
      label.menu-btn {
        position: relative;
        float: right;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 40px; aspect-ratio: 5/4;
        margin: 10px;
        cursor: pointer;
        transition: transform 0.5s linear;
      }
      label.menu-btn span {
        width: 90%; height: 17.5%;
        background: #f1faee;
        border-radius: 100px;
        transition: transform 0.5s linear;
      }
      #toggle:checked + label.menu-btn:hover span {
        background: #f44336;
      }
      #toggle:checked + label.menu-btn {
        align-content: center;
        transition-duration: 0.5s;
        transform: rotate(180deg);
      }
      #toggle:checked + label.menu-btn span.menu-top {
        width: 96%;
        transform: rotate(45deg);
        transform-origin: left;
        transition: transform 0.5s linear;
      }
      #toggle:checked + label.menu-btn span.menu-middle {
        transform: scaleX(0);
        transition: transform 0.1s linear;
      }
      #toggle:checked + label.menu-btn span.menu-bottom {
        width: 96%;
        box-shadow: 0 0 10px #495057;
        transform: rotate(-45deg);
        transform-origin: left;
        transition: transform 0.5s linear;
      }
      aside.sidebar-container:has(#toggle:not(:checked)){
        transform: translateX(-81%);
      }
      aside.sidebar-container{
        transform: translateX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
      }
      div.sidebar-menu{
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 250px; height: 100%;
        padding: 10px 0px;
        background-color: #2C2E30;
      }
      div.menu-list a{
        align-self: flex-start;
        display: flex;
        align-items: center;
        width: 89%;  /*!!!!!!!*/
        margin: 3px 10px;
        border-radius: 10px;
        padding: 8px;
        color: #FFFAFA;
        font-size: 18px;
        text-decoration: none;
      }
      div.menu-list a:not(.current):hover{
        color: #ff983f;
        background-color: #ff660040;
        transform: translateY(-8%);
        transition: transform 0.3s ease;
        cursor: pointer;
      }
      div.menu-list a.current{
        color: #c9cccf;
        background-color: #3a3d40;
        cursor: default;
      }
      div.menu-list a.current:hover{
        background-color: #e0e0e066;
      }
      p.tech-support{
        display: flex;
        align-items: center;
        margin: 3px 6px;
        padding: 4px;
        font-size: 18px;
        font-weight: bold;
      }
      p.tech-support:hover{
        color: #FF6600;
      }
      fieldset.system-info{
        display: none;
        margin-top: auto;
        margin-bottom: 5px;
        border: 2px solid #1D1F21;
        border-radius: 10px;
        background-color: #2c2e30;
      }
      p.tech-support:hover + .system-info{
        display: block;
      }
      fieldset.system-info a{
        font-size: 13px;
        font-weight: normal;
        text-decoration: solid;
      }
      div.system-status p{
        font-size: 13px;
      }
      /*@media screen and (max-width: 700px) {
        .sidebar {
          width: 100%;
          height: auto;
          position: relative;
        }
        .sidebar a {float: left;}
        div.content {margin-left: 0;}
      }

      @media screen and (max-width: 400px) {
        .sidebar a {
          text-align: center;
          float: none;
        }
      }*/
    </style>
    <script>
      $(document).ready(function(){
        /*$(window).on("load scroll resize", function(){
          // Sidebar top position change dynamically
          let header_bottom = $("header")[0].getBoundingClientRect().bottom;
          $(".sidebar-container").css("top", header_bottom + "px");
          $(".sidebar-overlay").css("top", header_bottom + "px");

          // Sidebar height dynamically change (based on header visibility)
          let header_percent = (header_bottom / window.innerHeight) * 100;
          $(".sidebar-container").css("height", 100 - header_percent + "%");
        });*/
        $("div.menu-list > a").each(function(){
          if(window.location.href.includes(this.href)){
            $(this).addClass("current");  // Only add .current for clicked <a>
          }else{
            $(this).removeClass("current");
          }
        });
        $("div.menu-list > a").on("click", function(e){  // Sidebar current page
          if($(this).hasClass("current")){
            e.preventDefault();  // Stop default reload
            $("#toggle").prop("checked", false).trigger("change");
          }
        });
        $("#toggle").on("change", overlayBehave);  // Toggle sidebar
        $(".sidebar-overlay").click(function(event){  // Toggle sidebar (by overlay)
          if (event.target === event.currentTarget){
            $("#toggle").prop("checked", false);
            overlayBehave();
          }
        });
        function overlayBehave(){  // Toggle sidebar display
          if(this.checked){
            $(".sidebar-overlay").css("display", "block");
          }else{
            $(".sidebar-overlay").css("display", "contents");
          }
        }
      });
    </script>
  </head>
  <?php //include "./invio-sidebar.php"; ?>
  <span class="sidebar-overlay"></span>
  <aside class="sidebar-container">
    <input type="checkbox" id="toggle" hidden/>
    <label class="menu-btn" for="toggle">
      <span class="menu-top"></span>
      <span class="menu-middle"></span>
      <span class="menu-bottom"></span>
    </label>
    <div class="sidebar-menu">
      <div class="menu-list" style="display: flex; flex-direction: column; align-items: center;">
        <a href="invio-stock_record.php"><i class="material-symbols-outlined">inventory</i>&nbsp;Stock Managment</a>
        <a href="invio-purchase_procurement.php"><i class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shopping_cart</i>&nbsp;Procurement</a>
        <a href="invio-ai_forecast.php"><i class="bi bi-stars" style="font-size: 25px;"></i>&nbsp;AI Forecasting</a>
        <a href="invio-report_analytics.php"><i class="material-symbols-outlined">bar_chart_4_bars</i>&nbsp;Report & Analytics</a>
      </div>
      <div>
        <p class="tech-support">
          <i class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1, 'wght' 700;">help</i>
          &nbsp;Support
        </p>
        <fieldset class="system-info">
          <legend>System Status</legend>
          <p>Technical Support<br/>
          📞 <a href="tel:+60123456789">+6012-3456789</a><br/>
          📧 <a href="mailto:it.support@company.com">it.support@company.com</a><br/>
          </p>
          <div class="system-status">
            <p>logged in as: admin</p>
            <p style="margin-top: 3px;">
              <span class="material-symbols-outlined" style="font-size: 18px; color: #3dc13c; vertical-align: middle;">sync</span>
              last sync: 10:42 | version: v1.2.3
            </p>
          </div>
        </fieldset>
      </div>
    </div>
  </aside>
</html>