<?php 
   const FICHERO_ALUMNOS = "Alumnos.txt";
   const FICHERO_SANCIONES = "AlumnosSancionados.txt";

   function obtenerAlumnos(){
    $alumnos= array();
    $fichero = fopen(FICHERO_ALUMNOS, "r");
    if(!fichero){
        echo "Error al abrir el fichero de alumnos";
        return $alumnos;
    }
    fgets($fichero);
    while(!feof($fichero)){
        $linea = trim(fgets($fichero));
        if($linea != ""){
            $alumno = explode(",", $linea);
            $alumnos[] = array(
                "nombre" => $alumno[0],
                "apellidos" => $alumno[1]);
        }
    }
    fclose($fichero);
    return $alumnos;
   }
   
   function obtenerSanciones(){
    $sanciones= array();
    $fichero = fopen(FICHERO_SANCIONES, "r");
    if(!fichero){
        echo "Error al abrir el fichero de sanciones";
        return $sanciones;
    }
    fgets($fichero);
    while (!feof($fichero)) {
        $linea = trim(fgets($fichero));
        if ($linea !== '') {
            $datos = explode(',', $linea);
            if (count($datos) >= 6) {
                $sanciones[] = [
                    'codigo'  => trim($datos[0]),
                    'nombre'  => trim($datos[1]),
                    'fecha'   => trim($datos[2]),
                    'tipo'    => trim($datos[3]),
                    'sancion' => trim($datos[4]),
                    'estado'  => trim($datos[5])
                ];
            }
        }
    }

    fclose($fichero);
    return $sanciones;
   }

   function obtenerSancionesPorAlumno($nombre){
    $sanciones = obtenerSanciones();
    $sancionesAlumno = array();
    foreach ($sanciones as $sancion) {
        if ($sancion['nombre'] === $nombre) {
            $sancionesAlumno[] = $sancion;
        }
    }
    return $sancionesAlumno;
   }

   function agregarSancion($nombre, $tipo, $sancion){
    $sanciones = obtenerSanciones();

    $nuevoCodigo = 1;
    if (!empty($sanciones)) {
        $ultima = end($sanciones);
        $nuevoCodigo = $ultima['codigo'] + 1;
    }

    $fecha = date('j/n/Y');
    $estado = 'P';
    $sancionLimpia = str_replace(',', ';', trim($sancion));

    $fichero = @fopen(FICHERO_SANCIONES, 'a');
    if ($fichero) {
        $linea = "\r\n$nuevoCodigo,$nombre,$fecha,$tipo,$sancionLimpia,$estado";
        fwrite($fichero, $linea);
        fclose($fichero);
        return true;
    }
    return false;
   }

   function cambiarEstadoSancion($codigo, $nuevoEstado) {

        $sanciones = obtenerSanciones();

        $fichero = @fopen(FICHERO_SANCIONES, 'w');

        if (!$fichero) {
            return false;
        }

        fwrite($fichero, "CODIGO,APELLIDOS Y NOMBRE,FECHA,TIPO,SANCIÓN,ESTADO");

        foreach ($sanciones as $sancion) {
            if ($sancion['codigo'] == $codigo) {
                $sancion['estado'] = $nuevoEstado;
            }
            $linea = "\r\n{$sancion['codigo']},{$sancion['nombre']},{$sancion['fecha']},{$sancion['tipo']},{$sancion['sancion']},{$sancion['estado']}";
            fwrite($fichero, $linea);
        }

        fclose($fichero);
        return true;
    }
?>