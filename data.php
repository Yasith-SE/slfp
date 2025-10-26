<?php

session_start();
include 'db_config.php';
extract($_POST);
// Send email
if (!empty($_POST)) {
    

    // Store contactor data in database
    $q = "INSERT INTO contacts_list(name, email, message, sent_date)
            VALUES ('{$name}', '{$email}', '{$message}', now())";

    $sql = mysqli_query($con, $q);

    if (!$sql) {
        die("MySQL query failed.");
    } else {
        $_SESSION['message'] = "Message Sent Successfully";
    }
} else {
    $_SESSION['message'] = "Message coudn't be sent, try again";
}

header("Location:contactindex.php");