<?php
class GestorArchivos {
    private $directorio;
    private $tiposPermitidos = ['application/pdf', 'image/jpeg', 'image/png'];
    private $extensionesPermitidas = ['pdf', 'jpg', 'jpeg', 'png'];
    private $tamanoMaximo = 307200; // 300KB en bytes

    public function __construct($directorio = 'uploads/') {
        $this->directorio = $directorio;
        if (!is_dir($this->directorio)) {
            mkdir($this->directorio, 0755, true);
        }
    }

    public function subir($archivo) {
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return "Error al subir el archivo. Código de error: " . $archivo['error'];
        }

        $nombreOriginal = $archivo['name'];
        $tmpPath = $archivo['tmp_name'];
        $tamano = $archivo['size'];

        if ($tamano > $this->tamanoMaximo) {
            return "Error: El archivo supera el tamaño máximo de 300KB.";
        }

        $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
        if (!in_array($extension, $this->extensionesPermitidas)) {
            return "Error: Extensión no permitida.";
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->tiposPermitidos)) {
            return "Error: Tipo de archivo no válido (MIME spoofing detectado).";
        }

        $nuevoNombre = uniqid('file_', true) . '.' . $extension;
        $destino = $this->directorio . $nuevoNombre;

        if (move_uploaded_file($tmpPath, $destino)) {
            return "Éxito: Archivo subido correctamente.";
        } else {
            return "Error al guardar el archivo en el servidor.";
        }
    }

    public function listar() {
        $archivos = [];
        $elementos = array_diff(scandir($this->directorio), array('.', '..', '.htaccess'));

        foreach ($elementos as $elemento) {
            $rutaCompleta = $this->directorio . $elemento;
            if (is_file($rutaCompleta)) {
                $archivos[] = [
                    'nombre' => $elemento,
                    'tamano' => round(filesize($rutaCompleta) / 1024, 2) . ' KB',
                    'fecha' => date("d/m/Y H:i:s", filemtime($rutaCompleta)),
                    'ruta' => $rutaCompleta
                ];
            }
        }
        return $archivos;
    }

    public function eliminar($nombre) {
        $nombreSeguro = basename($nombre); 
        $rutaCompleta = $this->directorio . $nombreSeguro;

        if (file_exists($rutaCompleta) && is_file($rutaCompleta)) {
            if (unlink($rutaCompleta)) {
                return "Archivo eliminado exitosamente.";
            } else {
                return "Error al intentar eliminar el archivo.";
            }
        }
        return "El archivo no existe o ruta inválida.";
    }
}
?>