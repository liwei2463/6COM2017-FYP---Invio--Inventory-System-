<html>
    <head>
        <link rel="icon" href="./image/invio-logo.png"/>
        <title>User Account</title>
        <link href="./css/invio-main.css" rel="stylesheet"/>
        <link href="./css/invio-account.css" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    </head>
    <body>
        <?php include "./invio-header.php"; ?>
        <?php include "./invio-sidebar.php"; ?>
        <div class="profile-account">
            <div class="profile-section">
                <div class="user-image">
                    <img src="./image/profile.png" class="profile-image"/>
                    <button class="upload-new-img">
                        <span class="material-symbols-outlined" style="vertical-align: middle;">background_replace</span>&nbsp;Upload&nbsp;
                    </button>
                </div>
                <div>
                    <h1 class="user-name">Jane Doe</h1>
                    <p style="font-size: 13px; color: #d3d3d3;">User ID: UID123456</p><br/>
                    <table class="user-info">
                        <colgroup>
                            <col><col><col><col style="width: 45px;"><col><col><col>
                        </colgroup>
                        <tr>
                            <td>Role</td><td>:</td><td><span class="material-symbols-outlined" style="vertical-align: middle; color: #9AF764;">badge</span> Administrator</td>
                            <td></td>
                            <td>Contact</td><td>:</td><td><span class="material-symbols-outlined" style="vertical-align: middle;">call</span>&nbsp;+6012-3456789</td>
                        </tr>
                        <tr>
                            <td colspan="3"></td>
                            <td></td>
                            <td></td><td></td><td><span class="material-symbols-outlined" style="vertical-align: middle;">mail</span>&nbsp;abc@gmail.com</td>
                        </tr>
                        <tr>
                            <td>Job Title</td><td>:</td><td>  </td>
                            <td></td>
                            <td>Gender</td><td>:</td><td>Male<span class="material-symbols-outlined" style="vertical-align: middle; color: #87BDE3;">male</span>
                            <span class="material-symbols-outlined" style="vertical-align: middle; color: #FF8DA1;">female</span></td>
                        </tr>
                        <tr>
                            <td>Department</td><td>:</td><td>  </td>
                            <td></td>
                            <td>Date of Birth</td><td>:</td><td>01 Jan 2026</td>
                        </tr>
                    </table>
                </div>
                <button class="edit-profile">
                    <span class="material-symbols-outlined" style="vertical-align: middle;">person_edit</span>&nbsp;Edit&nbsp;
                </button>
            </div>
            <hr style="margin: 15px 0px;"/>
            <div class="account-section">
                <h1 style="width: fit-content; margin: 0px;">Account</h1>
                <p>Status: Active | Disabled</p>
                <p>Last Login: 01/01/2026 10:26pm</p><br/>
                <form>
                    <table style="width: fit-content; border-collapse: separate; border-spacing: 0 15px;">
                        <tr>
                            <td><label for="password">Old Password</label></td><td>:</td>
                            <td><input type="password"/></td>
                        </tr>
                        <tr style="height: 3px;"></tr>
                        <tr>
                            <td><label for="password">New Password</label></td><td>:</td>
                            <td><input type="password"/></td>
                        </tr>
                        <tr>
                            <td colspan="3"><input type="button" value="Change Password" class="chg-password"/></td>
                        </tr>
                    </table>
                </form>
            </div>
            <hr style="margin: 15px 0px;"/>
        </div>
    </body>
</html>