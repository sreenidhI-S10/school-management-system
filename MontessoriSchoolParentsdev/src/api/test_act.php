<?php
$ch = curl_init('http://localhost/parents/activities.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
echo "ACTIVITIES_RESPONSE:\n" . $result . "\n";
curl_close($ch);
?>
