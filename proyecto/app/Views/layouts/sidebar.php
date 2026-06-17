<div class="sidebar">
    <div>
        <div class="sidebar-brand">
            <i class="fa-solid fa-layer-group"></i> Sistema PSI - MLK
        </div>
        <ul class="sidebar-menu">
            <?php
            $currentUrl = $_GET['url'] ?? '';
            
            // Función helper para detectar url activa
            $isActive = function($urlPattern) use ($currentUrl) {
                return (strpos($currentUrl, $urlPattern) === 0);
            };
            
            $isProyectoUrl = $isActive('proyecto/') && !$isActive('proyecto/comunidades_');
            $isProyectistaUrl = $isActive('proyectista');
            $isComunidadUrl = $isActive('proyecto/comunidades_');
            $isDiagnosticoUrl = $isActive('diagnostico');
            $isUsuarioUrl = $isActive('usuario');
            $isRolesUrl = $isActive('roles');
            ?>
            <li class="<?= (!isset($_GET['url']) || $_GET['url'] === 'home/index') ? 'active' : '' ?>">
                <a href="?url=home/index"><i class="fa-solid fa-house"></i> Inicio</a>
            </li>
            <li class="<?= $isProyectoUrl ? 'active' : '' ?>">
                <a href="?url=proyecto/index"><i class="fa-solid fa-folder-open"></i> Proyectos</a>
            </li>
            <li class="<?= $isProyectistaUrl ? 'active' : '' ?>">
                <a href="?url=proyectista/index"><i class="fa-solid fa-user-graduate"></i> Proyectistas</a>
            </li>
            <li class="<?= $isComunidadUrl ? 'active' : '' ?>">
                <a href="?url=proyecto/comunidades_index"><i class="fa-solid fa-building"></i> Comunidades</a>
            </li>
            <li class="<?= $isDiagnosticoUrl ? 'active' : '' ?>">
                <a href="?url=diagnostico/index"><i class="fa-solid fa-file-invoice"></i> Diagnósticos</a>
            </li>
            <li class="section-label">Seguridad</li>
            <li class="<?= $isUsuarioUrl ? 'active' : '' ?>">
                <a href="?url=usuario/index"><i class="fa-solid fa-users"></i> Usuarios</a>
            </li>
            <li class="<?= $isRolesUrl ? 'active' : '' ?>">
                <a href="?url=roles/index"><i class="fa-solid fa-user-shield"></i> Roles</a>
            </li>
            <li class="section-label">Configuración</li>
            <li class="<?= $isActive('lineaInvestigacion') ? 'active' : '' ?>">
                <a href="?url=lineaInvestigacion/index"><i class="fa-solid fa-graduation-cap"></i> Líneas de Investigación</a>
            </li>
            <li class="<?= $isActive('configuracion') ? 'active' : '' ?>">
                <a href="?url=configuracion/index"><i class="fa-solid fa-sliders"></i> Configuración</a>
            </li>
        </ul>
    </div>
    <div class="sidebar-logout">
        <?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
        <?php if (!empty($_SESSION['user'])): ?>
            <a href="?url=auth/logout"><i class="fa-solid fa-power-off"></i> Salir</a>
        <?php else: ?>
            <a href="?url=login/index"><i class="fa-solid fa-right-to-bracket"></i> Iniciar sesión</a>
        <?php endif; ?>
    </div>
</div>

<div class="main-wrapper">
    <div class="navbar">
        <div class="user-profile">
            <i class="fa-regular fa-bell" style="margin-right: 15px; color: #64748b; cursor:pointer;"></i>
            <i class="fa-regular fa-circle-user" style="font-size: 16px;"></i>
            <span><?= htmlspecialchars($_SESSION['user']['nombre'] ?? 'Coordinador PSI') ?></span>
            <i class="fa-solid fa-chevron-down" style="font-size: 10px; color: #94a3b8;"></i>
        </div>
    </div>
    <div class="content-body">
