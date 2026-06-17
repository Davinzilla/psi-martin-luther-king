<?php
$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3">Proyectistas</h1>
            <p class="text-muted mb-0">Gestión de proyectistas registrados en el sistema.</p>
        </div>
        <a href="?url=proyectista/crear" class="btn btn-verde">
            <i class="fa-solid fa-plus"></i> Nuevo proyectista
        </a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table-system">
                    <thead class="table-light">
                        <tr>
                            <th>Cédula</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($proyectistas)): ?>
                            <?php foreach ($proyectistas as $p): ?>
                                <tr class="<?= $p['activo'] ? '' : 'table-secondary text-muted' ?>">
                                    <td><?= htmlspecialchars($p['cedula']) ?></td>
                                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                                    <td><?= htmlspecialchars($p['apellido']) ?></td>
                                    <td><?= htmlspecialchars($p['correo']) ?></td>
                                    <td><?= htmlspecialchars($p['telefono'] ?? '') ?></td>
                                    <td>
                                        <?php if ($p['activo']): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="?url=proyectista/editar/<?= $p['idProyectista'] ?>" class="btn btn-sm btn-amarillo me-1" title="Editar">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <?php if ($p['activo']): ?>
                                            <a href="?url=proyectista/desactivar/<?= $p['idProyectista'] ?>" class="btn btn-sm btn-outline-warning me-1" title="Desactivar" onclick="return confirm('¿Desactivar este proyectista?');">
                                                <i class="fa-solid fa-ban"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="?url=proyectista/activar/<?= $p['idProyectista'] ?>" class="btn btn-sm btn-outline-success me-1" title="Activar">
                                                <i class="fa-solid fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No hay proyectistas registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>