<html>
    <head>
        <title>Record Stock</title>
        <link href="./css/invio-main.css" rel="stylesheet"/>
        <link href="./css/invio-stock_manage.css" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script>
            $(document).ready(function(){
                $(".add-record").on("click", function(){  // Initiallize add record form
                    $("#inv_name, #exp_date, #inv_amt, #inv_unit").val("");
                    $("#inv_name").css("height", "auto");
                    $(".error-msg").hide(); 
                    $(".insert-outcome").text("");
                });
                $("#multi-select").on("change", function(){  // Toggle multiple select on-off
                    if($(this).is(":checked")){
                        $(".select-box").prop("disabled", false);
                        $(".select-box").show();
                    }else{
                        $(".select-box").prop("disabled", true);
                        $(".select-box").hide();
                    }
                });
                $(document).on("click", ".stock-row", function(e) {  // Multiple select
                    // Avoid toggling twice when clicking on checkbox
                    if($(e.target).is('input[type="checkbox"], a, button')) return;
                    let checkbox = $(this).find(".select-box");
                    checkbox.prop("checked", !checkbox.prop("checked"));
                });
                $(".insert-overlay").click(function(event){  // Close overlay when click outside
                    if (event.target === event.currentTarget){
                        $(".insert-overlay").hide();
                    }
                });
                $("#inv_name").on("input", function(){  // Textarea height change dynamically
                    $(this).css("height", "auto");
                    $(this).css("height", this.scrollHeight + "px");
                });
                updateDateTime();                  // run once immediately
                setInterval(updateDateTime, 60000); // update every minute
                function updateDateTime(){  // Display current date-time dynamically
                    const now = new Date();
                    const datetime = now.toLocaleString("en-GB", {
                        day: "numeric", month: "short", year: "numeric",
                        hour: "2-digit", minute: "2-digit", hour12: false
                    }).replace(",", "");
                    $(".insert-datetime").html("Created on: <u>" + datetime + "</u>");
                }
            });
        </script>
        <script>
            $(document).ready(function(){
                // Display Stock Record
                $(window).on("load", retrieveSearchRecords());
                $(".clear-input").on("click", function(e){
                    $("#search-input").val(""); 
                    $(".clear-input").hide(); 
                    $("#search-input").css("width", "auto");
                    retrieveSearchRecords();
                });
                $("#search-input").on("input", function(e){ // Live Search Function
                    if($(this).val().length > 0){ $(".clear-input").show(); }
                    else{ $(".clear-input").hide(); }
                    $(this).css("width", "auto");  // Search bar width change dynamically
                    $(this).css("width", this.scrollWidth + "px");
                    retrieveSearchRecords();
                });
                function retrieveSearchRecords(){
                    $.ajax({
                        url: "./stock_manage/invio-retrieve_stock.php",
                        type: "GET",
                        data: { searchInv: $("#search-input").val() },
                        success: function(response){ 
                            $(".stock-data").html(response.rows);
                            $(".record-summary").html(response.summary);
                        },
                        error: function(xhr, status, error){
                            $(".stock-data").html("<tr><td colspan='6' style='text-align: left;'>Server Error: " + error + "</td></tr>");
                        }
                    });
                }
                $(".insert-stock").on("submit", function(e){  // Validation, Insert & Show Error (jQuery - AJAX)
                    e.preventDefault();
                    $.ajax({
                        url: "./stock_manage/invio-insert_stock.php",
                        type: "POST",
                        data: $(this).serialize(), // Automatically grabs all form inputs
                        dataType: "json",
                        success: function(response){
                            if(response.status === "success"){
                                $(".error-msg").hide();
                                $(".insert-outcome").html("<b>" + $("#inv_name").val() + "</b> has successfully inserted");
                                $(".insert-outcome").css("color", "#1B873E");
                                setTimeout(function(){  // Delay 3s before close
                                    $(".insert-overlay").hide();
                                }, 3000);
                            }else if(response.status === "failed"){
                                $(".insert-outcome").html("Failed to insert <b>" + $("#inv_name").val() + "</b>!! Please try again");
                                $(".insert-outcome").css("color", "#f44336");
                            }else if(response.status === "error"){
                                $(".inv_name-err").html(response.errors.inv_name);
                                $(".exp_date-err").html(response.errors.exp_date);
                                $(".inv_amt-err").html(response.errors.inv_amt);
                                $(".inv_unit-err").html(response.errors.inv_unit);
                                $(".error-msg").show();
                            }
                        },  
                        error: function(xhr, status, error){
                            $(".insert-outcome").html("Failed to insert <b>" + $("#inv_name").val() + "</b>!!<br/>Server Error: " + error);
                            $(".insert-outcome").css("color", "#f44336");
                        }
                    });
                });
            });
        </script>
    </head>
    <body>
        <?php include "./invio-header.php"; ?>
        <?php include "./invio-sidebar.php"; ?>
        <?php require_once "./config.php"; ?>
        <div style="position: relative; top: 15%; width: 80%; margin: auto;">
            <div class="search-bar">
                <input type="text" class="search-input" id="search-input" placeholder="Search Inventory..."/>
                <span class="search-underline"></span>
                <span class="material-symbols-outlined clear-input">close</span>
                <span class="material-symbols-outlined search-icon">search</span>
                <!-- <span class="search-tips" role="tooltip">[Enter] to search</span> -->
            </div>
            <button class="add-record" onclick="$('.insert-overlay').show();">
                <span class="material-symbols-outlined" style="vertical-align: middle;">docs_add_on</span>&nbsp;Add new record&nbsp;
            </button><br/><br/>
            <div class="multi-selc-controls">
                <input type="checkbox" id="multi-select" hidden/>
                <label class="multi-selc-btn" for="multi-select" role="button">
                    <span class="face_on">
                        <span class="material-symbols-outlined" style="vertical-align: middle;">select_all</span>Multiple Select
                    </span>
                    <span class="face_off">
                        <span class="material-symbols-outlined" style="vertical-align: middle;">close</span>Cancel Selection(6)
                    </span>
                </label>
                <button class="delete-record">
                    <span class="material-symbols-outlined" style="vertical-align: middle;">delete</span>&nbsp;Remove&nbsp;
                </button>
            </div>
            <div class="table-wrapper">
                <!-- Show Stock Record (in table) -->
                <table class="stock-record">
                    <colgroup>
                        <col><col style="width: 7%;">
                        <col style="width:38%;"><col style="width: 23%;">
                        <col style="width: 15%;"><col style="width: 15%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th></th><th>ID</th><th>Inventory</th><th>Sales + Balance</th><th>Status</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="stock-data">
                        <!-- Inventory data will be show here -->
                    </tbody>
                </table>
                <p class="record-summary"></p>
            </div>
        </div>
        <!-- Insert Stock Record Form -->
        <?php // Generate Random ID
            function randomInvId(){
                $con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
                while(true){
                    $invID = "INV" . str_pad(rand(1, 99999), 5, "0", STR_PAD_LEFT); // 5-digit random number
                    $check = $con->prepare("SELECT inv_id FROM Inventory WHERE inv_id = ?");
                    $check->bind_param("s", $invID);
                    $check->execute();
                    $result = $check->get_result();
                    if($result->num_rows == 0){
                        $result->free(); $con->close();
                        return $invID;
                    }
                }
            }
            $invID = randomInvId();
        ?>
        <div class="insert-overlay">
            <form method="POST" class="insert-stock">
                <div style="display: flex; justify-content: space-between;">
                    <label for="inv_id" style="color: #181818;"><b>INV_ID: <?php echo $invID; ?></b></label>
                    <input type="text" name="inv_id" id="inv_id" value="<?= $invID; ?>" hidden/>
                    <span class="material-symbols-outlined close-btn" onclick="$('.insert-overlay').hide();" title="Close">close</span>
                </div>
                <table class="insert-stock-grid">
                    <tr>
                        <td>
                            <label for="inv_name">Inventory Name<span style="color: red;">*</span></label><br/>
                            <textarea id="inv_name" name="inv_name" rows="1" style="width: 90%;"></textarea><br/>
                            <p class="inv_name-err error-msg"></p>
                        </td>
                        <td rowspan="2"><p style="color: #181818;">Upload Image</p></td>
                    </tr>
                    <tr>
                        <td>
                            <label for="exp_date">Expiry Date</label><br/>
                            <input type="date" id="exp_date" name="exp_date"/><br/>
                            <p class="exp_date-err error-msg"></p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="inv_amt">Amount</label><br/>
                            <input type="text" size="3" id="inv_amt" name="inv_amt"/><br/>
                            <p class="inv_amt-err error-msg"></p>
                        </td>
                        <td>
                            <label for="inv_unit">Unit</label><br/>
                            <input type="text" id="inv_unit" size="5" name="inv_unit"/><br/>
                            <p class="inv_unit-err error-msg"></p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <p class="insert-datetime" style="color: #181818;">Received Date: <u>date-time</u></p>
                        </td>
                    </tr>
                    <tr style="height: 30px;"></tr>
                    <tr>
                        <td>
                            <p class="insert-outcome"></p>
                        </td>
                        <td>
                            <input type="submit" value="Record Inventory" class="insert-rec-btn" name="insert-rec-btn"/>
                        </td>
                    </tr>
                </table>
            </form>
        </div>
        <!-- Display & Modify Record 
        <div class="dsply-mod-overlay">
            <form method="POST" class="insert-stock">
                <div style="display: flex; justify-content: space-between;">
                    <label for="inv_id" style="color: #181818;"><b>INV_ID: <?php echo $invID; ?></b></label>
                    <input type="text" name="inv_id" id="inv_id" value="<?= $invID; ?>" hidden/>
                    <span class="material-symbols-outlined close-btn" onclick="$('.insert-overlay').hide();" title="Close">close</span>
                </div>
                <table class="insert-stock-grid"></table>
            </form>
        </div>-->
    </body>
</html>