<?php 
function lookup($symbol)
{
    $apiBaseUrl = "https://yfinance-api-i9gy.onrender.com/quote_api";
    $apiUrl = $apiBaseUrl . "?symbol=" . urlencode($symbol);

    $ch = curl_init();
    error_log($apiUrl);
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the response as a string
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json')); // Request JSON

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // $data = json_decode($response, true); // Decode JSON into an associative array
    if ($httpCode === 200)
    {
        return $response;
    }
    else {
        // API call returned an error (e.g., 400, 404, 500)
        // Use the error message from the API, or a default one
        $errorMessage = isset($data['error']) ? $data['error'] : "An unexpected API error occurred.";
        $_SESSION["error"] = $errorMessage;
        header("Location: quoted.php"); // Redirect back to quote.php to display the error
        return "NONE";
    }
}
// echo lookup("RELIANCE");
?>