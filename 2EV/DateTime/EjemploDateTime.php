
<?php 
   date_default_timezone_set('Europe/Madrid');
    $nuevaFecha=new DateTime('now', new DateTimeZone('America/Merida'));
    echo $nuevaFecha -> format("Y-m-d H:i:s").PHP_EOL;

    $fechaSistema=new DateTime ();   
    echo "<br>".$fechaSistema -> format("Y-m-d H:i:s");

    $fechaEjemplo1= new DateTime("2011-01-25");
    $fechaEjemplo1->add(new DateInterval("P10D"));
    echo "<br>".$fechaEjemplo1->format("Y-m-d");
    $fechaEjemplo2= new DateTime("2010-01-25");

    $intervalo=$fechaEjemplo1->diff($fechaEjemplo2);
    echo "<br>". $intervalo->format('%R%a');


    $zona = new DateTimeZone("Pacific/Auckland");
    $fecha= new DateTime(NULL,$zona);
    echo "<br>".$fecha->format("H:i:s");

    $tiempoSpan=10;
    $d1= new DateTime();
    $d2= new DateTime();
    $d2->add(new DateInterval('PT'.$tiempoSpan.'S'));
    $resultado=$d2->diff($d1);
    echo "<br>".$d2->format("Y-m-d H:i:s");
    echo "<br>".$d1->format("d-m-y H:i:s");

    echo "<br>".$resultado->format('%s');


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    
</body>
</html>