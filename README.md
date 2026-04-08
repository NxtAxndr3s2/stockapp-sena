<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## StockApp SENA

Sistema web de gestion de inventario desarrollado con Laravel y PostgreSQL para controlar productos, entradas, salidas y auditoria de movimientos en tiempo real.

## Descripcion

StockApp SENA permite administrar inventario de forma segura y trazable.  
Incluye autenticacion de usuarios, CRUD de modulos base, flujo de compras/ventas, facturacion, reportes y carrito por usuario.

## Funcionalidades principales

- Autenticacion con Laravel Breeze (registro, login, logout).
- CRUD completo de:
  - Categorias
  - Subcategorias
  - Productos
  - Proveedores
  - Clientes
- Registro de entradas con multiples productos.
- Registro de salidas con validacion de stock.
- Auditoria de movimientos con filtros por tipo, producto y fecha.
- Dashboard con indicadores de inventario y alerta de stock critico.
- Facturacion automatica al registrar una salida.
- Reporte de inventario con valor de compra y valor potencial de venta.
- Carrito de compras por usuario con checkout y descuento de stock.

## Tecnologias

- PHP 8.2+
- Laravel 11
- PostgreSQL
- Laravel Breeze
- Tailwind CSS / Blade
- Vite

## Instalacion y ejecucion

1. Clonar el proyecto e ingresar a la carpeta.
```bash
git clone <URL_DEL_REPOSITORIO>
cd stockapp-sena
