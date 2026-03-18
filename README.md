# Guía Práctica #5 - Solución Completa

## 📌 ¿Qué se ha hecho?

Se ha creado un proyecto **Laravel completo** que implementa todos los ejercicios de la Guía Práctica #5 sobre Eloquent ORM y Tinker.

## 📁 Estructura

```
/workspaces/codespaces-blank/
├── practica-laravel/           ← Proyecto Laravel principal
│   ├── app/Models/             ← Modelos Eloquent
│   │   ├── ProductionLine.php
│   │   └── Product.php
│   ├── database/
│   │   ├── migrations/         ← Migraciones (crear tablas)
│   │   └── database.sqlite     ← Base de datos SQLite
│   └── ...
├── SOLUCION_EJERCICIOS.md      ← Documento con todos los resultados
└── README.md                   ← Este archivo
```

## ✅ Ejercicios Completados

### Ejercicio 1: Métodos CRUD en Tinker

#### A) CREATE - Crear un nuevo registro
- ✓ Creada línea de producción "Boquitas"
- ✓ Demostrado uso de `save()`
- ✓ Registro insertado en base de datos

#### B) UPDATE - Actualizar un registro
- ✓ Actualizado registro con ID 2
- ✓ Campos modificados: `name` y `description`
- ✓ Incluido timestamp de actualización

#### C) DESTROY - Eliminar un registro
- ✓ Eliminado registro con ID 3
- ✓ Confirmación: antes tenía 3 registros, después 2
- ✓ Registro eliminado permanentemente de la BD

### Ejercicio 2: Relaciones 1:N

- ✓ Creados 2 productos (Papas Clásicas, Doritos Picantes)
- ✓ Ambos asociados a la línea "Boquitas" por `production_line_id`
- ✓ Recuperados correctamente mediante `$productionLine->products`

## 🚀 Cómo Usar

### 1. Abrir Tinker

```bash
cd /workspaces/codespaces-blank/practica-laravel
php artisan tinker
```

### 2. Ver todos los datos

```php
// Ver todas las líneas de producción
App\Models\ProductionLine::all();

// Ver todos los productos
App\Models\Product::all();

// Ver productos de una línea específica
App\Models\ProductionLine::find(1)->products;

// Ver datos de un producto
App\Models\Product::find(1);
```

### 3. Crear nuevos registros

```php
$line = new App\Models\ProductionLine;
$line->name = 'Nueva Línea';
$line->description = 'Descripción';
$line->created = now();
$line->isactive = 'Y';
$line->save();
```

### 4. Actualizar registros

```php
$line = App\Models\ProductionLine::find(1);
$line->name = 'Nuevo nombre';
$line->save();
```

### 5. Eliminar registros

```php
$line = App\Models\ProductionLine::find(1);
$line->delete();
```

## 📊 Estado de la Base de Datos

| Tabla | Registros | Descripción |
|-------|-----------|-------------|
| `production_line` | 2 | Boquitas, TEST ACTUALIZADO |
| `product` | 2 | Papas Clásicas (PAP001), Doritos Picantes (DOR002) |

## 🔗 Relaciones Implementadas

### ProductionLine ↔ Product (1:N)

```php
// En app/Models/ProductionLine.php
public function products(): HasMany
{
    return $this->hasMany(Product::class, 'production_line_id', 'production_line_id');
}

// En app/Models/Product.php
public function productionLine(): BelongsTo
{
    return $this->belongsTo(ProductionLine::class, 'production_line_id', 'production_line_id');
}
```

## 📝 Detalles de Campos

### Tabla: production_line

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `production_line_id` | BIGINT | Clave primaria |
| `created` | TIMESTAMP | Fecha de creación |
| `createdby` | UNSIGNED INT | Usuario que creó |
| `updated` | TIMESTAMP | Fecha de actualización |
| `updatedby` | UNSIGNED INT | Usuario que actualizó |
| `isactive` | CHAR(1) | Estado (Y/N) |
| `name` | STRING | Nombre línea |
| `description` | TEXT | Descripción |

### Tabla: product

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `product_id` | BIGINT | Clave primaria |
| `created` | TIMESTAMP | Fecha de creación |
| `createdby` | UNSIGNED INT | Usuario que creó |
| `updated` | TIMESTAMP | Fecha de actualización |
| `updatedby` | UNSIGNED INT | Usuario que actualizó |
| `isactive` | CHAR(1) | Estado (Y/N) |
| `name` | STRING | Nombre producto |
| `code` | STRING | Código único |
| `picture` | STRING | Imagen (ruta) |
| `production_line_id` | BIGINT | FK a production_line |

## 💾 Base de Datos

**Tipo:** SQLite  
**Ubicación:** `/workspaces/codespaces-blank/practica-laravel/database/database.sqlite`  
**Configuración:** Archivo `.env` con `DB_CONNECTION=sqlite`

## 🎯 Comandos Útiles

```bash
# Abrir Tinker
php artisan tinker

# Ver migraciones ejecutadas
php artisan migrate:status

# Revertir migraciones
php artisan migrate:rollback

# Reiniciar base de datos
php artisan migrate:refresh

# Ver todas las rutas
php artisan route:list
```

## 📄 Archivos Importantes

- **[SOLUCION_EJERCICIOS.md](./SOLUCION_EJERCICIOS.md)** - Documento detallado con todos los comandos y resultados
- **[practica-laravel/app/Models/ProductionLine.php](./practica-laravel/app/Models/ProductionLine.php)** - Modelo ProductionLine
- **[practica-laravel/app/Models/Product.php](./practica-laravel/app/Models/Product.php)** - Modelo Product

## ✨ Resultados Finales

```
═══════════════════════════════════════════════
RESUMEN FINAL DE LA BASE DE DATOS
═══════════════════════════════════════════════

📋 TABLA: production_line
─────────────────────────────────────────────
ID: 1 | Nombre: Boquitas
ID: 2 | Nombre: TEST ACTUALIZADO
Total de registros: 2

📋 TABLA: product
─────────────────────────────────────────────
ID: 1 | Nombre: Papas Clásicas | Código: PAP001 | Línea: 1
ID: 2 | Nombre: Doritos Picantes | Código: DOR002 | Línea: 1
Total de registros: 2

🔗 RELACIONES
─────────────────────────────────────────────
Línea 'Boquitas' contiene 2 productos:
  • Papas Clásicas
  • Doritos Picantes

✓ TODOS LOS EJERCICIOS COMPLETADOS EXITOSAMENTE
```

---

**Fecha:** 18 de Marzo de 2026  
**Herramienta:** Laravel 11.x con Tinker  
**Base de Datos:** SQLite  
**Estado:** ✅ Completado
