# 📦 Inventory System (PHP + MySQL + JS + Bootstrap 5)

Sistema de Inventario “nivel portafolio” construido con PHP + MySQL/MariaDB + JavaScript (Fetch API) y Bootstrap 5.
Incluye CRUD de productos y categorías, control de stock con movimientos (kardex) y reportes.

---

## ✨ Funcionalidades

### ✅ Productos (CRUD)
- Crear / editar / eliminar productos
- Búsqueda por nombre o SKU
- Filtros por categoría y estado
- Paginación
- Campos: SKU, nombre, categoría, unidad, costo, precio, stock, mínimo, estado

### ✅ Categorías
- Crear y listar categorías
- Usadas para organización y filtros

### ✅ Control de Stock (Kardex)
- Registrar movimientos:
  - **Entrada (in)**: suma stock
  - **Salida (out)**: resta stock (valida stock suficiente)
  - **Ajuste (adjust)**: establece el stock al valor indicado
- Kardex por producto con filtro por fechas

### ✅ Reportes
- **Bajo stock**: productos activos con stock ≤ mínimo
- **Top movimientos**: ranking de productos con más movimientos en un rango de fechas

### ✅ Dashboard
- KPIs:
  - total productos / activos
  - productos bajo stock
  - valor de stock por costo y por precio
  - movimientos del día
- Lista de últimos movimientos

---

## 🧱 Tecnologías
- PHP 8+
- MySQL / MariaDB (XAMPP recomendado)
- JavaScript (Fetch API)
- Bootstrap 5 (CDN)

---

## 📁 Estructura del proyecto

inventory-system/
  config/db.php
  includes/auth.php (opcional)
  includes/csrf.php
  api/
    products_list.php
    products_get.php
    products_create.php
    products_update.php
    products_delete.php
    categories_list.php
    categories_create.php
    stock_move.php
    stock_moves_list.php
    reports_low_stock.php
    reports_top_moves.php
  public/
    login.php (opcional)
    dashboard.php
    products.php
    categories.php
    stock.php
    reports.php
    assets/app.js
  sql/schema.sql


---

## ✅ Instalación (XAMPP)

### 1) Copiar el proyecto
Coloca la carpeta en:
C:\xampp\htdocs\inventory-system


### 2) Importar base de datos
En phpMyAdmin:

1. Crea una DB llamada:
   - `inventory_system`
2. Importa:
   - `sql/schema.sql`

> El schema incluye tablas + algunos datos demo.

### 3) Configurar conexión a DB
Edita:

`config/db.php`

Ejemplo:

```php
$DB_HOST = "localhost";
$DB_NAME = "inventory_system";
$DB_USER = "root";
$DB_PASS = "";

4) Abrir el sistema

En el navegador:

Dashboard:

http://localhost/inventory-system/public/dashboard.php

Productos:

http://localhost/inventory-system/public/products.php

Categorías:

http://localhost/inventory-system/public/categories.php

Stock:

http://localhost/inventory-system/public/stock.php

Reportes:

http://localhost/inventory-system/public/reports.php
