<?php 
    session_start();
    if(isset($_SESSION['contador'])){
        $_SESSION['contador']++;
        
    } else {
        $_SESSION['contador'] = 0;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="Contador2.php">Página que muestra el contador</a>
</body>
</html>