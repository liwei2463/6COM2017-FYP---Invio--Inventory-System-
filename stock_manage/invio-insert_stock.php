<?php
	require_once "../db_config/config.php";
	include "./invio-validation.php";
	header('Content-Type: application/json; charset=utf-8');
	ini_set('html_errors', 0);
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);

	// Variables Declaration
	global $invID, $invName, $invAmt, $invUnit, $expDate;
	$invID = (isset($_POST["inv_id"]))? trim($_POST["inv_id"]) : "";
	$invName = (isset($_POST["inv_name"]))? trim($_POST["inv_name"]) : "";
	$imgPath = [];
	if (isset($_FILES["inv_image"])) {
		foreach ($_FILES["inv_image"]["tmp_name"] as $key => $tmpName) {
			$fileName = time() . "_" . $_FILES["inv_image"]["name"][$key];
			$dir_File = "../upload/" . $fileName;
			if(move_uploaded_file($tmpName, $dir_File)){  // Upload images into server
				$imgPath[] = $fileName;
			}
		}
	}
	$invAmt = (isset($_POST["inv_amt"]))? trim($_POST["inv_amt"]) : "";
	$invUnit = (isset($_POST["inv_unit"]))? trim($_POST["inv_unit"]) : "";
	$expDate = (isset($_POST["exp_date"]))? trim($_POST["exp_date"]) : "";
	$invBalc = 0;
	
	// Insert Stock Record
	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
		if(!$con){ die("Database connection error: " . mysqli_connect_error()); }
		$sql = "INSERT INTO Inventory (inv_id, inv_name, inv_image1, inv_image2, inv_image3, 
		inv_balance, inv_total, inv_unit, create_date, expiry_date) VALUES (?,?,?,?,?,?,?,?,NOW(),?)";
		$stmt = $con->prepare($sql);
		$stmt->bind_param("sssssiiss", $invID, $invName, $imgPath[0], $imgPath[1], $imgPath[2], 
		$invBalc, $invAmt, $invUnit, $expDate);
		try{
			if(empty($error)){
				$stmt->execute();
				if ($stmt->affected_rows > 0) { // Record inserted
					echo json_encode(["status" => "success"]);
				} else {
					echo json_encode(["status" => "failed"]);
				}
			}else{
				echo json_encode(["status" => "error"]);
			}
		}catch(mysqli_sql_exception $e){
			if($e->getCode() == 1062){
				echo json_encode([
					"status" => "failed", 
					"errors" => "Inventory ID already exists!" 
				]);
			}else{
				echo json_encode([
					"status" => "failed", 
					"errors" => "Database error: " . $e->getMessage()
				]);
			}
		}
		exit;  // Stop HTML output
	}
?>