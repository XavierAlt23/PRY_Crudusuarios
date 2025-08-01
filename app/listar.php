<?php
require_once '../conexion/db.php';

$sql = "SELECT * FROM usuarios";
$stmt = $conn->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-people-fill me-2"></i>
                Sistema de Usuarios
            </span>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 text-primary">
                <i class="bi bi-list-ul me-2"></i>
                Lista de Usuarios
            </h1>
            <a href="./crear.php" class="btn btn-success">
                <i class="bi bi-person-plus me-1"></i>
                Agregar Usuario
            </a>
        </div>

        <!-- Users Table Card -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-table me-2"></i>
                    Usuarios Registrados
                    <span class="badge bg-primary ms-2"><?php echo count($usuarios); ?></span>
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($usuarios)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h5 class="text-muted mt-3">No hay usuarios registrados</h5>
                        <p class="text-muted">Agrega el primer usuario para comenzar</p>
                        <a href="./crear.php" class="btn btn-primary">
                            <i class="bi bi-person-plus me-1"></i>
                            Agregar Usuario
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th scope="col">
                                        <i class="bi bi-hash me-1"></i>
                                        ID
                                    </th>
                                    <th scope="col">
                                        <i class="bi bi-person me-1"></i>
                                        Nombre
                                    </th>
                                    <th scope="col">
                                        <i class="bi bi-envelope me-1"></i>
                                        Email
                                    </th>
                                    <th scope="col">
                                        <i class="bi bi-calendar me-1"></i>
                                        Edad
                                    </th>
                                    <th scope="col" class="text-center">
                                        <i class="bi bi-gear me-1"></i>
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <tr>
                                        <td class="fw-bold text-primary"><?php echo htmlspecialchars($usuario['id']); ?></td>
                                        <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                        <td>
                                            <i class="bi bi-envelope-fill text-muted me-1"></i>
                                            <?php echo htmlspecialchars($usuario['email']); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo htmlspecialchars($usuario['edad']); ?> años
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="./editar.php?id=<?php echo $usuario['id']; ?>" 
                                                   class="btn btn-outline-warning btn-sm" 
                                                   title="Editar usuario">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="./eliminar.php?id=<?php echo $usuario['id']; ?>" 
                                                   class="btn btn-outline-danger btn-sm" 
                                                   title="Eliminar usuario"
                                                   onclick="return confirm('¿Estás seguro de que deseas eliminar este usuario?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 py-4 bg-dark text-light text-center">
        <div class="container">
            <p class="mb-0">
                <i class="bi bi-c-circle me-1"></i>
                Sistema de Gestión de Usuarios
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>