<?php
    require_once "../config.php";
    // Modify Stock Record
    global $invID, $invName, $invAmt, $invUnit, $expDate;
    (isset($_POST["inv_id"]))? $invID = trim($_POST["inv_id"]):$invID = "";
    (isset($_POST["inv_name"]))? $invName = trim($_POST["inv_name"]):$invName = "";
    (isset($_POST["inv_amt"]))? $invAmt = trim($_POST["inv_amt"]):$invAmt = "";
    (isset($_POST["inv_unit"]))? $invUnit = trim($_POST["inv_unit"]):$invUnit = "";
    (isset($_POST["exp_date"]))? $expDate = trim($_POST["exp_date"]):$expDate = "";
    $inv_balance = 0;
    
    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if(!$con){ die("Database connection error: " . mysqli_connect_error()); }
    $sql = "UPDATE Student SET StudentName = ?, Gender = ?, Program = ? WHERE StudentID = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssss",$name, $gender, $program, $id);
    if($stmt->execute()){
        //successfully update
    }else{
        //unable to edit
    }
?>