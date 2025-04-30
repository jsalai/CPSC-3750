<?php
$host = 'sql307.infinityfree.com';
$db   = 'if0_38099530_store_db';
$user = 'if0_38099530';
$pass = 'GQklRig2ers';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>