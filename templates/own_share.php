<?php
// include("database.php");
function own_share($user_id, $conn,$page)
{
    $sql_check_share = "SELECT stock_symbol,number_of_shares FROM portfolio WHERE user_id = ?";
    $own_shares = [];
    try 
    {
        $stmt_check = mysqli_prepare($conn, $sql_check_share);
        
        if ($stmt_check === false) {
            error_log("Prepare statement failed (check share): " . mysqli_error($conn));
            $_SESSION["error"] = "fail to fecth stock";
            header("Location: {$page}");
        }

        mysqli_stmt_bind_param($stmt_check, "i", $user_id); // 'i' for integer
        mysqli_stmt_execute($stmt_check);
        $result = mysqli_stmt_get_result($stmt_check); // get result and store it in $result variable

        if (mysqli_num_rows($result) == 0) {
            mysqli_stmt_close($stmt_check);
            error_log("user has no stock in porfolio");
            $_SESSION["error"] = "yo yo ";
            return [];
        }
        else 
        {
            while ($row = mysqli_fetch_assoc($result))
            {
                $own_shares[] = [
                $row["stock_symbol"] => $row["number_of_shares"],
                ];
            }
        }
        mysqli_stmt_close($stmt_check); // Close the statement after use
    } catch (mysqli_sql_exception $e) {
        error_log("MySQLi exception :" . $e->getMessage());
        $_SESSION["error"] = "A database error occurred during fetching stock from porfolio table";
        header("Location: {$page}");
    }
    return $own_shares;
    }


    // $result = own_share(1,$conn,"quoted.php");
    // foreach($result as $share) 
    // {
    //     foreach($share as $symbol => $number_of_shares) 
    //     {
    //             echo "{$symbol} = {$number_of_shares}";
    //     }
    // }

?>