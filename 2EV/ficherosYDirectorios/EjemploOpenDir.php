<?php 
if ($descriptor = opendir('.')) {
    while (false !== ($archivo = readdir($descriptor))) {
        echo $archivo . "<br>";
    }
    closedir($descriptor);
}

if($descriptor = opendir('..')) {
    while (false !== ($archivo = readdir($descriptor))) {
        echo $archivo . "<br>";
    }
    closedir($descriptor);
}

if($descriptor = opendir('../..')) {
    while (false !== ($archivo = readdir($descriptor))) {
        echo $archivo . "<br>";
    }
    closedir($descriptor);
}

?>