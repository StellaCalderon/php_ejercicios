<?php 

    setcookie("galletita", "Juan", time() + 60*2, $_SERVER['REQUEST_URI'],"localhost", false, true);
    setcookie("galleta", "Rigoberto", time() + 60*2,"/","localhost", false, true);

    //lleamar setcookie() con una fecha anterior a la actual
    setcookie("galletota", "", time()-1000, $_SERVER['REQUEST_URI']);


?>