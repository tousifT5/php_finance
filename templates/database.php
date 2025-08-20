<?php
    session_start();
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "stock_database";
    $conn = "";
    $conn_flag = false;
    try
    {
        $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
        $conn_flag = true;
    }
    catch (mysqli_sql_exception $e)
    {
        error_log($e);
        $_SESSION["error"] = "failed to connect with database"; 
    }
?>