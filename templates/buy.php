<?php
session_start(); // Always start the session first

include("database.php");
include("lookup.php"); 

// Check if the user is NOT logged in
$user_id = $_SESSION["user_id"] ?? null;
if (empty($user_id)) {
    header("Location: login.php"); // Redirect to login page
    exit();
}

// Ensure database connection is established
if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    // Direct error handling as requested
    $_SESSION["error_message"] = "Database connection error.";
    header("Location: index.php");
    exit();
}

// Handle POST request for buying stock
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $symbol_input = $_POST["symbol"] ?? ''; // User's raw symbol input (e.g., AAPL)
    $shares_to_buy = $_POST["shares"] ?? '';

    // --- 1. Input Validation ---
    if (empty($symbol_input)) {
        $_SESSION["error_message"] = "Please provide a stock symbol.";
        header("Location: buy.php");
        exit();
    }
    // Validate shares_to_buy: must be a positive whole number
    if (empty($shares_to_buy) || !is_numeric($shares_to_buy) || $shares_to_buy <= 0 || floor($shares_to_buy) != $shares_to_buy) {
        $_SESSION["error_message"] = "Please provide a positive whole number of shares.";
        header("Location: buy.php");
        exit();
    }
    $shares_to_buy = (int)$shares_to_buy; // Ensure it's an integer

    // --- 2. Look up stock price from external API ---
    // The PHP lookup() function (from helpers.php/lookup.php) should return an array or null.
    $stock_info_from_api = lookup($symbol_input); // This function should already do json_decode internally.
    $stock_info_from_api =  json_decode($stock_info_from_api,true); 

    if ($stock_info_from_api === "NONE") {
        error_log("API lookup failed for symbol '{$symbol_input}'.");
        $_SESSION["error_message"] = "Could not find stock for '{$symbol_input}'. Please provide an exact ticker symbol.";
        header("Location: buy.php");
        exit();
    }

    $current_price_per_share = $stock_info_from_api["price"]; // This is now guaranteed to be numeric
    $stock_name = $stock_info_from_api["name"];
    $stock_symbol_api = $stock_info_from_api["symbol"]; // Use the normalized symbol from API

    $cost_of_transaction = $shares_to_buy * $current_price_per_share;

    // --- 3. Get user's current cash balance ---
    $current_cash = 0;
    $sql_get_cash = "SELECT cash FROM users WHERE id = ?";
    
    try {
        $stmt_get_cash = mysqli_prepare($conn, $sql_get_cash);
        if ($stmt_get_cash === false) {
            error_log("Prepare statement failed (get cash): " . mysqli_error($conn));
            $_SESSION["error_message"] = "Database error fetching cash.";
            header("Location: index.php");
            exit();
        }
        mysqli_stmt_bind_param($stmt_get_cash, "i", $user_id); // 'i' for integer
        mysqli_stmt_execute($stmt_get_cash);
        $result_cash = mysqli_stmt_get_result($stmt_get_cash);

        if (mysqli_num_rows($result_cash) == 1) {
            $cash_row = mysqli_fetch_assoc($result_cash);
            $current_cash = $cash_row["cash"];
        } else {
            error_log("User ID {$user_id} cash query returned " . mysqli_num_rows($result_cash) . " rows, expected 1.");
            $_SESSION["error_message"] = "User cash data inconsistency.";
            header("Location: index.php");
            exit();
        }
        mysqli_free_result($result_cash);
        mysqli_stmt_close($stmt_get_cash);
    } catch (Exception $e) {
        error_log("Error fetching user cash: " . $e->getMessage());
        $_SESSION["error_message"] = "A database error occurred while fetching your cash balance.";
        header("Location: index.php");
        exit();
    }

    // --- 4. Check if user has enough cash ---
    if ($current_cash < $cost_of_transaction) {
        $_SESSION["error_message"] = "Insufficient cash. You need $" . number_format($cost_of_transaction, 2) . " but have $" . number_format($current_cash, 2) . ".";
        header("Location: buy.php");
        exit();
    }

    // --- 5. Begin Transaction (for atomicity) ---
    mysqli_begin_transaction($conn);

    try {
        // --- 6. Check if user already owns THIS SPECIFIC stock in portfolio ---
        $sql_check_portfolio = "SELECT number_of_shares FROM portfolio WHERE user_id = ? AND stock_symbol = ?";
        $stmt_check_portfolio = mysqli_prepare($conn, $sql_check_portfolio);
        if ($stmt_check_portfolio === false) {
            throw new mysqli_sql_exception("Prepare statement failed (check portfolio): " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt_check_portfolio, "is", $user_id, $stock_symbol_api);
        mysqli_stmt_execute($stmt_check_portfolio);
        $result_portfolio = mysqli_stmt_get_result($stmt_check_portfolio);

        if (mysqli_num_rows($result_portfolio) == 0) {
            // User does NOT own this stock yet - INSERT new record into portfolio
            $sql_insert_portfolio = "INSERT INTO portfolio (user_id, stock_symbol, number_of_shares) VALUES (?, ?, ?)";
            $stmt_insert_portfolio = mysqli_prepare($conn, $sql_insert_portfolio);
            if ($stmt_insert_portfolio === false) {
                throw new mysqli_sql_exception("Prepare statement failed (insert portfolio): " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt_insert_portfolio, "isi", $user_id, $stock_symbol_api, $shares_to_buy);
            mysqli_stmt_execute($stmt_insert_portfolio);
            mysqli_stmt_close($stmt_insert_portfolio);
        } else {
            // User already owns this stock - UPDATE existing record in portfolio
            $row_portfolio = mysqli_fetch_assoc($result_portfolio);
            $existing_shares = $row_portfolio["number_of_shares"];
            $new_total_shares = $existing_shares + $shares_to_buy;

            $sql_update_portfolio = "UPDATE portfolio SET number_of_shares = ? WHERE user_id = ? AND stock_symbol = ?";
            $stmt_update_portfolio = mysqli_prepare($conn, $sql_update_portfolio);
            if ($stmt_update_portfolio === false) {
                throw new mysqli_sql_exception("Prepare statement failed (update portfolio): " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt_update_portfolio, "iis", $new_total_shares, $user_id, $stock_symbol_api);
            mysqli_stmt_execute($stmt_update_portfolio);
            mysqli_stmt_close($stmt_update_portfolio);
        }
        mysqli_free_result($result_portfolio);
        mysqli_stmt_close($stmt_check_portfolio);

        // --- 7. Update user's cash balance ---
        $new_cash_balance = $current_cash - $cost_of_transaction;
        $sql_update_cash = "UPDATE users SET cash = ? WHERE id = ?";
        $stmt_update_cash = mysqli_prepare($conn, $sql_update_cash);
        if ($stmt_update_cash === false) {
            throw new mysqli_sql_exception("Prepare statement failed (update cash): " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt_update_cash, "di", $new_cash_balance, $user_id);
        mysqli_stmt_execute($stmt_update_cash);
        mysqli_stmt_close($stmt_update_cash);

        // --- 8. Log transaction in history table ---
        $method = "BUY";
        $sql_insert_history = "INSERT INTO history (user_id, stock_symbol, number_of_shares, price_at_transaction, method) VALUES (?, ?, ?, ?, ?)";
        $stmt_insert_history = mysqli_prepare($conn, $sql_insert_history);
        if ($stmt_insert_history === false) {
            throw new mysqli_sql_exception("Prepare statement failed (insert history): " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt_insert_history, "isids", $user_id, $stock_symbol_api, $shares_to_buy, $current_price_per_share, $method);
        mysqli_stmt_execute($stmt_insert_history);
        mysqli_stmt_close($stmt_insert_history);

        // --- All database operations successful - Commit the transaction ---
        mysqli_commit($conn);
        $_SESSION["flash_message"] = "Successfully bought {$shares_to_buy} shares of {$stock_name} at $" . number_format($current_price_per_share, 2) . " each!";
        header("Location: index.php"); // Redirect to portfolio overview
        exit();

    } catch (mysqli_sql_exception $e) {
        // --- An SQL error occurred within the transaction - Rollback ---
        mysqli_rollback($conn); // Rollback regardless of mysqli_in_transaction()
        error_log("MySQLi transaction failed and rolled back: " . $e->getMessage());
        $_SESSION["error_message"] = "A database error occurred during your transaction. Please try again.";
        header("Location: index.php");
        exit();
    } catch (Exception $e) {
        // --- Catch any other general exceptions ---
        mysqli_rollback($conn); // Rollback regardless of mysqli_in_transaction()
        error_log("General error during buy transaction: " . $e->getMessage());
        $_SESSION["error_message"] = "An unexpected error occurred during your purchase. Please try again.";
        header("Location: index.php");
        exit();
    } finally {
        // Ensure connection is closed after all operations, even on error
        if ($conn) {
            mysqli_close($conn);
        }
    }
}
?>

<!DOCTYPE html>

<html lang="en">

    <head>
        <?php
            include("head.html");
        ?>
        <title>C$50 Finance: Buy Stock</title>

    </head>

    <body>

        <?php
            include('nav.php');
        ?>

        <!-- // do all things inside main class: -->

        <main class="container-fluid py-5 text-center">
            <form action="/php_finance/templates/buy.php" method="post">
        <div class="form-group">
            <input autofocus required class="form-control" name="symbol" placeholder="Stock symbol" type="text">
            <input required class="form-control" style='width: 120px' name="shares" placeholder="# shares" type="number" min="1">
        </div>
        <button style='width: 200px' class="form-group btn btn-success" type="submit">Buy</button>
        </form>
        <p style="font-size: 1rem; color: #6b7078; font-weight: 500; margin-bottom: 25px;">
            for better result Try adding an exchange suffix, e.g., 'TATAMOTORS.NS' for Indian stocks, 'D05.SI' for Singapore stocks.
        </p>
        </main>
        <?php
            if (isset($_SESSION["error_message"])) {
                echo '<div class="message-box">' . htmlspecialchars($_SESSION["error_message"]) . '</div>';
                unset($_SESSION["error_message"]);
            }
            if (isset($_SESSION["error"])) {
                echo '<div class="message-box">' . htmlspecialchars($_SESSION["error"]) . '</div>';
                unset($_SESSION["error"]);
            }
            ?>
        <?php
            include("footer.html");
        ?>

    </body>

</html>

