# Sistema de Préstamos AMV

Aplicación web para administrar clientes y créditos de AMV. El objetivo es centralizar la operación y, en una fase futura, ofrecer una API REST para una aplicación móvil en Flutter.

## Stack y arquitectura prevista

- **Backend:** Laravel con PHP.
- **Base de datos:** MySQL.
- **Interfaz web:** Blade y Laravel Breeze; no se utiliza Livewire.
- **App móvil (futura):** Flutter consumiendo una API REST de Laravel.
- **Acceso:** roles diferenciados y aislamiento de datos; cada colocador debe consultar únicamente sus propios clientes y créditos.

## Avances implementados

Inventario de lo que está actualmente versionado en la rama principal del repositorio:

### Vistas Blade

- **Inicio:** `resources/views/welcome.blade.php`.
- **Dashboard:** `resources/views/dashboard.blade.php` (vista base del panel).
- **Autenticación** (`resources/views/auth/`): inicio de sesión, registro, confirmación de contraseña, recuperación y restablecimiento de contraseña, y verificación de correo.
- **Perfil** (`resources/views/profile/`): edición del perfil, actualización de información y contraseña, y eliminación de cuenta.
- **Layouts** (`resources/views/layouts/`): layouts para usuarios autenticados y visitantes, además de navegación.
- **Componentes reutilizables** (`resources/views/components/`): logo, botones, campos de formulario, mensajes de validación, navegación, dropdown y modal.

### Backend y rutas

- Laravel Breeze aporta los flujos y controladores de autenticación.
- `ProfileController` gestiona la edición, actualización y eliminación del perfil.
- Las rutas actuales incluyen la página de inicio, dashboard protegido por autenticación y verificación de correo, y gestión de perfil para usuarios autenticados.
- Está versionado el modelo `User` y la fábrica `UserFactory`.

### Base de datos versionada

- Migraciones base de Laravel para usuarios, caché y trabajos en cola.
- Migración para registrar actividad.
- Migración para agregar el rol a usuarios.
- Migración para crear la tabla de colocadores.

## Alcance pendiente

En la rama principal aún no se encuentran versionados los módulos funcionales de clientes, documentos y créditos, sus pantallas de administración, ni una API REST. Tampoco se observan políticas o middleware de autorización que implementen el aislamiento de datos descrito en la arquitectura; deben completarse antes de considerar esos requisitos implementados.

> **Nota sobre el inventario:** el registro inicial de avances compartido menciona migraciones, modelos, factories y seeders de clientes y documentos, además de un controlador de clientes. Esos archivos no aparecen en la versión actual de la rama principal inspeccionada. Si ya existen en el entorno local, conviene agregarlos y subirlos al repositorio para que este documento refleje el estado compartido del proyecto.

## Ejecutar localmente

1. Instalar dependencias de PHP y JavaScript.
2. Copiar `.env.example` a `.env` y configurar la conexión a MySQL.
3. Generar la clave de la aplicación y ejecutar las migraciones.
4. Iniciar el servidor de desarrollo de Laravel y Vite.

No se publican credenciales de prueba en este documento. Mantén las contraseñas en un entorno local seguro y crea los usuarios de prueba mediante seeders o configuración local.

## Siguiente etapa sugerida

1. Confirmar y versionar los avances locales de clientes y documentos.
2. Completar el módulo de clientes y diseñar el módulo de créditos y pagos.
3. Aplicar autorización por rol y aislamiento de datos por colocador.
4. Agregar pruebas para permisos, acceso a datos y flujos principales.
5. Definir y construir la API REST para la futura integración con Flutter.
