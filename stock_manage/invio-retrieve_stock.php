<?php
    header('Content-Type: application/json; charset=utf-8');
    require_once "../config.php";
    
    // Retrieve Stock Record
    global $searchInv;
    (isset($_GET["searchInv"]))? $searchInv = trim($_GET["searchInv"]):$searchInv = "";
    
    $data = []; $html = "";
    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if(!$con){ die("Database connection error: " . mysqli_connect_error()); }
    if($searchInv != ""){ 
        $sql = "SELECT * FROM Inventory WHERE inv_id LIKE ? OR inv_name LIKE ?";
        $stmt = $con->prepare($sql);
        $like = "%$searchInv%";
        $stmt->bind_param("ss", $like, $like);
    }else{ // If NO searching, display stock record
        $sql = "SELECT * FROM Inventory ORDER BY create_date ASC";
        $stmt = $con->prepare($sql);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        while($record = $result->fetch_object()){
            $html .= "<tr class='stock-row'>
                        <td><input type='checkbox' class='select-box' name='checked[]' value='$record->inv_id' disabled/></td>
                        <td>$record->inv_id</td>
                        <td>$record->inv_name</td>
                        <td>$record->inv_balance / $record->inv_total</td>
                        <td>Warning</td>
                        <td>Delete</td>
                    </tr>";
        }
    }else{
        $html .= "<tr><td colspan='6' style='text-align: left;'>" . 
                    (($searchInv == "")? "No records found!!":"No results found for <b>\"$searchInv\"</b>") . 
                "</td></tr>";
    }
    echo json_encode([ "rows" => $html, "summary" => "<p>{$result->num_rows} record(s) returned.</p>"]);
    $result->free();
    $con->close();
?>