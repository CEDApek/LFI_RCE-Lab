<?php
// rfi.php
$target = $_GET['page'] ?? 'pages/home.php';

// NO vlaidation here
echo "<p>Including: " . htmlspecialchars($target) . "</p>";
include $target;
