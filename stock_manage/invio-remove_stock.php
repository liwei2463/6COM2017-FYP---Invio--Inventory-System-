<?php
    require_once "../db_config/config.php";
    header('Content-Type: application/json; charset=utf-8');
    ini_set('html_errors', 0);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Remove Stock Record
    global $delIDs;
	$delIDs = (isset($_POST["deleteInv"])) ? array_filter($_POST["deleteInv"]) : "";

    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if(!$con){ die("Database connection error: " . mysqli_connect_error()); }
    $delImgs = [];
    foreach ($delIDs as $delID) {
        $escDelIDs[] = $con->real_escape_string($delID);
        // Get images to be delete in "upload" folder ↓
        $sql = "SELECT inv_image1, inv_image2, inv_image3 FROM Inventory WHERE inv_id LIKE ?";
        $stmt = $con->prepare($sql);
        $like = "%$delID%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($record = $result->fetch_object()) {
                $delImgs[] = $record->inv_image1;
                $delImgs[] = $record->inv_image2;
                $delImgs[] = $record->inv_image3;
            }
        }
    }
    $sql = "DELETE FROM Inventory WHERE inv_id IN ('" . implode("', '", $escDelIDs) . "')";
    $stmt = $con->prepare($sql);
    // $stmt->bind_param("s", $delID);
    $stmt->execute();
    if($stmt->affected_rows > 0){  // Deleted
        foreach($delImgs as $imgPath){
            $imgPath = ($imgPath != null) ? "../upload/" . $imgPath : null;
            if(!empty($imgPath) && file_exists($imgPath)){
                unlink($imgPath);  // Delete the image files
            }
        }
        echo json_encode(["status" => "success"]);
    }else{  // Unable to Delete
        echo json_encode(["status" => "failed"]);
    }
    $con->close();
    $stmt->close();
?>