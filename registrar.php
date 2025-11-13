<?php
// registrar.php

header("Content-Type: application/json; charset=UTF-8");

require_once 'Modelo/conexion.php';
require_once 'Modelo/Productos.php';

// Inicializamos la respuesta JSON que se enviará al cliente
$response = [];

// Usamos try...catch para manejar errores de base de datos y excepciones generales
try {
    // Instanciamos la conexión a la BD y la clase Producto
    $pdo = new DB();
    $producto = new Producto($pdo);

    // Obtenemos la acción del formulario POST, por defecto 'leer' si no viene especificada
    $accion = $_POST['accion'] ?? 'leer';

    // Usamos un switch para centralizar la lógica y manejar las diferentes acciones (Guardar, Modificar, Listar, Eliminar)
    switch ($accion) {
        // Caso para guardar un nuevo producto en la base de datos
        case 'Guardar':
            $producto->recibirDatos($_POST);
            if ($producto->validar()) {
                $producto->guardar();
                $response = ['success' => true, 'message' => 'Producto registrado correctamente.', 'accion' => 'Guardar'];
            } else {
                $response = ['success' => false, 'message' => 'Error de validación. Por favor, corrija los campos marcados.', 'errors' => $producto->errores, 'accion' => 'Guardar'];
            }
            break;

        // Caso para actualizar un producto existente en la base de datos
        case 'Modificar':
            $producto->recibirDatos($_POST);
            if ($producto->validar()) {
                $producto->actualizar();
                $response = ['success' => true, 'message' => 'Producto actualizado correctamente.', 'accion' => 'Modificar'];
            } else {
                $response = ['success' => false, 'message' => 'Error de validación. Por favor, corrija los campos.', 'errors' => $producto->errores, 'accion' => 'Modificar'];
            }
            break;

        // Caso para recuperar la lista completa de productos de la base de datos
        case 'Listar':
            $listaProductos = $producto->buscarTodos();
            $response = ['success' => true, 'data' => $listaProductos];
            break;

        // Caso para eliminar un producto de la base de datos usando su ID
        case 'Eliminar':
            if (!empty($_POST['id'])) {
                $producto->eliminar($_POST['id']);
                $response = ['success' => true, 'message' => 'Producto eliminado correctamente.'];
            } else {
                $response = ['success' => false, 'message' => 'No se proporcionó un ID para eliminar.'];
            }
            break;

        // Caso por defecto si la acción no coincide con ninguna de las anteriores
        default:
            $response = ['success' => false, 'message' => 'Acción no reconocida.'];
            break;
    }

// Captura específicamente errores de la base de datos (conexión, consultas, etc.)
} catch (PDOException $e) {
    $response = ['success' => false, 'message' => 'Error de Base de Datos: ' . $e->getMessage()];
// Captura cualquier otro error general del servidor
} catch (Exception $e) {
    $response = ['success' => false, 'message' => 'Error del Servidor: ' . $e->getMessage()];
}

// Enviamos la respuesta en formato JSON al cliente
echo json_encode($response);
?>