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
            <img alt="{{ top }}" class="border img-fluid" 
            src="http://memegen.link/custom/{{ top | urlencode }}/{{ bottom | urlencode }}.jpg?alt=https://i.imgur.com/CsCgN7Ll.png&width=400" title="{{ top }}">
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
