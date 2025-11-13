<?php
// Modelo/Productos.php

// Clase Producto: Encapsula la lógica de negocio para gestionar productos
class Producto {
    private $pdo;
    
    // Propiedades del producto que se sincronizarán con la base de datos
    public $id;
    public $codigo;
    public $producto;
    public $precio;
    public $cantidad;

    public $errores = [];

    // Constructor: Recibe la conexión a la base de datos (inyección de dependencias)
    public function __construct(DB $pdo) {
        $this->pdo = $pdo;
    }

    // Método para recibir y asignar datos del formulario POST a las propiedades del objeto
    public function recibirDatos($post) {
        $this->id = $post['id'] ?? null;
        $this->codigo = trim($post['codigo'] ?? '');
        $this->producto = trim($post['producto'] ?? '');
        $this->precio = $post['precio'] ?? '';
        $this->cantidad = $post['cantidad'] ?? '';
    }

    // Método de validación: Verifica que todos los campos tengan valores válidos antes de guardar/actualizar
    public function validar() {
        $this->errores = []; // Limpiar errores previos

        if (empty($this->codigo)) {
            $this->errores['codigo'] = "El código es obligatorio.";
        }

        if (empty($this->producto)) {
            $this->errores['producto'] = "El nombre del producto es obligatorio.";
        }

        if (!is_numeric($this->precio) || $this->precio <= 0) {
            $this->errores['precio'] = "El precio debe ser un número positivo mayor que cero.";
        }

        // La cantidad puede ser 0, pero no negativa y debe ser un entero.
        if (!is_numeric($this->cantidad) || intval($this->cantidad) != $this->cantidad || $this->cantidad < 0) {
            $this->errores['cantidad'] = "La cantidad debe ser un número entero igual o mayor a cero.";
        }

        return empty($this->errores);
    }
    
    // Método para insertar un nuevo producto en la base de datos
    public function guardar() {
        $datos = [
            'codigo' => $this->codigo,
            'producto' => $this->producto,
            'precio' => $this->precio,
            'cantidad' => $this->cantidad
        ];
        return $this->pdo->insertSeguro('productos', $datos);
    }

    // Método para actualizar un producto existente en la base de datos
    public function actualizar() {
        if (empty($this->id)) return false; // No se puede actualizar sin ID

        $datos = [
            'codigo' => $this->codigo,
            'producto' => $this->producto,
            'precio' => $this->precio,
            'cantidad' => $this->cantidad
        ];
        $condicion = ['columna' => 'id', 'valor' => $this->id];
        return $this->pdo->updateSeguro('productos', $datos, $condicion);
    }

    // Método para obtener todos los productos ordenados por ID descendente
    public function buscarTodos() {
        $stmt = $this->pdo->query("SELECT * FROM productos ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // Método para eliminar un producto de la base de datos usando su ID
    public function eliminar($id) {
        if (empty($id)) return false; // No se puede eliminar sin ID

        $condicion = ['columna' => 'id', 'valor' => $id];
        return $this->pdo->deleteSeguro('productos', $condicion);
    }
}
?>