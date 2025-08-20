<!DOCTYPE html>

<html lang="en">

    <head>

        include(head.html)

        <title>C$50 Finance:</title>

    </head>

    <body>

        include(nav.html)

        <!-- // do all things inside main class:

        <main class="container-fluid py-5 text-center">
            {% block main %}{% endblock %}
        </main> -->

        include(footer.html)

    </body>

</html>



include(head.html)
        <meta charset="utf-8">
        <meta name="viewport" content="initial-scale=1, width=device-width">

        <!-- http://getbootstrap.com/docs/5.1/ -->
        <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" rel="stylesheet">
        <script crossorigin="anonymous" src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"></script>

        <!-- https://favicon.io/emoji-favicons/money-bag/ -->
        <link href="/static/favicon.ico" rel="icon">

        <link href="/static/styles.css" rel="stylesheet">



include(nav.html)
    <nav class="bg-light border navbar navbar-expand-md navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="/"><span class="blue">C</span><span class="red">$</span><span class="yellow">5</span><span class="green">0</span> <span class="red">Finance</span></a>
                <button aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler" data-bs-target="#navbar" data-bs-toggle="collapse" type="button">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbar">
                    <?php 
                        session_start();
                        $user_id = $_SESSION["user_id"] ?? "NONE";
                        if ($user_id == "NONE")
                        {
                            echo '<ul class="navbar-nav ms-auto mt-2">
                                 <li class="nav-item"><a class="nav-link" href="/php_finance/templates/register.php">Register</a></li>
                                <li class="nav-item"><a class="nav-link" href="/php_finance/templates/login.php">Log In</a></li>
                            </ul>';
                        }
                        else 
                        {
                            echo '<ul class="navbar-nav me-auto mt-2">
                                <li class="nav-item"><a class="nav-link" href="/php_finance/templates/quote.php">Quote</a></li>
                                <li class="nav-item"><a class="nav-link" href="/php_finance/templates/buy.php">Buy</a></li>
                                <li class="nav-item"><a class="nav-link" href="/php_finance/templates/sell.php">Sell</a></li>
                                <li class="nav-item"><a class="nav-link" href="/php_finance/templates/history.php">History</a></li>
                            </ul>
                            <ul class="navbar-nav ms-auto mt-2">
                                <li class="nav-item"><a class="nav-link" href="/php_finance/templates/logout.php">Log Out</a></li>
                            </ul>';
                        }
                    ?>
                </div>
            </div>
        </nav>


include(footer.html)
        <footer class="mb-5 small text-center text-muted">
            Data provided by <a href="https://iexcloud.io/">IEX</a>
        </footer>
