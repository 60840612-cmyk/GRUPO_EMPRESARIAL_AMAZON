# Amazon SAC

### Sistema de información para el control de servicios y gestión de inventario

Sistema web desarrollado para **Grupo Empresarial Amazon SAC**, orientado a optimizar el control de órdenes de servicio y la gestión de herramientas, repuestos e inventario.

## Descripción del proyecto

Amazon SAC permite centralizar la información de clientes, vehículos, servicios, órdenes de servicio, técnicos y movimientos de inventario, facilitando el seguimiento de las operaciones de la empresa.

## Módulos del sistema

- **Usuarios y roles:** administración de accesos y permisos.
- **Clientes:** registro y gestión de clientes.
- **Vehículos:** registro y consulta de vehículos.
- **Servicios:** administración de los servicios ofrecidos.
- **Órdenes de servicio:** control y seguimiento de los servicios solicitados.
- **Técnicos:** administración de información del personal técnico.
- **Herramientas:** registro y control de herramientas.
- **Repuestos:** administración de repuestos y existencias.
- **Inventario:** control de entradas, salidas y ajustes.
- **Proveedores:** registro y gestión de proveedores.
- **Comprobantes electrónicos:** gestión de comprobantes.
- **Reportes:** generación de información para el seguimiento de operaciones.
- **Historial de vehículos:** consulta de antecedentes de servicios.

## Tecnologías utilizadas

| Tecnología | Aplicación |
|---|---|
| PHP 8.2 o superior | Lenguaje de programación |
| Laravel 12 | Framework backend |
| MySQL | Sistema gestor de base de datos |
| HTML5 y CSS3 | Estructura y estilos |
| JavaScript | Interactividad |
| Blade | Motor de plantillas |
| AdminLTE 4 | Interfaz administrativa |
| Spatie Laravel Permission | Gestión de roles y permisos |
| Composer | Dependencias PHP |
| Node.js y NPM | Dependencias frontend |

## Roles de usuario

El sistema contempla tres roles de acceso:

- **Gerente:** acceso a las funciones administrativas y de supervisión.
- **Secretario:** gestión de información y operaciones administrativas según sus permisos.
- **Técnico:** acceso a las funciones relacionadas con sus órdenes de servicio y actividades asignadas.

### Cuentas de acceso

| Rol | Usuario | Contraseña |
|---|---|---|
| Gerente | admin@gmail.com | Configurada de forma segura |
| Secretario | secretaria@gmail.com | Configurada de forma segura |
| Técnico | tecnico@gmail.com | Configurada de forma segura |

**Nota:** Las contraseñas no se publican en este repositorio. Las credenciales de demostración deben proporcionarse de manera privada y utilizar contraseñas ficticias.

## Requisitos para la instalación

Antes de instalar el proyecto, se necesita:

- PHP 8.2 o superior.
- Composer.
- MySQL.
- Node.js y NPM.
- Servidor local como XAMPP o una instalación equivalente de PHP y MySQL.

## Instalación del proyecto

### 1. Clonar el repositorio

```bash
git clone https://github.com/60840612-cmyk/GRUPO_EMPRESARIAL_AMAZON.git
```

### 2. Ingresar a la carpeta

```bash
cd amason-sac
```

### 3. Instalar dependencias de PHP

```bash
composer install
```

### 4. Configurar el archivo de entorno

```bash
cp .env.example .env
```

### 5. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 6. Crear la base de datos

Desde MySQL o phpMyAdmin, crear una base de datos con el nombre:

```text
amason-sac
```

### 7. Configurar la conexión

Editar el archivo `.env` y colocar los datos correspondientes a la instalación local:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=amason-sac
DB_USERNAME=root
DB_PASSWORD=
```

La contraseña debe corresponder a la configuración local de MySQL.

### 8. Ejecutar las migraciones

```bash
php artisan migrate
```

### 9. Instalar las dependencias frontend

```bash
npm install
```

### 10. Compilar los recursos frontend

```bash
npm run build
```

### 11. Iniciar el servidor

```bash
php artisan serve
```

Abrir en el navegador:

```text
http://127.0.0.1:8000
```

**Nota:** La instalación requiere que las migraciones y la configuración inicial de roles y permisos estén preparadas para una base de datos nueva. No se incluye el respaldo original de la base de datos en el repositorio.

## Seguridad

- El archivo `.env` no debe publicarse en GitHub.
- No se deben compartir contraseñas reales ni claves privadas.
- Los datos personales de clientes y usuarios deben mantenerse protegidos.
- Las cuentas de acceso de demostración deben utilizar credenciales ficticias.

## Identidad visual

El sistema utiliza el nombre comercial **Amazon SAC** y una interfaz administrativa con predominio de azul petróleo, rojo y blanco.

## Autoría

Proyecto académico desarrollado como parte de la formación profesional en Arquitectura de Plataformas y Servicios de Tecnologías de Información.

**Proyecto:** Desarrollo de un sistema de información para la optimización del control de servicios y gestión de inventario de herramientas y repuestos en la empresa Grupo Empresarial Amazon SAC.

**Institución:** IESTP Espinar.

---

© 2026 Amazon SAC. Todos los derechos reservados.
