# Documentación Técnica del Sistema PSI-MLK
## Sistema de Gestión de Proyectos Sociotecnológicos

---

# 1. ARQUITECTURA MVC

## 1.1 ¿Qué es MVC?

El sistema está construido bajo el patrón **Modelo-Vista-Controlador (MVC)**. Este patrón separa la lógica del negocio en tres componentes independientes que interactúan entre sí.

### Modelo (Model)
**Archivo:** `app/Models/*.php`

**Responsabilidad:** Gestiona los datos y las reglas del negocio. Se comunica directamente con la base de datos mediante consultas SQL con PDO.

**Ejemplo real:** `app/Models/Proyecto.php`
- `obtenerTodos()` → Consulta todos los proyectos con LEFT JOIN a línea de investigación
- `guardar($datos)` → Inserta un nuevo proyecto
- `actualizar($id, $datos)` → Modifica un proyecto existente

**Características:**
- Cada modelo representa una entidad del sistema (Proyecto, Proyectista, etc.)
- Usa PDO con prepared statements para seguridad
- No contiene HTML ni lógica de presentación

### Vista (View)
**Archivo:** `app/Views/*.php`

**Responsabilidad:** Muestra la interfaz de usuario. Solo contiene HTML, CSS, JavaScript y variables PHP que recibe del controlador.

**Ejemplo real:** `app/Views/proyecto/listar.php`
- Recibe `$proyectos` del controlador
- Renderiza una tabla con los datos
- No realiza consultas SQL ni lógica de negocio

**Características:**
- Usa Bootstrap 5 para estilos
- Font Awesome para iconografía
- No contiene lógica de negocio compleja
- Solo muestra datos que recibe del controlador

### Controlador (Controller)
**Archivo:** `app/Controllers/*.php`

**Responsabilidad:** Recibe las peticiones del usuario, coordina la lógica entre el modelo y la vista, y decide qué respuesta enviar.

**Ejemplo real:** `app/Controllers/ProyectoController.php`
- `index()` → Obtiene proyectos del modelo y carga la vista de listado
- `guardar()` → Valida datos POST, guarda con el modelo, redirige
- `editar($id)` → Obtiene proyecto por ID, carga vista con datos precargados

**Características:**
- Valida datos de entrada
- Decide qué modelo llamar
- Decide qué vista cargar
- Maneja mensajes de éxito/error en sesión

## 1.2 Diagrama de Flujo MVC

```
USUARIO (Navegador)
    │
    ▼
public/index.php ────► Router
    │                     │
    │               Lee $_GET['url']
    │               Ej: "proyecto/crear"
    │                     │
    │                     ▼
    │          Instancia ProyectoController
    │          Llama a método crear()
    │                     │
    │                     ▼
    │          ProyectoController::crear()
    │                     │
    │          ┌──────────┼──────────┐
    │          ▼                     ▼
    │   Modelo:                Vista:
    │   LineaInvestigacion     crear.php
    │   → obtenerTodos()       ← recibe $lineas
    │          │                     │
    │          ▼                     ▼
    │   MySQL (BD)              HTML + Bootstrap
    │          │                     │
    │          └──────────┬──────────┘
    │                     ▼
    │          Se renderiza la vista
    │          con los datos del modelo
    │                     │
    └─────────────────────┘
    USUARIO ve el formulario
```

## 1.3 Ciclo de una Petición

1. **El usuario hace clic** en "Nuevo proyecto" → `?url=proyecto/crear`
2. **public/index.php** captura la URL, divide en controlador=`proyecto`, método=`crear`
3. **Instancia** `App\Controllers\ProyectoController`
4. **Ejecuta** `$controller->crear()`
5. **El controlador** llama a `$this->lineaInvestigacion->obtenerTodos()`
6. **El modelo** ejecuta `SELECT * FROM linea_investigacion` con PDO
7. **MySQL** devuelve los resultados
8. **El modelo** retorna un array asociativo al controlador
9. **El controlador** hace `include 'Views/proyecto/crear.php'`
10. **La vista** recibe `$lineas` y genera HTML con Bootstrap
11. **El usuario ve** el formulario con el select de líneas de investigación

---

# 2. MÓDULOS DEL SISTEMA

## 2.1 Módulo de Login y Autenticación

### Objetivo
Controlar el acceso al sistema mediante credenciales de usuario.

### Archivos involucrados
- **Controlador:** `LoginController.php` (autenticar)
- **Modelo:** `LoginModel.php` (verificarCredenciales)
- **Vista:** `login.php`
- **Router:** `public/index.php` (líneas 41-46, protección de rutas)

### Tablas utilizadas
- `usuario` (idUsuario, cedula, nombre, apellido, correo, clave, estado)

### Flujo de funcionamiento
1. El usuario accede al sistema sin sesión → redirige a `?url=login/index`
2. Ingresa usuario/correo y contraseña
3. `LoginController::autenticar()` recibe POST
4. `LoginModel::verificarCredenciales()` busca en tabla `usuario` donde `correo = :usuario`
5. Verifica la contraseña con `password_verify()` (hash bcrypt)
6. Si es correcto: guarda datos en `$_SESSION['user']` y redirige al home
7. Si es incorrecto: mensaje de error en sesión, redirige al login

### Preguntas de defensa

**Profesor: ¿Cómo se protege la contraseña?**
> "La contraseña se almacena con hash bcrypt generado por `password_hash()`. Al iniciar sesión, usamos `password_verify()` para comparar. Esto significa que aunque alguien acceda a la base de datos, no puede obtener las contraseñas originales porque están encriptadas de forma irreversible."

**Profesor: ¿Qué pasa si no hay sesión?**
> "El router en `public/index.php` tiene una lista blanca de controladores públicos (`login`). Si el usuario intenta acceder a cualquier otro módulo sin estar autenticado, es redirigido automáticamente al login."

---

## 2.2 Módulo de Proyectos

### Objetivo
Gestionar el registro, consulta, modificación y eliminación de proyectos sociotecnológicos.

### Archivos involucrados
- **Controlador:** `ProyectoController.php` (index, crear, guardar, editar, actualizar, eliminar)
- **Modelo:** `Proyecto.php`, `LineaInvestigacion.php`, `Proyectista.php`
- **Vistas:** `proyecto/listar.php`, `proyecto/crear.php`, `proyecto/editar.php`, `proyecto/integrantes.php`
- **Modelo adicional:** `ComunidadModel.php` (para el select de comunidades)

### Tablas utilizadas
- `proyecto` (idProyecto, titulo, objetivoGeneral, descripción, idLineaInvestigacion, trayecto, tutor, docenteFormador, comunidad, fechaInicio, fechaFin, estado)
- `linea_investigacion` (idLineaInvestigacion, nombre, descripcion)
- `proyecto_proyectista` (id, idProyecto, idProyectista)

### Funcionalidades principales
- **Listar proyectos** con filtro por estado (Activo, Finalizado, Suspendido, Aprobado, Rechazado)
- **Crear proyecto** con campos académicos y selección de proyectistas existentes
- **Editar proyecto** con gestión de proyectistas (agregar/quitar, máximo 5)
- **Eliminar proyecto** con confirmación
- **Desvincular proyectista** de un proyecto sin eliminar al proyectista

### Validaciones implementadas
- Título, objetivo general, comunidad, fecha de inicio, trayecto y línea de investigación son obligatorios
- Estado y trayecto deben estar dentro de los valores permitidos
- Máximo 5 proyectistas por proyecto
- Un proyectista no puede estar en dos proyectos simultáneamente

### Flujo de creación de proyecto
1. Usuario va a `?url=proyecto/crear`
2. Controlador carga líneas de investigación, proyectistas activos y comunidades
3. Usuario llena el formulario y selecciona proyectistas del listado
4. Al enviar, controlador valida los datos
5. Guarda el proyecto en tabla `proyecto`
6. Para cada proyectista seleccionado: verifica que no tenga otro proyecto, crea registro en `proyecto_proyectista`
7. Redirige al listado con mensaje de éxito

### Preguntas de defensa

**Profesor: ¿Cómo se relacionan los proyectistas con los proyectos?**
> "Usamos la tabla intermedia `proyecto_proyectista` con los campos `idProyecto` e `idProyectista`. Esto es una relación muchos-a-muchos normalizada: un proyecto puede tener varios proyectistas (máximo 5) y un proyectista puede estar en un solo proyecto a la vez."

**Profesor: ¿Cómo evitas duplicidad de proyectistas?**
> "Los proyectistas se registran una sola vez en el módulo independiente de Proyectistas. Al crear un proyecto, solo se seleccionan de un listado de proyectistas existentes. No se crean nuevos proyectistas desde el formulario de proyectos. Esto evita la duplicidad."

---

## 2.3 Módulo de Proyectistas

### Objetivo
Gestión independiente de proyectistas (estudiantes) del sistema, con registro único que evita duplicidad de datos.

### Archivos involucrados
- **Controlador:** `ProyectistaController.php` (index, crear, guardar, editar, actualizar, desactivar, activar)
- **Modelo:** `Proyectista.php`
- **Vistas:** `proyectista/listar.php`, `proyectista/crear.php`, `proyectista/editar.php`

### Tablas utilizadas
- `proyectista` (idProyectista, cedula UNIQUE, nombre, apellido, correo UNIQUE, telefono, activo)
- `proyecto_proyectista` (para conocer la relación con proyectos)

### Funcionalidades principales
- **Listar proyectistas** con indicador de estado Activo/Inactivo
- **Registrar proyectista** con validación de unicidad (cédula y correo únicos)
- **Editar proyectista** con preservación de datos
- **Desactivar proyectista** (no se elimina físicamente) - solo si no tiene proyectos asignados
- **Activar proyectista** para reincorporarlo al sistema

### Validaciones
- Cédula, nombre, apellido y correo son obligatorios
- No se permiten cédulas o correos duplicados
- No se puede desactivar un proyectista que tiene proyectos asignados

### Preguntas de defensa

**Profesor: ¿Por qué tienes un módulo separado para proyectistas?**
> "Porque el proyectista es una entidad independiente del proyecto. Antes se creaban desde el formulario de proyectos, lo que generaba duplicidad de datos. Separarlo permite registrar una sola vez los datos personales y luego asociarlos a proyectos mediante la tabla intermedia."

**Profesor: ¿Qué significa el campo 'activo'?**
> "El campo `activo` nos permite desactivar un proyectista sin eliminarlo de la base de datos. Esto es importante porque si elimináramos un proyectista que tiene proyectos asociados, perderíamos la integridad referencial. Al desactivarlo, se oculta de los listados pero los datos históricos se conservan."

---

## 2.4 Módulo de Comunidades

### Objetivo
Gestionar las comunidades asociadas a los proyectos sociotecnológicos.

### Archivos involucrados
- **Controlador:** Métodos dentro de `ProyectoController.php` (comunidades_index, comunidades_crear, comunidades_guardar, comunidades_editar, comunidades_eliminar)
- **Modelo:** `ComunidadModel.php`
- **Vistas:** `comunidades/comunidades.php`, `comunidades/insertar.php`, `comunidades/editar.php`

### Tablas utilizadas
- `comunidades` (id, nombre, direccion, tipo_comunidad)

### Funcionalidades
- Listado de comunidades con tipo y dirección
- Crear, editar y eliminar comunidades
- Las comunidades alimentan el select en el formulario de proyectos

---

## 2.5 Módulo de Diagnósticos

### Objetivo
Gestionar diagnósticos iniciales de los proyectos.

### Archivos involucrados
- **Controlador:** `DiagnasticoController.php`
- **Modelo:** `Diagnostico.php`
- **Vistas:** `dashboard.php` (ruta pendiente de desarrollo específico)

### Tablas utilizadas
- `diagnostico` (estructura pendiente de verificar en el SQL)

---

## 2.6 Módulo de Home (Dashboard)

### Objetivo
Mostrar un resumen visual del sistema con métricas clave.

### Archivos involucrados
- **Controlador:** `HomeController.php`
- **Modelos:** `Proyecto.php`, `Proyectista.php`
- **Vista:** `dashboard.php`

### Métricas mostradas
- Total de proyectos registrados
- Proyectos activos
- Proyectistas activos
- Comunidades activas
- Lista de proyectos recientes (últimos 5)

---

# 3. ESTRUCTURA DE LA BASE DE DATOS

## 3.1 Tablas del Sistema

### Tabla: `proyecto`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| idProyecto | INT (PK) | Identificador único |
| titulo | VARCHAR(255) | Título del proyecto |
| objetivoGeneral | TEXT | Objetivo general |
| descripcion | TEXT | Descripción del proyecto |
| idLineaInvestigacion | INT (FK) | Línea de investigación asociada |
| trayecto | VARCHAR(100) | Trayecto (I, II, III, IV) |
| tutor | VARCHAR(255) | Tutor académico |
| docenteFormador | VARCHAR(255) | Docente formador |
| comunidad | VARCHAR(255) | Comunidad vinculada |
| fechaInicio | DATE | Fecha de inicio |
| fechaFin | DATE | Fecha de finalización |
| estado | VARCHAR(50) | Activo, Finalizado, Suspendido, Aprobado, Rechazado |
| created_at | TIMESTAMP | Fecha de registro |

### Tabla: `proyectista`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| idProyectista | INT (PK) | Identificador único |
| cedula | VARCHAR(50) **UNIQUE** | Cédula de identidad |
| nombre | VARCHAR(255) | Nombre |
| apellido | VARCHAR(255) | Apellido |
| correo | VARCHAR(255) **UNIQUE** | Correo electrónico |
| telefono | VARCHAR(100) | Teléfono |
| activo | TINYINT(1) | 1=Activo, 0=Inactivo |
| created_at | TIMESTAMP | Fecha de registro |

### Tabla: `proyecto_proyectista`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (PK) | Identificador único |
| idProyecto | INT (FK → proyecto) | Proyecto asociado |
| idProyectista | INT (FK → proyectista) | Proyectista asociado |
| created_at | TIMESTAMP | Fecha de asignación |
| **UNIQUE** | (idProyecto, idProyectista) | Evita duplicados |

### Tabla: `linea_investigacion`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| idLineaInvestigacion | INT (PK) | Identificador único |
| nombre | VARCHAR(255) | Nombre de la línea |
| descripcion | TEXT | Descripción |
| created_at | TIMESTAMP | Fecha de registro |

### Tabla: `comunidades`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | INT (PK) | Identificador único |
| nombre | VARCHAR(255) | Nombre de la comunidad |
| direccion | VARCHAR(255) | Dirección |
| tipo_comunidad | VARCHAR(100) | Urbana, Rural, etc. |
| created_at | TIMESTAMP | Fecha de registro |

### Tabla: `usuario`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| idUsuario | INT (PK) | Identificador único |
| cedula | VARCHAR(50) | Cédula del usuario |
| nombre | VARCHAR(255) | Nombre |
| apellido | VARCHAR(255) | Apellido |
| correo | VARCHAR(255) **UNIQUE** | Correo electrónico |
| clave | VARCHAR(255) | Hash bcrypt de la contraseña |
| estado | VARCHAR(20) | Activo, Inactivo |
| created_at | TIMESTAMP | Fecha de registro |

## 3.2 Relaciones entre Tablas

```
proyecto ──── idLineaInvestigacion ────► linea_investigacion
    │                                        (1 proyecto tiene 1 línea)
    │
    └───► proyecto_proyectista ◄─── proyectista
         (1 proyecto N proyectistas)
         (1 proyectista 1 proyecto)
```

**Reglas de negocio en BD:**
- `proyectista.cedula` es UNIQUE → no puede haber dos personas con la misma cédula
- `proyectista.correo` es UNIQUE → no puede haber dos personas con el mismo correo
- `proyecto_proyectista` tiene UNIQUE(idProyecto, idProyectista) → un proyectista no puede estar dos veces en el mismo proyecto
- FK en `proyecto_proyectista` con ON DELETE CASCADE → si se elimina un proyecto o proyectista, la relación se elimina automáticamente

---

# 4. DECISIONES DE DISEÑO

## 4.1 ¿Por qué tabla intermedia proyecto_proyectista?

En lugar de guardar el `idProyecto` directamente en la tabla `proyectista` (relación 1 a N), usamos una tabla intermedia porque:
- Un proyecto puede tener varios proyectistas
- Originalmente se consideró que un proyectista podría estar en varios proyectos (aunque ahora se limitó a 1)
- La tabla intermedia es más flexible y normalizada

## 4.2 ¿Por qué desactivación lógica y no eliminación?

El campo `activo` en `proyectista` permite:
- No perder datos históricos
- Mantener integridad referencial con proyectos pasados
- Recuperar un proyectista si fue desactivado por error
- Cumplir con la regla de negocio: no eliminar datos personales

## 4.3 ¿Por qué máximo 5 proyectistas?

Es una regla de negocio definida académicamente. Se implementa como constante `MAX_PROYECTISTAS = 5` en el controlador, lo que permite cambiar el límite fácilmente.

## 4.4 ¿Por qué Bootstrap y no otro framework?

- Bootstrap es el framework CSS más conocido y documentado
- El equipo lo conoce por las materias previas
- Permite crear interfaces responsivas rápidamente
- No requiere configuración compleja (CDN)

---

# 5. GUÍA PARA LA DEFENSA DEL SISTEMA

## 5.1 Cómo funciona el Login

### Flujo técnico
1. `public/index.php` detecta que no hay sesión activa y redirige a `?url=login/index`
2. `LoginController::index()` carga la vista `login.php`
3. El usuario envía credenciales por POST a `?url=login/autenticar`
4. `LoginController::autenticar()` recibe los datos
5. Llama a `LoginModel::verificarCredenciales($usuario, $clave)`
6. El modelo ejecuta: `SELECT * FROM usuario WHERE correo = :usuario LIMIT 1`
7. Si encuentra usuario, verifica la contraseña con `password_verify($clave, $usuario['clave'])`
8. Si es correcto: guarda `$_SESSION['user']` con id, nombre y correo; redirige al home
9. Si es incorrecto: guarda mensaje de error en sesión; redirige al login

### Medidas de seguridad
- Contraseñas almacenadas con hash bcrypt
- Prepared statements para evitar inyección SQL
- Protección de rutas en router: si no hay sesión, solo se permite acceso a controlador `login`

### Lo que puede preguntar el profesor:
**¿Cómo almacenas las contraseñas?**
> "Usamos `password_hash()` con algoritmo bcrypt, que genera un hash de 60 caracteres. Es el estándar actual de PHP para almacenamiento seguro de contraseñas."

**¿Qué pasa si alguien intenta acceder sin autenticarse?**
