<?php
//vulnerable to ../ traversal
$file = $_GET['file'] ?? 'index.php';

echo "<pre>";	//no validation, direct read
@readfile($file);
echo "</pre>";
