<?php 
session_start()?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <?php
    echo "Contador: ".$_SESSION['contador'];
    ?> 
    <br><a href="Contador1.php">[Volver]</a>
    <br><a href="Contador3.php">[Terminar]</a>
</body>
</html>