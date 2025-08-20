<?php 
    include("database.php");
    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // IMPORTANT: Remove session clearing here. This code is for registration, not logout.
        // $_SESSION = array();
        // session_destroy();

        $username = $_POST["username"] ?? '';
        $password = $_POST["password"] ?? '';
        $confirmation = $_POST["confirmation"] ?? '';

        // 1. Validate input
        if (empty($username)) {
            $_SESSION["error"] = "Please provide a username.";
            header("Location: register.php");
            exit();
        }
        if (empty($password)) {
            $_SESSION["error"] = "Please provide a password.";
            header("Location: register.php");
            exit();
        }
        if ($password !== $confirmation) {
            $_SESSION["error"] = "Passwords do not match.";
            header("Location: register.php");
            exit();
        }

        // Check if database connection is established
        if (!$conn) { // Assuming $conn is set to false or null on connection failure in database.php
            error_log("Database connection failed: " . mysqli_connect_error());
            $_SESSION["error"] = "Database error. Please try again later.";
            header("Location: register.php");
            exit();
        }

        // 2. Check if username already exists using a Prepared Statement (SECURE)
        $sql_check_username = "SELECT id FROM users WHERE username = ?";
        
        try {
            $stmt_check = mysqli_prepare($conn, $sql_check_username);
            
            if ($stmt_check === false) {
                error_log("Prepare statement failed (check username): " . mysqli_error($conn));
                $_SESSION["error"] = "An internal error occurred. Please try again.";
                header("Location: register.php");
                exit();
            }

            mysqli_stmt_bind_param($stmt_check, "s", $username); // 's' for string
            mysqli_stmt_execute($stmt_check);
            $result = mysqli_stmt_get_result($stmt_check); // Store result for num_rows

            if (mysqli_num_rows($result) > 0) {
                mysqli_stmt_close($stmt_check);
                $_SESSION["error"] = "Username already exists. Please choose another.";
                header("Location: register.php");
                exit();
            }
            mysqli_stmt_close($stmt_check); // Close the statement after use
        } catch (mysqli_sql_exception $e) {
            error_log("MySQLi exception (check username): " . $e->getMessage());
            $_SESSION["error"] = "A database error occurred during username check.";
            header("Location: register.php");
            exit();
        }

        // 3. Hash password and insert new user (SECURE)
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Initial cash default is handled by SQL schema, no need to insert
        $sql_insert_user = "INSERT INTO users (username, hash) VALUES (?, ?)";

        try {
            $stmt_insert = mysqli_prepare($conn, $sql_insert_user);

            if ($stmt_insert === false) {
                error_log("Prepare statement failed (insert user): " . mysqli_error($conn));
                $_SESSION["error"] = "An internal error occurred. Could not register.";
                header("Location: register.php");
                exit();
            }

            mysqli_stmt_bind_param($stmt_insert, "ss", $username, $hashed_password); // 'ss' for two strings
            
            if (mysqli_stmt_execute($stmt_insert)) {
                // Get the ID of the newly inserted user
                $_SESSION["user_id"] = mysqli_insert_id($conn);
                
                $_SESSION["flash_message"] = "Registration successful! You are now logged in."; // A success message
                header("Location: index.php"); // Redirect to the quote page after successful registration
                exit();
            } else {
                error_log("Error executing insert statement: " . mysqli_stmt_error($stmt_insert));
                apology("Failed to register user. Please try again.", "register.php");
            }
            mysqli_stmt_close($stmt_insert); // Close the statement
        } catch (mysqli_sql_exception $e) {
            error_log("MySQLi exception (insert user): " . $e->getMessage());
            apology("A database error occurred during registration.", "register.php");
        }

        // Close database connection if it was opened
        mysqli_close($conn);
} else {
    // If accessed via GET, typically display the registration form
    // Your HTML form for registration would go here or be rendered by a template
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php
            include('head.html'); 
        ?>
        <title>C$50 Finance: Register</title>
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
            <form action="/php_finance/templates/register.php" method="post"> 
                <div class="form-group">
                    <input autocomplete="off" autofocus class="form-control" name="username" placeholder="Username" type="text">
                </div>
                <div class="form-group">
                    <input class="form-control" name="password" placeholder="Password" type="password">
                </div>
                <div class="form-group">
                    <input class="form-control" name="confirmation" placeholder="Confirm password" type="password">
                </div>
                <button class="btn btn-primary" type="submit">Register</button>
            </form>
        </main>
        <?php 
            if (isset($_SESSION["error"]))
                {
                    echo $_SESSION["error"];
                }
        ?>

        <?php
            include('footer.html');
        ?>
    </body>
</html>


