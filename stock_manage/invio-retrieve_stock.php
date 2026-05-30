<?php
    require_once "../db_config/config.php";
    header('Content-Type: application/json; charset=utf-8');
    ini_set('html_errors', 0);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Retrieve Stock Record
    global $searchInv, $sort, $order;
    $searchInv = (isset($_GET["searchInv"]))? trim($_GET["searchInv"]) : "";
    $sort = (isset($_GET["sort"]) && $_GET["sort"] != "")? trim($_GET["sort"]) : "create_date";
    $order = (isset($_GET["order"]) && $_GET["order"] != "")? strtoupper(trim($_GET["order"])) : "DESC";

    $data = array();
    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if(!$con){ die("Database connection error: " . mysqli_connect_error()); }
    $sql = "SELECT * FROM Inventory WHERE inv_id LIKE ? OR inv_name LIKE ? ORDER BY $sort $order";
    $stmt = $con->prepare($sql);
    $like = "%$searchInv%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        while($record = $result->fetch_object()){
            $data[] = ["inv_id" => $record->inv_id, "inv_name" => $record->inv_name, 
                    "inv_img1" => $record->inv_image1, "inv_img2" => $record->inv_image2, 
                    "inv_img3" => $record->inv_image3, "inv_unit" => $record->inv_unit,
                    "inv_balance" => $record->inv_balance, "inv_total" => $record->inv_total, 
                    "create_date" => date("d M Y, H:i", strtotime($record->create_date)),
                    "expiry_date" => $record->expiry_date,
                    "expiry_date_format" => date("d M Y", strtotime($record->expiry_date))];
            /*$html .= "<tr class='stock-row'>
                        <td><input type='checkbox' class='select-box' name='checked[]' value='$record->inv_id' disabled/></td>
                        <td>$record->inv_id</td>
                        <td>$record->inv_name</td>
                        <td>$record->inv_balance / $record->inv_total</td>
                        <td>Warning</td>
                        <td>Delete</td>
                    </tr>";*/
        }
    }else{
        $data = ["no_found" => ($searchInv == "")? "No records found!!":"No results found for <b>\"$searchInv\"</b>"];
        /*$html .= "<tr><td colspan='6' style='text-align: left;'>" . 
                    (($searchInv == "")? "No records found!!":"No results found for <b>\"$searchInv\"</b>") .
                "</td></tr>";*/
    }
    echo json_encode(["record" => $data, "summary" => "<p>{$result->num_rows} record(s) returned.</p>"]);
    $result->free();
    $con->close();
?>