<?php
require_once "../db_config/config.php";
	include "./invio-validation.php";
	header('Content-Type: application/json; charset=utf-8');
	ini_set('html_errors', 0);
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);

	// Variables Declaration
	global $invID, $invName, $oriImgs, $invAmt, $invUnit, $expDate;
	$invID = (isset($_POST["inv_id"])) ? trim($_POST["inv_id"]) : "";
	$invName = (isset($_POST["inv_name"])) ? trim($_POST["inv_name"]) : "";
	// File Name only (String) ↓
	$oriImgs = (isset($_POST["oriImages"])) ? array_filter($_POST["oriImages"]) : [];
	$imgPaths = [];
	if (isset($_FILES["inv_image"])) {
		$newUpload = array_udiff(array_filter($_FILES["inv_image"]["name"]), 
			array_filter($oriImgs), "strcasecmp");
		foreach($_FILES["inv_image"]["tmp_name"] as $key => $tmpName) {
			$fileName = $_FILES["inv_image"]["name"][$key];
			if(in_array($_FILES["inv_image"]["name"][$key], $newUpload)){
				// Only add time()_ for new uploaded image file
				$fileName = time() . "_" . $_FILES["inv_image"]["name"][$key];
				$dir_File = "../upload/" . $fileName;
				move_uploaded_file($tmpName, $dir_File);  // Upload images into server
			}
			$imgPaths[] = $fileName;
		}
	}
	$invAmt = (isset($_POST["inv_amt"])) ? trim($_POST["inv_amt"]) : "";
	$invUnit = (isset($_POST["inv_unit"])) ? trim($_POST["inv_unit"]) : "";
	$expDate = (isset($_POST["exp_date"])) ? trim($_POST["exp_date"]) : "";
	$invBalc = 0;
	
	// Modify Stock Record
	if ($_SERVER["REQUEST_METHOD"] === "POST") {
		$con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
		if (!$con) { die("Database connection error: " . mysqli_connect_error()); }
		$sql = "UPDATE Inventory SET inv_name=?, inv_image1=?, inv_image2=?, inv_image3=?, 
			inv_balance=?, inv_total=?, inv_unit=?, create_date=NOW(), expiry_date=? WHERE inv_id=?";
		$stmt = $con->prepare($sql);
		$stmt->bind_param("ssssiisss", $invName, $imgPaths[0], $imgPaths[1], $imgPaths[2], 
		$invBalc, $invAmt, $invUnit, $expDate, $invID);
		if (empty($error)) {
			$stmt->execute();
			if($stmt->affected_rows > 0){  //Successfully Updated
				// Remove unwanted images in "../upload/" folder
				$delImgs = array_udiff(array_filter($oriImgs), array_filter($imgPaths), "strcasecmp");
				foreach ($delImgs as $delImg) {
					$fullPath = "../upload/" . $delImg;
					if (!empty($fullPath) && file_exists($fullPath)) {
						unlink($fullPath);  // Delete image (not updated to database)
					}
				}
				echo json_encode(["status" => "success"]);
			}else{  // Unable to Edit
				echo json_encode(["status" => "failed"]);
			}
		} else {
			echo json_encode(["status" => "error"]);
		}
		exit;
	}
?>