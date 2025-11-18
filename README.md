## 🧱 Estándares de Nomenclatura y Estructura (Laravel)

Este proyecto sigue una convención estandarizada para mantener el código limpio, consistente y fácil de mantener.  
A continuación se detallan las reglas principales:

---

### 📁 1. Estructura general del proyecto
app/
├── Http/
│ ├── Controllers/
│ └── Middleware/
├── Models/
├── Services/
├── Helpers/
database/
├── migrations/
├── seeders/
routes/
├── api.php
└── web.php
resources/
├── views/
└── lang/

---

###  2. Nombres de tablas (Base de datos)
- **Formato:** `snake_case` y **plural**.  
- **Prefijo de relación:** cuando es una tabla pivote o de relación, usar `entidad1_entidad2`.

**Ejemplos:**
- `usuarios`
- `personas`
- `roles`
- `usuarios_roles`

**Llaves primarias y foráneas:**
- Llave primaria: `id_[nombre_tabla]`
- Llave foránea: `id_[tabla_relacionada]`

**Ejemplo:**
```sql
id_usuario
id_rol


### 3. Modelos (Eloquent)

-Formato: PascalCase y singular.

-Coinciden con el nombre de la tabla en plural.

**Ejemplos:**

class Usuarios extends Model {}

*asi mismo controladores, etc*

5. Rutas

Formato: kebab-case (minúsculas, con guiones).

Prefijos: se agrupan por módulo o entidad.

Ejemplo en routes/api.php:

Route::prefix('usuarios')->group(function () {
    Route::get('/', [UsuarioControlador::class, 'index']);
    Route::post('/', [UsuarioControlador::class, 'store']);
    Route::get('{id_usuario}', [UsuarioControlador::class, 'show']);
});


6. Variables y atributos

Formato: snake_case

Evitar abreviaturas innecesarias.

Atributos de modelo: deben coincidir con los campos de la tabla.

Ejemplo:

$nombre_completo;
$fecha_nacimiento;
$id_usuario;

7. Funciones y métodos

Formato: camelCase

Verbos al inicio para indicar acción.

Si el método es de acción del controlador, debe ser descriptivo.

Ejemplos:

public function obtenerUsuariosActivos() {}
public function generarReporteMensual() {}



8. Migraciones

Formato de archivo: fecha_create_nombre_tabla_table.php

Nombre de clase: CreateNombreTablaTable (PascalCase y singular en “Table”).

Ejemplo:

2025_01_01_000000_create_usuarios_table.php

class CreateUsuariosTable extends Migration

9.Comentarios y documentación

Usar comentarios PHPDoc para métodos públicos.

Idioma español neutral, claro y técnico.

Ejemplo:

/**
 * Obtiene la lista de usuarios activos.
 *
 * @return \Illuminate\Http\Response
 */
public function index()


10.Archivos de configuración y helpers

Formato: snake_case.php

Funciones helpers: camelCase y deben ser descriptivas.

Ejemplo:

helpers.php
config/roles.php

function obtenerNombreCompleto($usuario) { ... }
