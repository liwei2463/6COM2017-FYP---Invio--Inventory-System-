<?php
    require_once "../config.php";
    // Insert Stock Record
    global $invID, $invName, $invAmt, $invUnit, $expDate;
    (isset($_POST["inv_id"]))? $invID = trim($_POST["inv_id"]):$invID = "";
    (isset($_POST["inv_name"]))? $invName = trim($_POST["inv_name"]):$invName = "";
    (isset($_POST["inv_amt"]))? $invAmt = trim($_POST["inv_amt"]):$invAmt = "";
    (isset($_POST["inv_unit"]))? $invUnit = trim($_POST["inv_unit"]):$invUnit = "";
    (isset($_POST["exp_date"]))? $expDate = trim($_POST["exp_date"]):$expDate = "";
    $inv_balance = 0;

    if($_SERVER["REQUEST_METHOD"] === "POST" /*&& isset($_POST["insert-rec-btn"]*/){
        // Call validation functions
        $error["inv_name"] = checkInvName($invName);
        $error["inv_amt"] = checkInvAmt($invAmt);
        $error["inv_unit"] = checkInvUnit($invUnit);
        $error["exp_date"] = checkExpDate($expDate);
        $error = array_filter($error);  // Remove empty value in array
        if(empty($error)){
            $con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
            if(!$con){ die("Database connection error: " . mysqli_connect_error()); }
            $sql = "INSERT INTO Inventory (inv_id, inv_name, inv_balance, inv_total, inv_unit, create_date, expiry_date) VALUES (?,?,?,?,?,NOW(),?)";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("ssiiss", $invID, $invName, $inv_balance, $invAmt, $invUnit, $expDate);
            try{
                $stmt->execute();
                if($stmt->affected_rows > 0){ // Record inserted
                    echo json_encode(["status" => "success"]);
                }else{
                    echo json_encode(["status" => "failed"]);
                }
            }catch(mysqli_sql_exception $e){
                if ($e->getCode() == 1062) {
                    echo json_encode([
                        "status" => "failed", 
                        "errors" => "Inventory ID already exists!" 
                    ]);
                } else {
                    echo json_encode([
                        "status" => "failed", 
                        "errors" => "Database error: " . $e->getMessage()
                    ]);
                }
            }
        }else{
            echo json_encode(["status" => "error", "errors" => $error]);
        }
        exit;  // Stop HTML output
    }
    // Validation
    function checkInvName($invName){
        if($invName == null){
            return "Please fill-in <b>Inventory Name</b>!!";
        }else if(strlen($invName) > 100){
            return "<b>Inventory Name</b> is too long!! Please shorten it.";
        }
    }
    function checkExpDate($expDate){
        if(empty($expDate)){
            //return "Please select an Expiry Date!!";
        }else if(strtotime($expDate) < strtotime("today")){
            return "<b>Expiry Date</b> cannot be earlier than today!!";
        }
    }
    function checkInvAmt($invAmt){
        if($invAmt == null){
            return "Please fill-in <b>Amount</b> of inventory!!";
        }else if($invAmt < 0){
            return "<b>Amount</b> cannot be less than 0.";
        }else if($invAmt > 1000){
            return "<b>Amount</b> too much!! cannot more than 1000.";
        }
    }
    function checkInvUnit($invUnit){
        if($invUnit == null){
            return "Please fill-in <b>Unit</b> for inventory!!";
        }
    }
?>