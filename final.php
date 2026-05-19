<?php
session_start();
$intentos = isset($_SESSION["intentos"]) ? $_SESSION["intentos"] : 0;
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <title>¡Acceso Recuperado!</title>
 <link rel="stylesheet" href="estilos.css">
</head>
<body>
 <div class="contenedor text-center">
 <h1>🏆 ¡SISTEMA RESTAURADO! 🏆</h1>
 
 <p> 🎉Has desbloqueado todos los niveles del servidor perdido.
 Los archivos han sido restaurados correctamente.</p>
 
 <p> 💀 Intentos realizados: <?php echo $intentos; ?></p>
 
 <div class="acciones">
     <a href="index.php" class="boton">🔄 JUGAR OTRA VEZ</a>
 </div>
 
 </div>
</body>
</html>
 