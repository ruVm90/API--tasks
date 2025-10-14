
# Task API

Una API RESTful para gestionar tareas personales construida con Laravel y Sanctum. Proporciona autenticación segura y completas operaciones CRUD con filtrado, búsqueda, ordenamiento y paginación.

## Características

- **Autenticación segura** con Laravel Sanctum
- **CRUD completo** de tareas (Crear, Leer, Actualizar, Eliminar)
- **Filtrado avanzado** por estado de completado y búsqueda de texto
- **Ordenamiento flexible** por múltiples campos (fecha, título, estado)
- **Paginación** de resultados
- **Autorización** basada en usuario (solo ve sus propias tareas)
- **API Resources** para transformación de datos limpia
- **Form Requests** para validación centralizada
- **Mensajes de error personalizados** en español

## Stack Tecnológico

- **Backend**: Laravel 12
- **Base de datos**: SQLite (desarrollo) / MySQL (producción)
- **Autenticación**: Laravel Sanctum
- **ORM**: Eloquent



## Requisitos Previos

- PHP 8.2 o superior
- Composer
- SQLite o MySQL
- Git

## Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd Task-API
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar variables de entorno

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar base de datos (SQLite)

```bash
touch database/database.sqlite
php artisan migrate
```

### 5. Iniciar servidor de desarrollo

```bash
php artisan serve
```

La API estará disponible en `http://localhost:8000`

## Uso

### Autenticación

Todos los endpoints excepto `/register` y `/login` requieren autenticación mediante token Bearer.

#### Registrarse

```bash
POST /api/register
Content-Type: application/json

{
  "name": "Juan Pérez",
  "email": "juan@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Respuesta exitosa (201):**
```json
{
  "message": "user created successfully",
  "user": {
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com"
  },
  "token": "your-bearer-token-here"
}
```

#### Login

```bash
POST /api/login
Content-Type: application/json

{
  "email": "juan@example.com",
  "password": "password123"
}
```

**Respuesta exitosa (200):**
```json
{
  "message": "login successful",
  "user": {
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com"
  },
  "token": "your-bearer-token-here"
}
```

#### Logout

```bash
POST /api/logout
Authorization: Bearer {token}
```

### Tareas

Para todos los endpoints de tareas, incluye el header:
```
Authorization: Bearer {token}
```

#### Listar tareas

```bash
GET /api/tasks
```

**Parámetros opcionales:**
- `completed=true|false` - Filtrar por estado
- `search=texto` - Buscar en título y descripción
- `sort_by=created_at|updated_at|title|completed` - Campo por el que ordenar
- `sort_order=asc|desc` - Orden ascendente o descendente
- `page=1` - Número de página (10 tareas por página)

**Ejemplos:**

```bash
# Todas las tareas
GET /api/tasks

# Solo tareas pendientes
GET /api/tasks?completed=false

# Buscar tareas sobre "compras"
GET /api/tasks?search=compras

# Tareas completadas, ordenadas por título (A-Z)
GET /api/tasks?completed=true&sort_by=title&sort_order=asc

# Tareas pendientes, página 2
GET /api/tasks?completed=false&page=2

# Combinación completa
GET /api/tasks?completed=false&search=estudiar&sort_by=created_at&sort_order=desc&page=1
```

**Respuesta:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Comprar leche",
      "description": "Leche entera, 1 litro",
      "completed": false,
      "created": "14/10/2024"
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/tasks?page=1",
    "last": "http://localhost:8000/api/tasks?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "path": "http://localhost:8000/api/tasks",
    "per_page": 10,
    "to": 1,
    "total": 1
  }
}
```

#### Crear tarea

```bash
POST /api/tasks
Content-Type: application/json

{
  "title": "Comprar leche",
  "description": "Leche entera, 1 litro",
  "completed": false
}
```

**Respuesta exitosa (201):**
```json
{
  "id": 1,
  "title": "Comprar leche",
  "description": "Leche entera, 1 litro",
  "completed": false,
  "created": "14/10/2024"
}
```

#### Ver tarea específica

```bash
GET /api/tasks/{id}
```

**Respuesta:**
```json
{
  "id": 1,
  "title": "Comprar leche",
  "description": "Leche entera, 1 litro",
  "completed": false,
  "created": "14/10/2024"
}
```

#### Actualizar tarea

```bash
PUT /api/tasks/{id}
Content-Type: application/json

{
  "title": "Comprar leche desnatada",
  "completed": true
}
```

**Nota**: Puedes actualizar solo los campos que necesites. Los campos `description` y `completed` son opcionales.

**Respuesta:**
```json
{
  "id": 1,
  "title": "Comprar leche desnatada",
  "description": "Leche entera, 1 litro",
  "completed": true,
  "created": "14/10/2024"
}
```

#### Eliminar tarea

```bash
DELETE /api/tasks/{id}
```

**Respuesta exitosa (204)**: Sin contenido

### Códigos de Error

- `400 Bad Request` - Solicitud inválida
- `401 Unauthorized` - No autenticado o token inválido
- `403 Forbidden` - No tienes permiso (ej: intentar editar tarea de otro usuario)
- `404 Not Found` - Recurso no encontrado
- `422 Unprocessable Entity` - Datos de validación inválidos
- `500 Internal Server Error` - Error del servidor

**Ejemplo de error de validación:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "title": [
      "The title field is required."
    ]
  }
}
```

## Estructura del Proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   └── TaskController.php
│   ├── Requests/
│   │   ├── DeleteTaskRequest.php
│   │   ├── LoginUserRequest.php
│   │   ├── RegisterUserRequest.php
│   │   ├── ShowTaskRequest.php
│   │   ├── StoreTaskRequest.php
│   │   └── UpdateTaskRequest.php
│   └── Resources/
│       └── TaskResource.php
├── Models/
│   ├── Task.php
│   └── User.php
└── Providers/

database/
├── factories/
│   └── UserFactory.php
├── migrations/
│   ├── ...
│   └── 2025_10_09_203503_add_user_id_to_tasks_table.php
└── seeders/
    └── DatabaseSeeder.php

routes/
├── api.php
└── web.php
```

## Patrones Utilizados

### Form Requests

Validación centralizada y autorización:

```php
// DeleteTaskRequest.php
public function authorize(): bool
{
    $task = $this->route('task');
    return $task && $this->user()->id === $task->user_id;
}

public function rules(): array
{
    return []; // No hay datos que validar en DELETE
}
```

### API Resources

Transformación limpia de modelos a JSON:

```php
// TaskResource.php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'title' => $this->title,
        'description' => $this->description,
        'completed' => $this->completed,
        'created' => $this->created_at->format('d/m/Y'),
    ];
}
```

### Query Builder con Filtros

```php
$query = $request->user()->tasks();

if ($request->has('completed')) {
    $query->where('completed', filter_var($request->completed, FILTER_VALIDATE_BOOLEAN));
}

if ($request->has('search')) {
    $search = $request->search;
    $query->where(function($q) use ($search) {
        $q->where('title', 'like', "%{$search}%")
          ->orWhere('description', 'like', "%{$search}%");
    });
}

$tasks = $query->paginate(10);
```

## Pruebas con Postman

1. **Descargar Postman** desde [postman.com](https://www.postman.com/downloads/)

2. **Importar collection** (opcional):
   - Crear una nueva carpeta para esta API
   - Guardar las peticiones HTTP

3. **Workflow típico**:
   - POST a `/api/register` - Obtener token
   - Copiar token en Authorization → Bearer Token
   - Hacer peticiones a `/api/tasks`

## Características Implementadas hasta ahora

✅ Autenticación con Sanctum  
✅ CRUD completo de tareas  
✅ Form Requests para validación y autorización  
✅ API Resources para transformación de datos  
✅ Relaciones Eloquent (hasMany, belongsTo)  
✅ Filtrado avanzado (estado, búsqueda)  
✅ Ordenamiento flexible  
✅ Paginación  
✅ Autorización (usuarios solo ven sus tareas)  


## Próximos Pasos

- [ ] Implementar tests automatizados
- [ ] Agregar endpoint de estadísticas (`/api/tasks/stats`)
- [ ] Categorías para tareas
- [ ] Fechas de vencimiento
- [ ] Prioridad de tareas
- [ ] Sistema de categorías/tags
- [ ] Soporte para subtareas

## Notas de Desarrollo

### Depuración

Para ver las consultas SQL que se generan:

```php
// En tu controlador
\DB::listen(function($query) {
    \Log::info($query->sql);
    \Log::info($query->bindings);
});
```

### Validación de Datos

Las validaciones están centralizadas en FormRequests:

```bash
# Registro
- name: requerido, máx 255 caracteres
- email: requerido, válido, único en la BD
- password: requerido, mín 8 caracteres, debe coincidir con password_confirmation

# Login
- email: requerido, válido
- password: requerido

# Crear/Actualizar tarea
- title: requerido, máx 255 caracteres
- description: opcional
- completed: opcional, booleano
```

## Contribuciones

Este proyecto es parte del aprendizaje de Laravel. ¡Siéntete libre de hacer fork y experimentar!

## Licencia

MIT

## Autor

Creado como proyecto educativo para practicar Laravel.

---

**¿Preguntas?** Revisa los controllers o abre un issue.
