<?php
require_once "../db_config/config.php";

  // Generate Random ID
  $con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
  while(true){
    $invID = "INV" . str_pad(rand(1, 99999), 5, "0", STR_PAD_LEFT); // 5-digit random number
    $check = $con->prepare("SELECT inv_id FROM Inventory WHERE inv_id = ?");
    $check->bind_param("s", $invID);
    $check->execute();
    $result = $check->get_result();
    if($result->num_rows == 0){
      $result->free(); $con->close();
      echo $invID;
      break;
    }
  }
?>