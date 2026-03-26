<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="./css/invio-main.css" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"/>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <style>
            span.sidebar-overlay{
                display: contents;
                position: fixed;
                width: 100%; height: 100%;
                background-color: #474e5d80;
                backdrop-filter: blur(2px);
                z-index: 1;
            }
            div.sidebar-container{
                position: fixed;
                width: fit-content; height: 100%;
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
            div.sidebar-container:has(#toggle:not(:checked)){
                transform: translateX(-81%);
            }
            div.sidebar-container{
                transform: translateX(0);
                transform-origin: left;
                transition:
                    transform 0.4s ease;
            }
            div.sidebar-menu{
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                width: 250px; height: 100%;
                padding-top: 10px;
                background-color: #333333;
            }
            div.menu-list a{
                width: 99%;
                border-radius: 10px;
                padding: 8px;
                color: #e0e0e0;
                font-size: 20px;
                text-decoration: none;
            }
            div.menu-list a:focus{
                border-bottom: 3px solid #ffffa1;
            }
            div.menu-list a:hover{
                background-color: #616161;
                box-shadow: 0px 6px 6px #ffffa1;
                transform: translateY(-8%);
                transition: transform 0.3s ease;
                cursor: pointer;
            }
            div.menu-list span{
                vertical-align: middle;
                color: #e0e0e0;
            }
            fieldset.system-info{
                margin-top: auto;
                margin-bottom: 5px;
                border: 2px solid #1D1F21;
                border-radius: 10px;
                background-color: #2c2e30;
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
                $(window).on("load scroll resize", function(){
                    // Sidebar top position change dynamically
                    let header_bottom = $("header")[0].getBoundingClientRect().bottom;
                    $(".sidebar-container").css("top", header_bottom + "px");
                    $(".sidebar-overlay").css("top", header_bottom + "px");

                    // Sidebar height dynamically change (based on header visibility)
                    let header_percent = (header_bottom / window.innerHeight) * 100;
                    $(".sidebar-container").css("height", 100 - header_percent + "%");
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
    <div class="sidebar-container">
        <input type="checkbox" id="toggle" hidden/>
        <label class="menu-btn" for="toggle">
            <span class="menu-top"></span>
            <span class="menu-middle"></span>
            <span class="menu-bottom"></span>
        </label>
        <div class="sidebar-menu">
            <div class="menu-list" style="display: flex; flex-direction: column; align-items: center;">
                <a href="invio-stock_record.php"><span class="material-symbols-outlined">inventory</span> Stock Managment</a>
                <a href="#"><span class="material-symbols-outlined">payments</span> Purchase & Procurement</a>
                <a href="invio-ai_forecast.php"><i class="bi bi-stars" style="font-size: 25px;"></i>AI Forecasting</a>
                <a href="#"><span class="material-symbols-outlined">bar_chart_4_bars</span> Report & Analytics</a>
            </div>
            <fieldset class="system-info">
                <legend>System Status</legend>
                <p>IT Support<br/><!-- Add Tooltips-->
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
</html>