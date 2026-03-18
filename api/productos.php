<?php
// api/productos.php
 
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');
 
require_once __DIR__ . '/../config/db.php';
 
$action = $_GET['action'] ?? '';
switch ($action) {
 
    case 'getBodegas':
        $pdo  = getConnection();
        $stmt = $pdo->query("SELECT id, nombre FROM bodegas ORDER BY nombre");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        break;
 
    case 'getSucursales':
        $bodegaId = (int) ($_GET['bodega_id'] ?? 0);
        if ($bodegaId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Bodega inválida.']);
            break;
        }
        $pdo  = getConnection();
        $stmt = $pdo->prepare("SELECT id, nombre FROM sucursales WHERE bodega_id = ? ORDER BY nombre");
        $stmt->execute([$bodegaId]);
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        break;
 
    case 'getMonedas':
        $pdo  = getConnection();
        $stmt = $pdo->query("SELECT id, codigo, nombre FROM monedas ORDER BY nombre");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        break;
 
    case 'getMateriales':
        $pdo  = getConnection();
        $stmt = $pdo->query("SELECT id, nombre FROM materiales ORDER BY nombre");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        break;
 
    case 'verificarCodigo':
        $codigo = trim($_GET['codigo'] ?? '');
        if ($codigo === '') {
            echo json_encode(['disponible' => false]);
            break;
        }
        $pdo  = getConnection();
        $stmt = $pdo->prepare("SELECT id FROM productos WHERE codigo = ?");
        $stmt->execute([$codigo]);
        echo json_encode(['disponible' => $stmt->rowCount() === 0]);
        break;
 
    case 'guardarProducto':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
            break;
        }
 
        $input       = json_decode(file_get_contents('php://input'), true);
        $codigo      = trim($input['codigo']      ?? '');
        $nombre      = trim($input['nombre']      ?? '');
        $bodegaId    = (int) ($input['bodega_id']   ?? 0);
        $sucursalId  = (int) ($input['sucursal_id'] ?? 0);
        $monedaId    = (int) ($input['moneda_id']   ?? 0);
        $precio      = $input['precio']             ?? '';
        $materiales  = $input['materiales']         ?? [];
        $descripcion = trim($input['descripcion']   ?? '');
 
        // Validaciones
        if ($codigo === '') { echo json_encode(['success' => false, 'message' => 'El código del producto no puede estar en blanco.']); break; }
        if (!preg_match('/^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]{5,15}$/', $codigo)) { echo json_encode(['success' => false, 'message' => 'El código del producto debe contener letras y números y tener entre 5 y 15 caracteres.']); break; }
        if ($nombre === '') { echo json_encode(['success' => false, 'message' => 'El nombre del producto no puede estar en blanco.']); break; }
        if (mb_strlen($nombre) < 2 || mb_strlen($nombre) > 50) { echo json_encode(['success' => false, 'message' => 'El nombre del producto debe tener entre 2 y 50 caracteres.']); break; }
        if ($bodegaId <= 0) { echo json_encode(['success' => false, 'message' => 'Debe seleccionar una bodega.']); break; }
        if ($sucursalId <= 0) { echo json_encode(['success' => false, 'message' => 'Debe seleccionar una sucursal para la bodega seleccionada.']); break; }
        if ($monedaId <= 0) { echo json_encode(['success' => false, 'message' => 'Debe seleccionar una moneda para el producto.']); break; }
        if ($precio === '') { echo json_encode(['success' => false, 'message' => 'El precio del producto no puede estar en blanco.']); break; }
        if (!preg_match('/^\d+(\.\d{1,2})?$/', $precio) || (float)$precio <= 0) { echo json_encode(['success' => false, 'message' => 'El precio del producto debe ser un número positivo con hasta dos decimales.']); break; }
        if (!is_array($materiales) || count($materiales) < 2) { echo json_encode(['success' => false, 'message' => 'Debe seleccionar al menos dos materiales para el producto.']); break; }
        if ($descripcion === '') { echo json_encode(['success' => false, 'message' => 'La descripción del producto no puede estar en blanco.']); break; }
        if (mb_strlen($descripcion) < 10 || mb_strlen($descripcion) > 1000) { echo json_encode(['success' => false, 'message' => 'La descripción del producto debe tener entre 10 y 1000 caracteres.']); break; }
 
        $pdo = getConnection();
 
        // Verificar unicidad
        $stmtCheck = $pdo->prepare("SELECT id FROM productos WHERE codigo = ?");
        $stmtCheck->execute([$codigo]);
        if ($stmtCheck->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'El código del producto ya está registrado.']);
            break;
        }
 
        // Insertar
        try {
            $pdo->beginTransaction();
 
            $stmtIns = $pdo->prepare(
                "INSERT INTO productos (codigo, nombre, bodega_id, sucursal_id, moneda_id, precio, descripcion)
                 VALUES (?, ?, ?, ?, ?, ?, ?) RETURNING id"
            );
            $stmtIns->execute([$codigo, $nombre, $bodegaId, $sucursalId, $monedaId, (float)$precio, $descripcion]);
            $productoId = $stmtIns->fetchColumn();
 
            $stmtMat = $pdo->prepare("INSERT INTO producto_material (producto_id, material_id) VALUES (?, ?)");
            foreach ($materiales as $matId) {
                $stmtMat->execute([$productoId, (int)$matId]);
            }
 
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Producto registrado exitosamente.', 'id' => $productoId]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Error al guardar: ' . $e->getMessage()]);
        }
        break;
 
    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Acción no encontrada.']);
        break;
}