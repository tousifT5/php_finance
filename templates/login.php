<?php 
    include("database.php");

    if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $username = $_POST["username"];
        $password = $_POST["password"];

        // Check if username and password are provided
        if (empty($username) || empty($password)) {
            echo "Username and password cannot be empty.";
            exit();
        }
        session_start();      // 1. Always start the session first
        session_unset();      // 2. Unset all session variables (removes data from $_SESSION array)
        session_destroy(); 
        session_start();
        if (!$conn_flag)
        {
            $_SESSION["error"] = "connection fail with database";
            header("Location: login.php");
            exit();
        }

        $sql_check_username = 'SELECT id,username,hash FROM users WHERE username = ?';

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
            $result = mysqli_stmt_get_result($stmt_check);

    } catch (mysqli_sql_exception $e) {
        error_log("MySQLi exception (check username): " . $e->getMessage());
        $_SESSION["error"] = "A database error occurred during username check.";
        header("Location: login.php");
        exit();
    }

    if (mysqli_num_rows($result) == 0) 
    {
        echo "Username does not exists.";
        exit();
    }
    elseif (mysqli_num_rows($result) == 1)
    {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['hash'])) 
        {
            $_SESSION["user_id"] = $row["id"];
            // Redirect to dashboard or another page
            echo "you are now loged in ";
            header("Location: index.php");
            mysqli_stmt_close($stmt_check);
            exit();
        } 
        else 
        {
            echo "Incorrect password.";
            exit();
        }
    }
    else 
    {
        echo "Multiple users found with the same username.";
        exit();
    }
    mysqli_close($conn);

        
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <?php
            include('head.html'); 
        ?>
        <title>C$50 Finance: Log In</title>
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
            <form action="/php_finance/templates/login.php" method="post">
            <div class="form-group">
                <input autocomplete="off" autofocus class="form-control" name="username" placeholder="Username" type="text">
            </div>
            <div class="form-group">
                <input class="form-control" name="password" placeholder="Password" type="password">
            </div>
            <button class="btn btn-primary" type="submit">Log In</button>
            </form>
        </main>
        <?php
            if (isset($_SESSION["error"])) {
                echo '<div class="message-box">' . htmlspecialchars($_SESSION["error"]) . '</div>';
                unset($_SESSION["error"]);
            }
            ?>

        <?php
            include('footer.html');
        ?>
    </body>
</html>

