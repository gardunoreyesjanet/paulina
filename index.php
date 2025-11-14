<?php

include 'conexion.php'; 


$enlaces = [
    'alumnos.php' => 'Alumnos',
    'docentes.php' => 'Docentes',
    'materias.php' => 'Materias',
    'calificaciones.php' => 'Calificaciones',
    'docente_materia.php' => 'Docente-Materia',
    'tabla.php' => 'Tabla de Prueba'
];


$pagina_actual = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión Escolar</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>

    <header>
        <h1>📚 Sistema de Gestión Escolar "Base de Datos Paulina🧔🏼‍♀📚"</h1>
    </header>

    <nav>
        <?php foreach ($enlaces as $url => $texto): 
           
            $clase_activo = ($pagina_actual == $url || ($pagina_actual == 'index.php' && $url == 'alumnos.php')) ? 'activo' : '';
        ?>
            <a href="<?php echo $url; ?>" class="<?php echo $clase_activo; ?>"><?php echo $texto; ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="contenido">
        <h2>Comencemos a Gestionar la Base de Datos🥥📊.</h2>
        <p>Selecciona una opción del menú para comenzar a gestionar los datos de alumnos,docentes,materias,entre otros🧸🪄.</p>
    </div>

</body>
</html>