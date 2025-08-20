<?php
    session_start();
    include("database.php");
    
    $user_id = $_SESSION["user_id"] ?? '';
    if (empty($user_id)) 
    {
        header("Location: login.php");
        exit();
    }

    $data = [];

    $sql_check_get_history = "SELECT stock_symbol,number_of_shares,price_at_transaction,method,timestamp FROM history WHERE user_id = ?";
        
    try {
        $stmt_check = mysqli_prepare($conn, $sql_check_get_history);
        
        if ($stmt_check === false) {
            error_log("error occured while getting history from history table" . mysqli_error($conn));
            $_SESSION["error"] = "error occured while getting history from history table";
            header("Location: apology.php");
            exit();
        }

        mysqli_stmt_bind_param($stmt_check, "i", $user_id); // 'i' for int
        mysqli_stmt_execute($stmt_check);
        $result = mysqli_stmt_get_result($stmt_check); // Store result for num_rows

        if (mysqli_num_rows($result) == 0) 
        {
            mysqli_stmt_close($stmt_check);
            $_SESSION["error"] = "user does not buy or sell any stock yet.";
            header("Location: apology.php");
            exit();
        }
        else
        {
            while ($row = mysqli_fetch_assoc($result))
            {
                $data[] = [
                "symbol" => $row["stock_symbol"],
                "number_of_share" => $row["number_of_shares"],
                "price_at_transaction" => "$".number_format($row["price_at_transaction"],2),
                "method" => $row["method"],
                "time" => $row["timestamp"]
                ];
            }
        }
    } catch (mysqli_sql_exception $e) {
        error_log("MySQLi exception (" . $e->getMessage());
        $_SESSION["error"] = "A database error occurred while fetching history data from history table";
        header("Location: apology.php");
        exit();
    }
    $_SESSION["history"] = $data;


?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <?php
            include("head.html");
        ?>
        <title>C$50 Finance: History</title>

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
          <th scope="col"> Share </th>
          <th scope="col"> Purchase/Sale Price </th>
          <th scope="col"> Method </th>
          <th scope="col"> Transaction Time (UTC) </th>
        </tr>
      </thead>
      <tbody>
        <?php
            $datas = $_SESSION["history"];
            foreach($datas as $data)
            {
                echo "<tr>
                        <th scope='row'>  {$data['symbol']}  </th>
                        <td>  {$data['number_of_share']}  </td>
                        <td>  {$data['price_at_transaction']}  </td>
                        <td>  {$data['method']}  </td>
                        <td>  {$data['time']}  </td>
                    </tr>";
            }
        ?>

      </body>
    </table>
        </main>

         <?php 
            if (isset($_SESSION["error"]))
                {
                    echo $_SESSION["error"];
                }
        ?>

        <?php
            include("footer.html");
        ?>

    </body>

</html>