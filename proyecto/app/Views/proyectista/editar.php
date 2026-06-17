<?php
$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

$old = $old ?? [];
$proyectistaData = $proyectistaData ?? [];

$values = [
    'cedula' => htmlspecialchars($old['cedula'] ?? ($proyectistaData['cedula'] ?? '')),
    'nombre' => htmlspecialchars($old['nombre'] ?? ($proyectistaData['nombre'] ?? '')),
    'apellido' => htmlspecialchars($old['apellido'] ?? ($proyectistaData['apellido'] ?? '')),
    'correo' => htmlspecialchars($old['correo'] ?? ($proyectistaData['correo'] ?? '')),
    'telefono' => htmlspecialchars($old['telefono'] ?? ($proyectistaData['telefono'] ?? '')),
];
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3">Editar proyectista</h1>
            <p class="text-muted mb-0">Modifica los datos del proyectista seleccionado.</p>
        </div>
        <a href="?url=proyectista/index" class="btn btn-outline-secondary">Volver al listado</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="?url=proyectista/actualizar/<?= $proyectistaData['idProyectista'] ?>" method="post">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Cédula <span class="text-danger">*</span></label>
                        <input type="text" name="cedula" class="form-control" value="<?= $values['cedula'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Correo <span class="text-danger">*</span></label>
                        <input type="email" name="correo" class="form-control" value="<?= $values['correo'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" name="nombre" class="form-control" value="<?= $values['nombre'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Apellido <span class="text-danger">*</span></label>
                        <input type="text" name="apellido" class="form-control" value="<?= $values['apellido'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= $values['telefono'] ?>">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-amarillo">Actualizar proyectista</button>
                </div>
            </form>
        </div>
    </div>
</div>