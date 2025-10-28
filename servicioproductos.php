<?php
class ProductoService {
    private $pdo;

    public function __construct() {
        // Datos de conexión a PostgreSQL
        $dsn = 'pgsql:host=localhost;port=5432;dbname=ws_crud_db';
        $user = 'postgres';
        $password = 'maria125'; // Cambia esto por tu contraseña real

        try {
            $this->pdo = new PDO($dsn, $user, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Evita problemas de codificación UTF-8 en SOAP
            throw new SoapFault('Server', utf8_encode('Error de conexión a la BD: ' . $e->getMessage()));
        }
    }

    // Crear producto
    public function crearProducto($nombre, $precio, $stock) {
        $sql = "INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nombre, $precio, $stock]);
        return "✅ Producto creado con éxito.";
    }

    // Leer producto
    public function leerProducto($id) {
        $sql = "SELECT * FROM productos WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $producto = $stmt->fetch(PDO::FETCH_ASSOC);
        return $producto ? $producto : ["error" => "Producto ID $id no encontrado."];
    }

    // Actualizar producto
    public function actualizarProducto($id, $nombre, $precio, $stock) {
        $sql = "UPDATE productos SET nombre=?, precio=?, stock=? WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nombre, $precio, $stock, $id]);
        return $stmt->rowCount() > 0 ? "Producto actualizado." : "Producto no encontrado.";
    }

    // Eliminar producto
    public function eliminarProducto($id) {
        $sql = "DELETE FROM productos WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0 ? " Producto eliminado." : "Producto no encontrado.";
    }
}

// Crear el servidor SOAP
$options = ['uri' => 'http://localhost/practica_grupo_a']; // URI corregida

try {
    $server = new SoapServer(null, $options);
    $server->setClass('ProductoService');
    $server->handle();
} catch (SoapFault $f) {
    echo $f->faultstring;
}
?>
