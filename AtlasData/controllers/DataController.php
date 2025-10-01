<?php
require_once __DIR__ . '/../config/auth.php';
require_login();
require_once __DIR__ . '/../models/Dataset.php';
require_once __DIR__ . '/../config/database.php';

class DataController
{
    private $datasetModel;
    private $uploadDir;
    private $allowedExtensions;
    private $maxFileSize;

    public function __construct()
    {
        try {
            $database = new Database();
            $db = $database->connect();
            $this->datasetModel = new Dataset($db);
        } catch (Exception $e) {
            error_log("Error connecting to database: " . $e->getMessage());
            $this->setFlashMessage('Error de conexión a la base de datos', 'danger');
            $this->redirectToIndex();
        }

        $this->uploadDir = $this->ensureUploadDirectory();
        $this->allowedExtensions = ['csv', 'txt'];
        $this->maxFileSize = 10 * 1024 * 1024; // 10MB
    }

    private function ensureUploadDirectory()
    {
        $uploadDir = realpath(__DIR__ . '/../uploads/') . '/';
        if (!$uploadDir || !is_dir($uploadDir)) {
            $uploadDir = __DIR__ . '/../uploads/';
            if (!mkdir($uploadDir, 0755, true)) {
                error_log("Failed to create upload directory: $uploadDir");
                throw new Exception("No se pudo crear el directorio de uploads");
            }
        }
        if (!is_writable($uploadDir)) {
            throw new Exception("El directorio de uploads no tiene permisos de escritura");
        }
        return $uploadDir;
    }

    private function setFlashMessage($message, $type = 'success')
    {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }

    private function redirectToIndex()
    {
        header("Location: /AtlasData/public/index.php?controller=Data&action=index");
        exit;
    }

    public function index()
    {
        try {
            $datasets = $this->datasetModel->getAll();
            require __DIR__ . '/../views/data/tables.php';
        } catch (Exception $e) {
            error_log("Error loading datasets: " . $e->getMessage());
            $this->setFlashMessage('Error al cargar los datasets', 'danger');
            $datasets = [];
            require __DIR__ . '/../views/data/tables.php';
        }
    }

    public function upload()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->setFlashMessage('Método no permitido', 'danger');
            $this->redirectToIndex();
        }

        if (!isset($_FILES['csv_file']) || empty($_FILES['csv_file']['name'])) {
            $this->setFlashMessage('No se recibió ningún archivo', 'danger');
            $this->redirectToIndex();
        }

        $file = $_FILES['csv_file'];
        $description = trim($_POST['description'] ?? '');
        $errors = $this->validateUploadedFile($file);
        if (!empty($errors)) {
            $this->setFlashMessage(implode(', ', $errors), 'danger');
            $this->redirectToIndex();
        }

        try {
            if (!isset($_SESSION['user_id'])) {
                throw new Exception("Usuario no autenticado");
            }

            $uniqueFileName = $this->generateUniqueFileName($file['name']);
            $filePath = $this->uploadDir . $uniqueFileName;

            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                throw new Exception("Error al mover el archivo al directorio de destino");
            }

            $recordsCount = $this->countCsvRecords($filePath);
            if (empty($description)) {
                $description = "Dataset subido el " . date('d/m/Y H:i');
            }

            $result = $this->datasetModel->create(
                $file['name'],
                $description,
                $filePath,
                $recordsCount,
                $_SESSION['user_id']
            );

            if ($result) {
                $this->setFlashMessage("Dataset '{$file['name']}' subido exitosamente ($recordsCount registros)", 'success');
            } else {
                if (file_exists($filePath)) unlink($filePath);
                throw new Exception("Error al guardar el dataset en la base de datos");
            }

        } catch (Exception $e) {
            if (isset($filePath) && file_exists($filePath)) unlink($filePath);
            $this->setFlashMessage('Error al subir el archivo: ' . $e->getMessage(), 'danger');
        }

        $this->redirectToIndex();
    }

    private function validateUploadedFile($file)
    {
        $errors = [];
        if (!isset($file['name'], $file['tmp_name'], $file['size'], $file['error'])) {
            $errors[] = "Información de archivo incompleta";
            return $errors;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            switch ($file['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $errors[] = "El archivo es demasiado grande";
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $errors[] = "La subida del archivo fue interrumpida";
                    break;
                case UPLOAD_ERR_NO_FILE:
                    $errors[] = "No se seleccionó ningún archivo";
                    break;
                default:
                    $errors[] = "Error en la subida del archivo (código: {$file['error']})";
            }
            return $errors;
        }
        if (!is_uploaded_file($file['tmp_name'])) $errors[] = "El archivo no se subió correctamente";
        if ($file['size'] <= 0) $errors[] = "El archivo está vacío";
        elseif ($file['size'] > $this->maxFileSize) $errors[] = "El archivo excede el tamaño máximo permitido (10MB)";
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $this->allowedExtensions)) {
            $errors[] = "Tipo de archivo no permitido. Solo se aceptan: " . implode(', ', $this->allowedExtensions);
        }
        return $errors;
    }

    private function generateUniqueFileName($originalName)
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $baseName = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
        $baseName = substr($baseName, 0, 50);
        return $baseName . '_' . date('Y-m-d_H-i-s') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    }

    private function countCsvRecords($filePath)
    {
        try {
            $handle = fopen($filePath, 'r');
            if ($handle === false) return 0;
            $count = 0;
            $isFirstLine = true;
            while (($line = fgets($handle)) !== false) {
                if ($isFirstLine) { $isFirstLine = false; continue; }
                if (trim($line) !== '') $count++;
            }
            fclose($handle);
            return $count;
        } catch (Exception $e) {
            return 0;
        }
    }

    public function view()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->setFlashMessage("Dataset no encontrado", "danger");
            $this->redirectToIndex();
        }

        $dataset = $this->datasetModel->findById($id);
        if (!$dataset) {
            $this->setFlashMessage("Dataset no encontrado", "danger");
            $this->redirectToIndex();
        }

        require __DIR__ . '/../views/data/view.php';
    }

    public function download()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->setFlashMessage("Dataset no encontrado", "danger");
            $this->redirectToIndex();
        }

        $dataset = $this->datasetModel->findById($id);
        if (!$dataset || !file_exists($dataset['file_path'])) {
            $this->setFlashMessage("Archivo no disponible", "danger");
            $this->redirectToIndex();
        }

        // Registrar descarga
        $userId = $_SESSION['user_id'] ?? null;
        $this->datasetModel->logDownload($id, $userId);

        // Descargar archivo
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($dataset['name']) . '"');
        header('Content-Length: ' . filesize($dataset['file_path']));
        flush();
        readfile($dataset['file_path']);
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            $this->setFlashMessage("Dataset no encontrado", "danger");
            $this->redirectToIndex();
        }

        $dataset = $this->datasetModel->findById($id);
        if (!$dataset) {
            $this->setFlashMessage("Dataset no encontrado", "danger");
            $this->redirectToIndex();
        }

        $this->datasetModel->delete($id);
        $this->setFlashMessage("Dataset eliminado exitosamente", "success");
        $this->redirectToIndex();
    }
}
