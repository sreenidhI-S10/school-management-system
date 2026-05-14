<?php
$ch = curl_init('http://localhost/parents/dashboard.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
echo "DASHBOARD_RESPONSE:\n" . $result . "\n";
curl_close($ch);
?>
