<?php
$ch = curl_init('http://localhost/parents/register.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['login_id' => 'parent1@schoolnova.com', 'password' => '123456']));
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
$result = curl_exec($ch);
echo "RESPONSE:\n" . $result . "\n";
if(curl_errno($ch)){
    echo 'Curl error: ' . curl_error($ch);
}
curl_close($ch);
?>
