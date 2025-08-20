<?php
    session_start();
    include("own_share.php"); 
    include("database.php");
    include("lookup.php");
    
    $user_id = $_SESSION["user_id"] ?? '';
    if (empty($user_id)) 
    {
        header("Location: login.php");
        exit();
    }
    $page = "quote.php";
    $owns = own_share($user_id,$conn,$page);
    $data = [];

    $total_balance = 0;
    $total_value = 0;
    $cash = 0;
    foreach($owns as $share) 
    {
        foreach($share as $symbol => $number_of_share)
        {
            $result = lookup($symbol);
            $result = json_decode($result, true);
            error_log("{$symbol} => {$number_of_share}");
            // error_log($result);
            $total_value = ((float)$result["price"]) * ((float)$number_of_share);
            $total_balance += $total_value;
            $data[] = [
                "symbol" => $result["symbol"],
                "company_name" => $result["name"],
                "number_of_share" => $number_of_share,
                "current_price" => "$".number_format($result["price"], 2),
                "total_value" =>  "$".number_format($total_value, 2)
            ];
        }
    }
    // foreach($owns as $share) 
    // {
    //     foreach($share as $symbol => $number_of_shares) 
    //     {
    //            error_log("{$symbol} = {$number_of_shares}");
    //     }
    // }
    $_SESSION["datas"] = $data;

    $sql_check_get_cash = "SELECT cash FROM users WHERE id = ?";
        
        try {
            $stmt_check = mysqli_prepare($conn, $sql_check_get_cash);
            
            if ($stmt_check === false) {
                error_log("error occured while getting cash from user table" . mysqli_error($conn));
                $_SESSION["error"] = "error occured while getting cash from user table";
                header("Location: apology.php");
                exit();
            }

            mysqli_stmt_bind_param($stmt_check, "i", $user_id); // 's' for string
            mysqli_stmt_execute($stmt_check);
            $result = mysqli_stmt_get_result($stmt_check); // Store result for num_rows

            if (mysqli_num_rows($result) == 1) {
                $cash = mysqli_fetch_assoc($result)["cash"];
                mysqli_stmt_close($stmt_check);
            }
            else
            {
                mysqli_stmt_close($stmt_check);
                $_SESSION["error"] = "result returns 0 row or more than 1 row index page";
                header("Location: apology.php");
                exit();
            }
        } catch (mysqli_sql_exception $e) {
            error_log("MySQLi exception (" . $e->getMessage());
            $_SESSION["error"] = "A database error occurred while fetching cash for user";
            header("Location: apology.php");
            exit();
        }

    $_SESSION["total_balance"] = "$".number_format($total_balance+$cash, 2);
    $_SESSION["cash"] = "$".number_format($cash, 2);

?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <?php
            include("head.html");
        ?>
        <title>C$50 Finance: apology</title>

    </head>

    <body>

        <?php
            include('nav.php');
        ?>

        <!-- // do all things inside main class: -->

        <main class="container-fluid py-5 text-center">
            <table style='margin-top: 30px' class="table table-striped table-dark">
            <thead>
                <tr>
                <th scope="col"> Symbol </th>
                <th scope="col"> Company Name </th>
                <th scope="col"> Shares </th>
                <th scope="col"> Current Price (USD) </th>
                <th scope="col"> Total Value (USD) </th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $datas = $_SESSION["datas"];
                    foreach($datas as $data)
                    {
                        echo "<tr>
                                <th scope='row'>  {$data['symbol']}  </th>
                                <td>  {$data['company_name']}  </td>
                                <td>  {$data['number_of_share']}  </td>
                                <td>  {$data['current_price']}  </td>
                                <td>  {$data['total_value']}  </td>
                            </tr>";
                    }
                ?>

                <?php

                    echo "<tr><td></td><td></td><td><th> Remaining Cash </th></td><td> {$_SESSION['cash']} </td></tr>
                    <tr><td></td><td></td><td><th> TOTAL BALANCE </th></td><td> {$_SESSION['total_balance']} </td></tr>";
                ?>

            </tbody>
            </table>
        </main>

        <?php
            include("footer.html");
        ?>

    </body>

</html>

