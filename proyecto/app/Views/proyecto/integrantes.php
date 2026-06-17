<?php
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3">Proyectistas del proyecto</h1>
            <p class="text-muted mb-0">Proyecto: <?= htmlspecialchars($proyecto['titulo']) ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="?url=proyecto/editar/<?= $proyecto['idProyecto'] ?>" class="btn btn-outline-secondary">Gestionar proyectistas</a>
            <a href="?url=proyecto/index" class="btn btn-outline-secondary">Volver a proyectos</a>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table-system">
                    <thead class="table-light">
                        <tr>
                            <th>Cédula</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($integrantes)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">No hay proyectistas asignados a este proyecto.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($integrantes as $integrante): ?>
                                <tr>
                                    <td><?= htmlspecialchars($integrante['cedula']) ?></td>
                                    <td><?= htmlspecialchars($integrante['nombre']) ?></td>
                                    <td><?= htmlspecialchars($integrante['apellido']) ?></td>
                                    <td><?= htmlspecialchars($integrante['correo']) ?></td>
                                    <td><?= htmlspecialchars($integrante['telefono']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="?url=proyectista/index" class="btn btn-sm btn-outline-primary">
            <i class="fa-solid fa-user-graduate"></i> Ir al módulo de proyectistas
        </a>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>