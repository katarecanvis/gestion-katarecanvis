# Recambios Kata - Gestión de Pedidos y Más

Este proyecto, desarrollado con Laravel y Vue.js, es una aplicación web para la gestión integral de recambios, con un enfoque particular en la administración de pedidos. Permite gestionar proveedores, vales, deudas y, principalmente, pedidos de una manera eficiente y centralizada.

## Funcionalidades Principales

*   **Gestión de Pedidos:**
    *   Creación, edición y eliminación de pedidos.
    *   Asignación de proveedores a cada pedido.
    *   Registro de información del cliente (nombre, teléfono).
    *   Gestión de referencias de productos dentro de cada pedido.
    *   Control de precios y pagos a cuenta.
*   **Gestión de Proveedores:**
    *   Listado de proveedores.
    *   Facilidad para agregar nuevos proveedores.
*   **Gestión de Vales:**
    *   Creación, edición y eliminación de vales.
    *   Control del estado de los vales.
*   **Gestión de Deudas:**
    *   Registro y seguimiento de deudas.
    *   Edición de información de deudas.
*   **Interfaz de Usuario Intuitiva:**
    *   Desarrollada con Vue.js para una experiencia de usuario fluida y reactiva.
    *   Uso de componentes como `EasyDataTable` para una visualización clara de los datos.
*   **Autenticación y Autorización:**
    *   Protección de rutas y funcionalidades mediante autenticación de usuarios.

## Tecnologías Utilizadas

*   **Laravel:** Framework PHP para el backend, proporcionando la estructura y las herramientas necesarias para el desarrollo de la API y la lógica del servidor.
*   **Vue.js:** Framework JavaScript para el frontend, permitiendo la creación de una interfaz de usuario dinámica yComponente
*   **Inertia.js:** Para conectar el frontend de Vue.js con el backend de Laravel.
*   **MySQL:** Base de datos para el almacenamiento de la información.

## Rutas Principales

*   `/`: Redirecciona a la página de login.
*   `/dashboard`: Panel de control principal (requiere autenticación).
*   `/proveedores`: Listado de proveedores.
*   `/vales`: Gestión de vales.
*   `/deudas`: Gestión de deudas.
*   `/pedidos`: Gestión de pedidos.

## Instalación

1.  Clonar el repositorio.
2.  Ejecutar `composer install` para instalar las dependencias de PHP.
3.  Ejecutar `npm install` para instalar las dependencias de JavaScript.
4.  Configurar las variables de entorno en el archivo `.env` (base de datos, etc.).
5.  Ejecutar `php artisan migrate` para crear las tablas en la base de datos.
6.  Ejecutar `npm run dev` para compilar los assets de Vue.js.
7.  Ejecutar `php artisan serve` para iniciar el servidor de desarrollo.

## Contribución

Las contribuciones son bienvenidas. Por favor, crea un "pull request" con tus propuestas.

## Licencia

[MIT license](https://opensource.org/licenses/MIT).
