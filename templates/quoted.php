<?php 
session_start();
if (!isset($_SESSION["user_id"]) || empty($_SESSION["user_id"]))
{
    // Redirect to the login page
    // Assuming login.php is in the same directory as quote.php, or adjust path if different
    header("Location: login.php");
    exit(); // Important: always exit after a header redirect
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <?php
            include('head.html'); 
        ?>
        <title>C$50 Finance: quoted</title>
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
        <button style='width: 200px' class="btn btn-primary" type="submit">Look Up</button>
    </form>

    <table style='margin-top: 30px' class="table table-striped table-dark">
      <thead>
        <tr>
          <th scope="col"> Symbol </th>
          <th scope="col"> Company Name </th>
          <th scope="col"> Price (USD) </th>
        </tr>
      </thead>
      <tbody>
        <tr>
           <th scope="row"><?php echo htmlspecialchars($_SESSION["symbol"] ?? 'N/A'); ?></th>
            <td><?php echo htmlspecialchars($_SESSION["name"] ?? 'N/A'); ?></td>
            <td><?php echo htmlspecialchars($_SESSION["price"] ?? 'N/A'); ?></td>
        </tr>
        <p style="font-size: 1rem; color: #6b7078; font-weight: 500; margin-bottom: 25px;">
            <?php echo htmlspecialchars($_SESSION["suggestion_message"] ?? 'N/A'); ?>
        </p>
      </tbody>
    </table>
        </main>

        <?php
            include('footer.html');
        ?>
    </body>
</html>

