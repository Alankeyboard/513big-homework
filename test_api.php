<?php
$url = 'http://localhost:8000/server/api/churn_api.php?action=predict';
$response = file_get_contents($url);
if ($response === FALSE) {
    echo "Error fetching API response\n";
} else {
    echo "API Response:\n";
    echo $response;
}
?>