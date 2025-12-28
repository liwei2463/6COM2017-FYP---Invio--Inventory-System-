<html>
    <head>
        <meta charset="UTF-8">
        <link href="./css/invio-main.css" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
        <style>
            span.greybg{
                display: contents;
                position: fixed;
                width: 100%; height: 100%;
                background-color: #474e5d;
                opacity: 80%;
                z-index: 1;
            }
            div.sidebar-container{
                position: fixed;
                width: fit-content; height: 100%;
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
            #toggle:not(:checked) ~ div.sidebar-menu{
                width: 0px;
                transform: translateX(-100%);
            }
            #toggle:not(:checked) ~ div.sidebar-menu *{
                visibility: hidden;
            }
            div.sidebar-menu{
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                width: 250px; height: 100%;
                padding-top: 10px;
                background-color: #333333;
                transform: translateX(0);
                transform-origin: left;
                transition:
                    width 0.3s ease,
                    transform 0.3s ease;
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
                border-bottom: 4px solid #ffffa1;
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
            document.addEventListener("DOMContentLoaded", () => {
                window.addEventListener("load", updateSidemenuPos);
                window.addEventListener("scroll", updateSidemenuPos);
                window.addEventListener("resize", updateSidemenuPos);
                function updateSidemenuPos() {
                    const header = document.querySelector(".header-container");
                    const header_bottom = header?.getBoundingClientRect().bottom ?? 0;
                    document.querySelector(".sidebar-container").style.top = header_bottom + "px";
                    document.querySelector(".greybg").style.top = header_bottom + "px";

                    const header_percent = (header_bottom / window.innerHeight) * 100;
                    document.querySelector(".sidebar-container").style.height = (100 - header_percent) + "%";
                    
                }
                document.querySelector("#toggle").addEventListener("change", greyBgBehave);
                function greyBgBehave(){
                    if(this.checked){
                        document.querySelector(".greybg").style.display="block";
                    }else{
                        document.querySelector(".greybg").style.display="contents";
                    }
                }
                document.querySelector(".greybg").addEventListener("click", (event) => {
                    if (event.target === event.currentTarget){
                        document.querySelector("#toggle").checked = false;
                        greyBgBehave();
                    }
                });
            });
        </script>
    </head>
    <body>
        <?php //include "./invio-sidebar.php"; ?>
        <span class="greybg">
            <div class="sidebar-container">
                <input type="checkbox" id="toggle" hidden/>
                <label class="menu-btn" for="toggle">
                    <span class="menu-top"></span>
                    <span class="menu-middle"></span>
                    <span class="menu-bottom"></span>
                </label>
                <div class="sidebar-menu">
                    <div class="menu-list" style="display: flex; flex-direction: column;">
                        <a href="#"><span class="material-symbols-outlined"> inventory</span> Stock Managment</a>
                        <a href="#"><span class="material-symbols-outlined">bar_chart_4_bars</span> Report Generator</a>
                    </div>
                    <fieldset class="system-info">
                        <legend>System Status</legend>
                        <p>IT Support<br/>
                        📞 <a href="tel:+60123456789">+6012-3456789</a><br/>
                        📧 <a href="mailto:it.support@company.com">it.support@company.com</a><br/>
                        </p>
                        <div class="system-status">
                            <p>logged in as: admin</p>
                            <p style="margin-top: 3px;">
                                <i class="material-icons" style="font-size: 18px; color: #3dc13c; vertical-align: middle;">sync</i>
                                last sync: 10:42 | version: v1.2.3
                            </p>
                        </div>
                    </fieldset>
                </div>
            </div>
        </span>
    </body>
</html>