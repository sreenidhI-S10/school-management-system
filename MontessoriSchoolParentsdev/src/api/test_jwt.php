<?php
$ch = curl_init('http://localhost/parents/jwtautogenerate.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
echo "JWT_RESPONSE:\n" . $result . "\n";
curl_close($ch);
?>
