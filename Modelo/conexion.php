<?php
// Modelo/conexion.php

// Clase DB: Maneja la conexión a la base de datos MySQL usando PDO
class DB {
    private $host = 'localhost';
    private $dbName = 'productosdb';
    private $user = 'root';
    private $password = ''; // Usualmente en WAMP la contraseña de root es vacía
    private $charset = 'utf8mb4';
    private $pdo;

    // Constructor: Establece la conexión a la base de datos con manejo de errores
    public function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $this->user, $this->password, $options);
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    // Método para ejecutar consultas SELECT de forma segura con prepared statements
    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Método para insertar registros de forma segura usando placeholders
    public function insertSeguro($tabla, $datos) {
        $columnas = implode(', ', array_keys($datos));
        $placeholders = ':' . implode(', :', array_keys($datos));
        $sql = "INSERT INTO $tabla ($columnas) VALUES ($placeholders)";
        
        $this->query($sql, $datos);
        return $this->pdo->lastInsertId();
    }
    
    // Método para actualizar registros de forma segura con condición específica
    public function updateSeguro($tabla, $datos, $condicion) {
        $campos = '';
        foreach ($datos as $key => $value) {
            $campos .= "$key = :$key, ";
        }
        $campos = rtrim($campos, ', ');
        
        $sql = "UPDATE $tabla SET $campos WHERE {$condicion['columna']} = :id_condicion";
        
        // Combinamos los datos a actualizar con el ID de la condición
        $datos_completos = array_merge($datos, ['id_condicion' => $condicion['valor']]);
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($datos_completos);
        return $stmt->rowCount();
    }

    // Método para eliminar registros de forma segura usando prepared statements
    public function deleteSeguro($tabla, $condicion) {
        $sql = "DELETE FROM $tabla WHERE {$condicion['columna']} = :valor_condicion";
        
        // Ejecutamos la sentencia DELETE con el valor de la condición protegido contra inyección SQL
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['valor_condicion' => $condicion['valor']]);
        
        // Devolvemos el número de filas afectadas (0 si no existía el registro)
        return $stmt->rowCount();
    }
}
?>