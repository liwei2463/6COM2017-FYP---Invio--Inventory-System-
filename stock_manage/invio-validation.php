<?php
  header('Content-Type: application/json; charset=utf-8');
  ini_set('html_errors', 0);
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  
  $error = [];
  foreach($_POST as $inputField => $inputValue){
    $finalInput = is_string($inputValue)?trim($inputValue):"";
    switch($inputField){
      case "inv_name":
        $result = checkInvName($finalInput);
        if(!empty($result)){ $error["inv_name"] = $result; }
        break;
      case "inv_amt":
        $result = checkInvAmt($finalInput);
        if(!empty($result)){ $error["inv_amt"] = $result; }
        break;
      case "inv_unit":
        $result = checkInvUnit($finalInput);
        if(!empty($result)){ $error["inv_unit"] = $result; }
        break;
      case "exp_date":
        $result = checkExpDate($finalInput);
        // Excluded expiry date check when modify stock
        if(!empty($result) && basename($_SERVER['PHP_SELF']) != "invio-modify_stock.php"){ $error["exp_date"] = $result; }
        break;
    }
  }
  if (isset($_FILES["inv_image"])) {
    $result = checkInvImage($_FILES["inv_image"] ?? null);  // Check uploaded image
  }
  if (!empty($result)) { $error["inv_image"] = $result; }

  $error = array_filter($error ?? []);  // Remove empty value in array
  // Insert basename not validation, no need echo just check $error
  if(basename($_SERVER['PHP_SELF']) == "invio-validation.php"){
    if(!empty($error)){
      echo json_encode(["errors" => $error]);
      exit;
    }else{
      echo json_encode(["errors" => null]);
    }
  }
  // Validation
  function checkInvName($invName){
    if ($invName == null || $invName == "") {
      return "Please fill-in <b>Inventory Name</b>!!";
    } else if (strlen($invName) > 100) {
      return "<b>Inventory Name</b> is too long!! Please shorten it.";
    }
  }
  function checkInvImage($invImage){
    // Check any images were uploaded (at least 1 image)
    if (empty($invImage["name"]) || $invImage["name"][0] == "") {
      return "Please upload at least one <b>Image</b>!!";
    }
    // Check quantity of images uploaded (MAX: 3)
    $imageCount = count(array_filter($invImage["name"]));
    if ($imageCount > 3) {
      return "Maximum <b>3 images</b> can be uploaded!!";
    }
    foreach ($invImage["tmp_name"] as $key => $tmpName) {
      if($tmpName != ""){
        $fileName = $invImage["name"][$key];
        $shortFileName = substr($fileName, 0, 10);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExt = ["jpg", "jpeg", "png", "webp"];
        $fileSize = $invImage["size"][$key];
        if(strlen($fileName) > 74){
          return "File name: <b>$shortFileName</b>... is too long!! Please shorten it.";
        }else if(!in_array($fileExt, $allowedExt)){
          // Check image format (Extensions)
          return "File <b>$fileName</b> has an invalid format!! Only JPG, PNG, or WEBP.";
        }else if($fileSize > 2 * 1024 * 1024){  // Check file size (limit 2MB)
          return "File <b>$fileName</b> is too large!! Max size is 2MB.";
        }else if($invImage["error"][$key] !== 0){  // Other upload errors
          return "There was an error uploading <b>$fileName</b>!!";
        }
      }
    }
  }
  function checkInvAmt($invAmt){
    if ($invAmt == null || $invAmt == "") {
      return "Please fill-in <b>Amount</b> of inventory!!";
    } else if (filter_var($invAmt, FILTER_VALIDATE_INT) == false) {
      return "<b>Amount</b> must be a whole number (integer).";
    } else if ($invAmt < 0) {
      return "<b>Amount</b> cannot be less than 0.";
    } else if ($invAmt > 1000) {
      return "<b>Amount</b> too much!! cannot more than 1000.";
    }
  }
  function checkInvUnit($invUnit){
    if ($invUnit == null) {
      return "Please fill-in <b>Unit</b> for inventory!!";
    } else if ($invUnit == "") {
      return "<b>Unit</b> cannnot be empty!!";
    }
  }
  function checkExpDate($expDate){
    if (empty($expDate)) {
      //return "Please select an Expiry Date!!";
    } else if (strtotime($expDate) < strtotime("today")) {
      return "<b>Expiry Date</b> cannot be earlier than today!!";
    }
  }
?>