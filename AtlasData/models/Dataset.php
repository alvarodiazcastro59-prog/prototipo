<?php

class Dataset
{
    private $conn;
    private $table = "datasets";
    private $downloadsTable = "dataset_downloads";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /**
     * Obtener todos los datasets activos con información del usuario
     */
    public function getAll($limit = null, $offset = 0, $orderBy = 'upload_date', $orderDir = 'DESC')
    {
        try {
            $allowedOrderBy = ['name', 'upload_date', 'records_count', 'uploaded_by'];
            $allowedOrderDir = ['ASC', 'DESC'];
            
            if (!in_array($orderBy, $allowedOrderBy)) {
                $orderBy = 'upload_date';
            }
            
            if (!in_array(strtoupper($orderDir), $allowedOrderDir)) {
                $orderDir = 'DESC';
            }

            $sql = "SELECT d.*, 
                           u.name AS uploaded_by_name,
                           u.email AS uploaded_by_email,
                           COUNT(dd.id) AS download_count
                    FROM {$this->table} d
                    LEFT JOIN users u ON d.uploaded_by = u.id
                    LEFT JOIN {$this->downloadsTable} dd ON d.id = dd.dataset_id
                    WHERE d.active = 1
                    GROUP BY d.id
                    ORDER BY d.{$orderBy} {$orderDir}";
            
            if ($limit !== null) {
                $sql .= " LIMIT :limit OFFSET :offset";
            }
            
            $stmt = $this->conn->prepare($sql);
            
            if ($limit !== null) {
                $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
                $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getAll: " . $e->getMessage());
            throw new Exception("Error al obtener los datasets");
        }
    }

    /**
     * Buscar datasets con filtros
     */
    public function search($searchTerm = '', $userId = null, $limit = 20, $offset = 0)
    {
        try {
            $conditions = ["d.active = 1"];
            $params = [];

            if (!empty($searchTerm)) {
                $conditions[] = "(d.name LIKE :search OR d.description LIKE :search OR u.name LIKE :search)";
                $params[':search'] = '%' . $searchTerm . '%';
            }

            if ($userId !== null) {
                $conditions[] = "d.uploaded_by = :user_id";
                $params[':user_id'] = $userId;
            }

            $whereClause = implode(' AND ', $conditions);

            $sql = "SELECT d.*, 
                           u.name AS uploaded_by_name,
                           u.email AS uploaded_by_email,
                           COUNT(dd.id) AS download_count
                    FROM {$this->table} d
                    LEFT JOIN users u ON d.uploaded_by = u.id
                    LEFT JOIN {$this->downloadsTable} dd ON d.id = dd.dataset_id
                    WHERE {$whereClause}
                    GROUP BY d.id
                    ORDER BY d.upload_date DESC
                    LIMIT :limit OFFSET :offset";

            $stmt = $this->conn->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in search: " . $e->getMessage());
            throw new Exception("Error al buscar datasets");
        }
    }

    /**
     * Crear nuevo dataset con validación mejorada
     */
    public function create($name, $description, $filePath, $recordsCount, $uploadedBy)
    {
        try {
            // Validaciones
            if (empty($name) || empty($filePath) || empty($uploadedBy)) {
                throw new Exception("Datos requeridos faltantes");
            }

            if (!file_exists($filePath)) {
                throw new Exception("El archivo no existe en la ruta especificada");
            }

            if ($recordsCount < 0) {
                $recordsCount = 0;
            }

            // Verificar si ya existe un dataset con el mismo nombre para este usuario
            if ($this->existsByNameAndUser($name, $uploadedBy)) {
                throw new Exception("Ya existe un dataset con ese nombre");
            }

            $sql = "INSERT INTO {$this->table} 
                    (name, description, file_path, records_count, uploaded_by, upload_date, file_size, file_hash) 
                    VALUES (:name, :description, :file_path, :records_count, :uploaded_by, NOW(), :file_size, :file_hash)";
            
            $stmt = $this->conn->prepare($sql);
            
            // Calcular tamaño y hash del archivo
            $fileSize = filesize($filePath);
            $fileHash = hash_file('sha256', $filePath);
            
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":description", $description);
            $stmt->bindParam(":file_path", $filePath);
            $stmt->bindParam(":records_count", $recordsCount, PDO::PARAM_INT);
            $stmt->bindParam(":uploaded_by", $uploadedBy, PDO::PARAM_INT);
            $stmt->bindParam(":file_size", $fileSize, PDO::PARAM_INT);
            $stmt->bindParam(":file_hash", $fileHash);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Database error in create: " . $e->getMessage());
            throw new Exception("Error al crear el dataset en la base de datos");
        }
    }

    /**
     * Verificar si existe un dataset por nombre y usuario
     */
    public function existsByNameAndUser($name, $userId)
    {
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table} 
                    WHERE name = :name AND uploaded_by = :user_id AND active = 1";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchColumn() > 0;
            
        } catch (PDOException $e) {
            error_log("Database error in existsByNameAndUser: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Buscar dataset por ID con información completa
     */
    public function findById($id)
    {
        try {
            $sql = "SELECT d.*, 
                           u.name AS uploaded_by_name,
                           u.email AS uploaded_by_email,
                           COUNT(dd.id) AS download_count,
                           MAX(dd.download_date) AS last_download
                    FROM {$this->table} d
                    LEFT JOIN users u ON d.uploaded_by = u.id
                    LEFT JOIN {$this->downloadsTable} dd ON d.id = dd.dataset_id
                    WHERE d.id = :id AND d.active = 1
                    GROUP BY d.id
                    LIMIT 1";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in findById: " . $e->getMessage());
            throw new Exception("Error al buscar el dataset");
        }
    }

    /**
     * Obtener datasets por usuario
     */
    public function getByUser($userId, $limit = null, $offset = 0)
    {
        try {
            $sql = "SELECT d.*, 
                           u.name AS uploaded_by_name,
                           COUNT(dd.id) AS download_count
                    FROM {$this->table} d
                    LEFT JOIN users u ON d.uploaded_by = u.id
                    LEFT JOIN {$this->downloadsTable} dd ON d.id = dd.dataset_id
                    WHERE d.uploaded_by = :user_id AND d.active = 1
                    GROUP BY d.id
                    ORDER BY d.upload_date DESC";
            
            if ($limit !== null) {
                $sql .= " LIMIT :limit OFFSET :offset";
            }
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
            
            if ($limit !== null) {
                $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
                $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getByUser: " . $e->getMessage());
            throw new Exception("Error al obtener datasets del usuario");
        }
    }

    /**
     * Actualizar dataset
     */
    public function update($id, $name = null, $description = null)
    {
        try {
            $updates = [];
            $params = [':id' => $id];
            
            if ($name !== null) {
                $updates[] = "name = :name";
                $params[':name'] = $name;
            }
            
            if ($description !== null) {
                $updates[] = "description = :description";
                $params[':description'] = $description;
            }
            
            if (empty($updates)) {
                return true; // Nothing to update
            }
            
            $updates[] = "updated_at = NOW()";
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $updates) . " WHERE id = :id AND active = 1";
            
            $stmt = $this->conn->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Database error in update: " . $e->getMessage());
            throw new Exception("Error al actualizar el dataset");
        }
    }

    /**
     * Eliminar dataset (soft delete)
     */
    public function delete($id)
    {
        try {
            $sql = "UPDATE {$this->table} 
                    SET active = 0, deleted_at = NOW() 
                    WHERE id = :id AND active = 1";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Database error in delete: " . $e->getMessage());
            throw new Exception("Error al eliminar el dataset");
        }
    }

    /**
     * Eliminar permanentemente dataset
     */
    public function permanentDelete($id)
    {
        try {
            // Primero eliminar registros de descargas
            $sql1 = "DELETE FROM {$this->downloadsTable} WHERE dataset_id = :id";
            $stmt1 = $this->conn->prepare($sql1);
            $stmt1->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt1->execute();
            
            // Luego eliminar el dataset
            $sql2 = "DELETE FROM {$this->table} WHERE id = :id";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->bindParam(":id", $id, PDO::PARAM_INT);
            
            return $stmt2->execute();
            
        } catch (PDOException $e) {
            error_log("Database error in permanentDelete: " . $e->getMessage());
            throw new Exception("Error al eliminar permanentemente el dataset");
        }
    }

    /**
     * Registrar descarga de dataset
     */
    public function logDownload($datasetId, $userId, $ipAddress = null)
    {
        try {
            if ($ipAddress === null) {
                $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
            }
            
            $sql = "INSERT INTO {$this->downloadsTable} 
                    (dataset_id, user_id, download_date, ip_address) 
                    VALUES (:dataset_id, :user_id, NOW(), :ip_address)";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(":dataset_id", $datasetId, PDO::PARAM_INT);
            $stmt->bindParam(":user_id", $userId, PDO::PARAM_INT);
            $stmt->bindParam(":ip_address", $ipAddress);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Database error in logDownload: " . $e->getMessage());
            // No lanzar excepción aquí ya que el log de descarga no es crítico
            return false;
        }
    }

    /**
     * Obtener estadísticas de datasets
     */
    public function getStats()
    {
        try {
            $sql = "SELECT 
                        COUNT(*) as total_datasets,
                        SUM(records_count) as total_records,
                        SUM(file_size) as total_size,
                        AVG(records_count) as avg_records,
                        COUNT(DISTINCT uploaded_by) as unique_uploaders,
                        MAX(upload_date) as last_upload
                    FROM {$this->table} 
                    WHERE active = 1";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Obtener estadísticas de descargas
            $sqlDownloads = "SELECT COUNT(*) as total_downloads 
                            FROM {$this->downloadsTable}";
            $stmtDownloads = $this->conn->prepare($sqlDownloads);
            $stmtDownloads->execute();
            $downloadStats = $stmtDownloads->fetch(PDO::FETCH_ASSOC);
            
            return array_merge($stats, $downloadStats);
            
        } catch (PDOException $e) {
            error_log("Database error in getStats: " . $e->getMessage());
            throw new Exception("Error al obtener estadísticas");
        }
    }

    /**
     * Obtener datasets más populares (más descargados)
     */
    public function getPopular($limit = 10)
    {
        try {
            $sql = "SELECT d.*, 
                           u.name AS uploaded_by_name,
                           COUNT(dd.id) AS download_count
                    FROM {$this->table} d
                    LEFT JOIN users u ON d.uploaded_by = u.id
                    LEFT JOIN {$this->downloadsTable} dd ON d.id = dd.dataset_id
                    WHERE d.active = 1
                    GROUP BY d.id
                    HAVING download_count > 0
                    ORDER BY download_count DESC, d.upload_date DESC
                    LIMIT :limit";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getPopular: " . $e->getMessage());
            throw new Exception("Error al obtener datasets populares");
        }
    }

    /**
     * Obtener datasets recientes
     */
    public function getRecent($limit = 10)
    {
        try {
            $sql = "SELECT d.*, u.name AS uploaded_by_name
                    FROM {$this->table} d
                    LEFT JOIN users u ON d.uploaded_by = u.id
                    WHERE d.active = 1
                    ORDER BY d.upload_date DESC
                    LIMIT :limit";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in getRecent: " . $e->getMessage());
            throw new Exception("Error al obtener datasets recientes");
        }
    }

    /**
     * Contar total de datasets activos
     */
    public function count($userId = null, $searchTerm = '')
    {
        try {
            $conditions = ["active = 1"];
            $params = [];

            if ($userId !== null) {
                $conditions[] = "uploaded_by = :user_id";
                $params[':user_id'] = $userId;
            }

            if (!empty($searchTerm)) {
                $conditions[] = "(name LIKE :search OR description LIKE :search)";
                $params[':search'] = '%' . $searchTerm . '%';
            }

            $whereClause = implode(' AND ', $conditions);

            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE {$whereClause}";
            
            $stmt = $this->conn->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            
            return $stmt->fetchColumn();
            
        } catch (PDOException $e) {
            error_log("Database error in count: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Verificar integridad del archivo
     */
    public function verifyFileIntegrity($id)
    {
        try {
            $dataset = $this->findById($id);
            if (!$dataset) {
                return false;
            }

            if (!file_exists($dataset['file_path'])) {
                return false;
            }

            if (!empty($dataset['file_hash'])) {
                $currentHash = hash_file('sha256', $dataset['file_path']);
                return $currentHash === $dataset['file_hash'];
            }

            return true; // Si no hay hash almacenado, asumimos que está bien
            
        } catch (Exception $e) {
            error_log("Error verifying file integrity: " . $e->getMessage());
            return false;
        }
    }
}