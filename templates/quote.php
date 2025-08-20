<?php
session_start();
include("lookup.php");

// Check if the user is NOT logged in (i.e., 'user_id' is not set in the session)
if (!isset($_SESSION["user_id"]) || empty($_SESSION["user_id"]))
{
    // Redirect to the login page
    // Assuming login.php is in the same directory as quote.php, or adjust path if different
    header("Location: login.php");
    exit(); // Important: always exit after a header redirect
}


if ($_SERVER["REQUEST_METHOD"] == "POST")
{

    $symbol = $_POST["symbol"] ?? ''; // Get symbol, default to empty string if not set

    if (empty($symbol)) {
        $_SESSION["error_message"] = "Must provide stock symbol.";
        header("Location: quote.php"); // Redirect back to quote.php with error
        exit();
    }

    // --- Call Your Deployed Flask API ---
    $data = lookup($symbol);
    if ($data === "None")
    {
        // API call returned an error (e.g., 400, 404, 500)
        // Use the error message from the API, or a default one
        $errorMessage = isset($data['error']) ? $data['error'] : "An unexpected API error occurred.";
        $_SESSION["error_message"] = $errorMessage;
        header("Location: quote.php"); // Redirect back to quote.php to display the error
        exit();
    }
    else
    {
        $_SESSION["name"] = $data["name"];
        $_SESSION["price"] = "$".number_format($data["price"], 2); // Format price for display
        $_SESSION["symbol"] = $data["symbol"]; // Store the symbol that was successfully found
        $_SESSION["result_found"] = "true"; // Flag that a result was found
        // Optional suggestion message for future searches, not directly part of an error.
        // You might display this on quoted.php or the original quote.php.
        $_SESSION["suggestion_message"] = "For better results, try adding an exchange suffix, e.g., 'TATAMOTORS.NS' for Indian stocks, 'D05.SI' for Singapore stocks.";
        header("Location: quoted.php"); // Redirect to quoted.php to display results
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <?php
            include('head.html'); 
        ?>
        <title>C$50 Finance: quote</title>
    </head>
    <body>
        <?php
            include('nav.php');
        ?>

        <!-- // do all things inside main class: -->
        <main class="container-fluid py-5 text-center">
            <!-- 
                Action attribute now points to 'register.php'.
                You would need a 'register.php' file in the same directory
                (or a path relative to this file) to process the form submission.
            -->
            <form action="/php_finance/templates/quote.php" method="post">
                <div class="form-group">
                    <input autofocus class="form-control" name="symbol" placeholder="Stock symbol" type="text">
                </div>
                <button style='width: 200px' class=" form-group btn btn-primary" type="submit">Look Up</button>

            </form>
            <?php
            if (isset($_SESSION["error_message"])) {
                echo '<div class="message-box">' . htmlspecialchars($_SESSION["error_message"]) . '</div>';
                unset($_SESSION["error_message"]);
            }
            ?>
            <p style="font-size: 1rem; color: #6b7078; font-weight: 500; margin-bottom: 25px;">
            for better result Try adding an exchange suffix, e.g., 'TATAMOTORS.NS' for Indian stocks, 'D05.SI' for Singapore stocks.
            </p>
        </main>

    </body>
</html>




