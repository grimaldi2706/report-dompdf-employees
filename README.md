# Reporte de Empleados

Reporte web de empleados desarrollado con **Laravel 13** y **Dompdf**.

## Requisitos

- PHP ^8.3
- Composer
- Node.js (opcional, solo para assets)

## Instalación

```bash
composer install

cp .env.example .env
php artisan key:generate

npm install
npm run build
```

## Datos

Los datos de los empleados se cargan desde `public/files/employees.json`.  
El archivo ya contiene datos de ejemplo. Para modificarlos, edita ese archivo.

## Visualizar el reporte

```bash
php artisan serve
```

Abrir en el navegador: **http://localhost:8000**

El reporte muestra:

- KPIs: total de empleados, salario promedio y salario total
- Tabla detallada con nombre, cédula, cargo, departamento, estado y salario
- Botón **Exportar PDF**

## Estructura

| Ruta | Descripción |
|------|-------------|
| `routes/web.php` | Ruta principal `/` → `ReportController@index` |
| `app/Http/Controllers/ReportController.php` | Lógica del reporte |
| `resources/views/welcome.blade.php` | Vista del reporte |
| `public/files/employees.json` | Datos en JSON |
