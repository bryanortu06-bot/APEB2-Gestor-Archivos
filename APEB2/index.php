<?php
// 1. SEGURIDAD HTTP 
$usuario_permitido = 'admin';
$password_permitido = 'seguridad123';

if (!isset($_SERVER['PHP_AUTH_USER']) || 
    $_SERVER['PHP_AUTH_USER'] !== $usuario_permitido || 
    $_SERVER['PHP_AUTH_PW'] !== $password_permitido) {
    header('WWW-Authenticate: Basic realm="Acceso Restringido al Gestor"');
    header('HTTP/1.0 401 Unauthorized');
    die('Acceso denegado. Sistema protegido.');
}

// 2. LÓGICA DEL SISTEMA
require_once 'GestorArchivos.php';
$gestor = new GestorArchivos();
$archivos = $gestor->listar();
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Archivos Seguro</title>
    <style>
        /* FONDO CHÉVERE Y FLEXBOX PARA EL FOOTER */
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-image: url('https://images.unsplash.com/photo-1518770660439-4636190af475?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); /* Imagen de fondo tecnológico */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #333;
            /* Flexbox para fijar el footer */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Contenedor que empuja el footer hacia abajo */
        .contenido { flex: 1; padding-bottom: 30px; }

        header, footer { background: rgba(33, 33, 33, 0.9); color: #fff; text-align: center; padding: 1rem 0; }
        nav { background: rgba(68, 68, 68, 0.9); padding: 0.5rem; text-align: center; color: white; }
        
        /* Cajas de contenido con efecto semitransparente (Glassmorphism) */
        section { 
            max-width: 800px; 
            margin: 20px auto; 
            background: rgba(255, 255, 255, 0.95); 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.5); 
        }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; }
        
        .btn { padding: 7px 12px; color: white; text-decoration: none; border-radius: 3px; font-size: 14px;}
        .btn-descargar { background: #28a745; }
        .btn-eliminar { background: #dc3545; }
        .btn:hover { opacity: 0.8; }
        
        .mensaje { padding: 10px; margin-bottom: 15px; border-radius: 3px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb;}
        
        button[type="submit"] { background: #007bff; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        button[type="submit"]:hover { background: #0056b3; }
    </style>
</head>
<body>

<header>
    <h1>Gestor de Archivos Web</h1>
</header>

<nav>
    Módulo de Subida y Administración Segura
</nav>

<div class="contenido">
    <section>
        <h2>Subir un nuevo archivo</h2>
        
        <?php
        if (isset($_SESSION['mensaje'])) {
            echo "<div class='mensaje'>" . htmlspecialchars($_SESSION['mensaje']) . "</div>";
            unset($_SESSION['mensaje']);
        }
        ?>

        <form action="subir.php" method="POST" enctype="multipart/form-data">
            <label for="archivo">Seleccionar archivo (PDF, JPG, PNG - Max 300KB):</label><br><br>
            <input type="file" name="archivo" id="archivo" accept=".pdf, .jpg, .jpeg, .png" required>
            <button type="submit">Subir Archivo</button>
        </form>
    </section>

    <section>
        <h2>Archivos Subidos</h2>
        <?php if (count($archivos) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tamaño</th>
                        <th>Fecha de Subida</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($archivos as $archivo): ?>
                        <tr>
                            <td><?= htmlspecialchars($archivo['nombre']) ?></td>
                            <td><?= $archivo['tamano'] ?></td>
                            <td><?= $archivo['fecha'] ?></td>
                            <td>
                                <a href="<?= htmlspecialchars($archivo['ruta']) ?>" class="btn btn-descargar" download>Descargar</a>
                                <a href="eliminar.php?file=<?= urlencode($archivo['nombre']) ?>" class="btn btn-eliminar" onclick="return confirm('¿Estás seguro de eliminar este archivo?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay archivos subidos en el servidor.</p>
        <?php endif; ?>
    </section>
</div>

<footer>
    <p>&copy; <?= date('Y') ?> - Desarrollo Web Bryan Ortuño R</p>
</footer>

</body>
</html>