<?php
$output = shell_exec("C:\\Users\\USER\\AppData\\Local\\Programs\\Python\\Python311\\python.exe C:\\xampp\\htdocs\\santia\\Skripsi_Kakao_Gans\\model\\predict.py 2>&1");
echo nl2br($output);
?>
