<?php
$output = shell_exec("C:\\Users\\USER\\AppData\\Local\\Programs\\Python\\Python311\\python.exe -m pip show tensorflow");
echo nl2br($output);
?>
