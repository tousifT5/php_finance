<?php
    session_start();
?>
<nav class="bg-light border navbar navbar-expand-md navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="/"><span class="blue">C</span><span class="red">$</span><span class="yellow">5</span><span class="green">0</span> <span class="red">Finance</span></a>
                <button aria-controls="navbar" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler" data-bs-target="#navbar" data-bs-toggle="collapse" type="button">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbar">
                    <?php 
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