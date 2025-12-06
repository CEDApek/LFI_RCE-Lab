<?php
//allow_url_include ON
$page = $_GET['page'] ?? 'home';
$path = "pages/" . $page . ".php";
if (file_exists($path)) {
    include $path;
} else {
    echo "File not found.";
}
?>

<h1>this is index</h1>
