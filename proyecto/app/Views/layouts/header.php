<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema PSI-MLK</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { display: flex; background-color: #f4f6f9; min-height: 100vh; }
        .sidebar { width: 260px; background-color: #0b2545; color: #fff; display: flex; flex-direction: column; justify-content: space-between; flex-shrink: 0; }
        .sidebar-brand { padding: 20px; font-size: 16px; font-weight: bold; border-bottom: 1px solid #134074; text-align: center; background: #081c33; letter-spacing: 0.5px; }
        .sidebar-menu { list-style: none; padding: 15px 0; flex-grow: 1; overflow-y: auto; }
        .sidebar-menu li a { display: flex; align-items: center; padding: 11px 22px; color: #b3c5d7; text-decoration: none; font-size: 13px; transition: all 0.2s; }
        .sidebar-menu li a i { margin-right: 12px; width: 20px; text-align: center; font-size: 14px; }
        .sidebar-menu li a:hover, .sidebar-menu li.active a { color: #fff; background-color: #134074; border-left: 4px solid #00b4d8; }
        .sidebar-logout { padding: 15px 20px; border-top: 1px solid #1f517f; background: #13293f; }
        .sidebar-logout a { color: #ff7b72; text-decoration: none; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 500; }
        .main-wrapper { flex-grow: 1; display: flex; flex-direction: column; min-height: 100vh; overflow: hidden; }
        .navbar { height: 60px; background: #fff; display: flex; align-items: center; justify-content: flex-end; padding: 0 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); flex-shrink: 0; }
        .user-profile { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #334155; font-weight: 500; }
        .content-body { padding: 25px; flex-grow: 1; overflow-y: auto; }
        .sidebar-menu { margin-bottom: 0; }

        /* Botones personalizados */
        .btn-morado { background: #7c3aed; border-color: #7c3aed; color: #fff; }
        .btn-morado:hover, .btn-morado:focus { background: #6d28d9; border-color: #6d28d9; color: #fff; }
        .btn-naranja { background: #f97316; border-color: #f97316; color: #fff; }
        .btn-naranja:hover, .btn-naranja:focus { background: #ea580c; border-color: #ea580c; color: #fff; }
        .btn-verde { background: #16a34a; border-color: #16a34a; color: #fff; }
        .btn-verde:hover, .btn-verde:focus { background: #15803d; border-color: #15803d; color: #fff; }
        .btn-amarillo { background: #facc15; border-color: #facc15; color: #111827; }
        .btn-amarillo:hover, .btn-amarillo:focus { background: #eab308; border-color: #eab308; color: #111827; }
        .btn-azul { background: #2563eb; border-color: #2563eb; color: #fff; }
        .btn-azul:hover, .btn-azul:focus { background: #1d4ed8; border-color: #1d4ed8; color: #fff; }

        /* Tabla unificada (estilo Dashboard como referencia) */
        .table-system { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        .table-system thead th { color: #6b7280; font-weight: 600; padding: 14px 16px; text-align: left; font-size: 0.95rem; border: none; background: transparent; }
        .table-system tbody td { background: #f8fafc; border: none; padding: 18px 16px; color: #334155; vertical-align: middle; }
        .table-system tbody td strong { color: #0f172a; }
        .table-system tbody tr td:first-child { border-top-left-radius: 16px; border-bottom-left-radius: 16px; }
        .table-system tbody tr td:last-child { border-top-right-radius: 16px; border-bottom-right-radius: 16px; }
        .table-system tbody tr:hover td { background: #f1f5f9; }

        /* Badges de estado */
        .badge-status { display: inline-flex; align-items: center; justify-content: center; padding: 7px 12px; border-radius: 999px; font-weight: 600; font-size: 0.82rem; }
        .badge-status.activo { background: #dcfce7; color: #166534; }
        .badge-status.finalizado { background: #e0f2fe; color: #0369a1; }
        .badge-status.suspendido { background: #fef3c7; color: #92400e; }
        .badge-status.aprobado { background: #ede9fe; color: #5b21b6; }
        .badge-status.rechazado { background: #fee2e2; color: #991b1b; }

        /* Card estandarizado */
        .card-system { background: #ffffff; border-radius: 22px; box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08); border: none; }
    </style>
</head>
<body>
