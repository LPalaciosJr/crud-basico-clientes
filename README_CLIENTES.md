# Sistema de Mantenimiento de Clientes - Nauffar Germany

## Descripción
Sistema completo de gestión de clientes desarrollado en Laravel para la empresa Nauffar Germany Doors and Windows. Permite el mantenimiento de la base de datos de clientes con validaciones, controles de duplicados y un portal web funcional.

## Características Implementadas

## Parte 1: Mejoras al Modelo de Datos

**Problemas Solucionados:**
- Correos duplicados (validación única implementada)
- Teléfonos con formato inconsistente (formateo automático)
- Campo de estado del cliente (Activo/Inactivo)
- Fecha de modificación (registro automático)

**Estructura de la Tabla Mejorada:**
```sql
CREATE TABLE clientes (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(50) UNIQUE NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo',
    fecha_registro DATE NOT NULL,
    fecha_modificacion DATE NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_estado (estado),
    INDEX idx_fecha_registro (fecha_registro)
);
```

### Parte 2: Procedimientos Almacenados (Implementados en Laravel)

**Funcionalidades del Controlador:**
- Validación de correos duplicados antes de insertar
- Estado del cliente (Activo por defecto)
- Manejo de errores con mensajes claros
- Procedimiento para actualizar datos con fecha de modificación
- Validaciones completas en frontend y backend

### Parte 3: Consulta de Clientes Activos

**Endpoint API:** `GET /api/clientes-activos`
- Muestra: Id, Nombre, Correo, Teléfono
- Solo clientes activos
- Ordenados por fecha de registro descendente

### Parte 4: Portal de Mantenimiento

**Funcionalidades Implementadas:**
- Listar clientes activos
- Agregar nuevo cliente (con validación de correo único)
- Editar cliente existente (todos los campos)
- Eliminar cliente con confirmación
- Ver detalles del cliente

**Tecnologías Utilizadas:**
- Backend: Laravel (PHP)
- Frontend: HTML/CSS/JavaScript con Bootstrap 5
- Validaciones: Frontend y Backend
- Diseño: Minimalista pero funcional

## Uso del Sistema

### Navegación Principal
- **Inicio:** Lista de clientes activos
- **Nuevo Cliente:** Formulario para agregar cliente
- **Acciones por cliente:** Ver, Editar, Eliminar

### Funcionalidades

#### 1. Listar Clientes
- Muestra todos los clientes activos
- Ordenados por fecha de registro (más recientes primero)
- Información: ID, Nombre, Correo, Teléfono, Dirección, Estado, Fecha

#### 2. Agregar Cliente
- Formulario con validaciones en tiempo real
- Validación de correo único
- Formateo automático de teléfono
- Estado por defecto: Activo

#### 3. Editar Cliente
- Formulario pre-llenado con datos actuales
- Validaciones de correo único (excluyendo el cliente actual)
- Registro automático de fecha de modificación

#### 4. Ver Detalles
- Información completa del cliente
- Enlaces directos para email y teléfono
- Historial de fechas (registro y modificación)

#### 5. Eliminar Cliente
- Confirmación modal antes de eliminar
- Eliminación permanente de la base de datos

### Validaciones Implementadas

#### Frontend (JavaScript)
- Campos requeridos
- Formato de email válido
- Formateo automático de teléfono
- Validación en tiempo real

#### Backend (Laravel)
- Validación de campos requeridos
- Validación de formato de email
- Validación de correo único
- Validación de estado válido
- Límites de longitud de campos

### API Endpoints

#### GET /api/clientes-activos
Retorna lista de clientes activos en formato JSON:
```json
{
    "success": true,
    "clientes": [
        {
            "id": 1,
            "nombre": "Luis Palacios",
            "correo": "luis.palacios@email.com",
            "telefono": "93908587"
        }
    ]
}
```

## Características Técnicas

### Seguridad
- Validación CSRF en todos los formularios
- Validaciones en frontend y backend
- Sanitización de datos
- Prevención de inyección SQL (Eloquent ORM)

### UX/UI
- Diseño responsive con Bootstrap 5
- Iconos Font Awesome
- Alertas dinámicas con JavaScript
- Modales de confirmación
- Loading states en formularios

### Rendimiento
- Índices en base de datos para consultas frecuentes
- Consultas optimizadas con Eloquent
- Paginación (preparado para implementar)

## Datos de Prueba

El sistema incluye 5 clientes de prueba:
1. Luis Palacios (Activo)
2. María García (Activo)
3. Carlos López (Activo)
4. Ana Rodríguez (Inactivo)
5. Luis Martínez (Activo)

## Próximas Mejoras Sugeridas

1. **Paginación** para listas grandes
2. **Búsqueda y filtros** avanzados
3. **Exportación** a Excel/PDF
4. **Logs de auditoría** para cambios
5. **Autenticación** de usuarios
6. **Roles y permisos**
7. **Notificaciones** por email
8. **Backup automático** de datos