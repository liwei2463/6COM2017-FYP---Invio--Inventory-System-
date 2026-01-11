<?php
    require_once "../config.php";
    // Remove Stock Record
    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if(!$con){ die("Database connection error: " . mysqli_connect_error()); }
    $sql = "DELETE FROM student WHERE StudentID = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $id);
    $stmt->execute();
    if($stmt->affected_rows > 0){
        //deleted
    }else{
        //unable to delete
    }
    $con->close();
    $stmt->close();
?>