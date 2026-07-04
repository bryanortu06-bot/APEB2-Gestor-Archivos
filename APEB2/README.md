# Gestor de Archivos PHP (POO) Seguro

## Descripción del sistema
Este proyecto es un módulo web desarrollado en PHP puro utilizando Programación Orientada a Objetos (POO). Permite a los usuarios subir, visualizar, descargar y eliminar archivos. Está diseñado con un enfoque estricto en la seguridad web para mitigar vulnerabilidades comunes relacionadas con la manipulación de archivos en servidores.

## Instrucciones de uso
1. Clonar o mover el proyecto al directorio de tu servidor local (ej. `htdocs/gestor`).
2. Asegúrate de tener permisos de escritura en la carpeta donde se ejecuta el script (para que PHP pueda crear la carpeta `uploads/` o subir archivos a ella).
3. Abrir en el navegador: `http://localhost/gestor/index.php`.
4. Utilizar el formulario para subir archivos (solo `.jpg`, `.png`, `.pdf` con un máximo de 2MB).
5. Las opciones de descarga y eliminación se encuentran en la tabla generada dinámicamente.

## Explicación de la clase `GestorArchivos`
La clase `GestorArchivos` centraliza toda la lógica. Sus métodos principales son:
* `__construct()`: Inicializa el gestor y asegura la existencia de la carpeta de destino.
* `subir($archivo)`: Recibe la variable súper global `$_FILES['archivo']`, realiza múltiples validaciones de seguridad y mueve el archivo.
* `listar()`: Escanea el directorio, obtiene metadatos de los archivos (tamaño, fecha) y retorna un array para ser renderizado en la vista.
* `eliminar($nombre)`: Toma el nombre de un archivo, lo sanea y lo elimina del sistema de archivos.

## Medidas de seguridad aplicadas
1. **Validación del tipo MIME real**: No solo se confía en la extensión del archivo, se utiliza `finfo_file` para analizar las firmas binarias (MIME type) y evitar el *MIME spoofing*.
2. **Límite de tamaño**: Restringido desde el backend a 2MB para evitar ataques de denegación de servicio (DoS) por llenado de disco.
3. **Renombrado aleatorio**: Se usa `uniqid('file_', true)` para cambiar el nombre del archivo al guardarlo. Esto previene ataques por inyección en el nombre del archivo o sobrescritura de archivos importantes en el servidor.
4. **Prevención de Path Traversal (Directory Traversal)**: Al eliminar, se procesa la variable `$_GET['file']` usando la función `basename()`. Esto impide que un atacante envíe una cadena como `../../index.php` para borrar archivos vitales.
5. **Mitigación de ejecución de scripts**: Uso de `.htaccess` en el directorio de subidas para forzar al servidor (Apache) a no interpretar código PHP ni mostrar el índice del directorio, en caso de que un archivo malicioso lograra penetrar las defensas.