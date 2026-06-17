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
            <h1 class="h3">Proyectos</h1>
            <p class="text-muted mb-0">Administración de proyectos registrados en el sistema.</p>
        </div>
        <a href="?url=proyecto/crear" class="btn btn-morado">Nuevo proyecto</a>
    </div>

    <form class="row g-3 align-items-end mb-4" method="get" action="?url=proyecto/index">
        <input type="hidden" name="url" value="proyecto/index">
        <div class="col-auto">
            <label class="form-label">Filtrar por estado</label>
            <select name="estado" class="form-select">
                <option value="">Todos los estados</option>
                <?php foreach ($estados as $estado): ?>
                    <option value="<?= htmlspecialchars($estado) ?>" <?= $estadoSeleccionado === $estado ? 'selected' : '' ?>><?= htmlspecialchars($estado) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-verde">Filtrar</button>
            <a href="?url=proyecto/index" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card-system p-3">
        <div class="table-responsive">
            <table class="table-system">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Comunidad</th>
                        <th>Línea de Investigación</th>
                        <th>Trayecto</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Estado</th>
                        <th class="text-center">Proyectistas</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($proyectos)): ?>
                        <tr>
                            <td colspan="10" class="text-center py-4">No hay proyectos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($proyectos as $proyecto): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars(sprintf('PSI%03d', $proyecto['idProyecto'])) ?></strong></td>
                                <td><?= htmlspecialchars($proyecto['titulo']) ?></td>
                                <td><?= htmlspecialchars($proyecto['comunidad']) ?></td>
                                <td><?= htmlspecialchars($proyecto['lineaInvestigacion']) ?></td>
                                <td><?= htmlspecialchars($proyecto['trayecto']) ?></td>
                                <td><?= $proyecto['fechaInicio'] ? htmlspecialchars(date('d/m/Y', strtotime($proyecto['fechaInicio']))) : '-' ?></td>
                                <td><?= $proyecto['fechaFin'] ? htmlspecialchars(date('d/m/Y', strtotime($proyecto['fechaFin']))) : '-' ?></td>
                                <td>
                                    <?php $estadoClass = strtolower($proyecto['estado']); ?>
                                    <span class="badge-status <?= htmlspecialchars($estadoClass) ?>"><?= htmlspecialchars($proyecto['estado']) ?></span>
                                </td>
                                <td class="text-center"><?= intval($proyecto['cantidadIntegrantes'] ?? 0) ?></td>
                                <td class="text-center">
                                    <a href="?url=proyecto/editar/<?= $proyecto['idProyecto'] ?>" class="btn btn-sm btn-amarillo me-1"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <a href="?url=proyecto/eliminar/<?= $proyecto['idProyecto'] ?>" class="btn btn-sm btn-danger me-1" onclick="return confirm('¿Eliminar este proyecto?');"><i class="fa-solid fa-trash"></i></a>
                                    <a href="?url=proyecto/editar/<?= $proyecto['idProyecto'] ?>" class="btn btn-sm btn-azul"><i class="fa-regular fa-eye"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>