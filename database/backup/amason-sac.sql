-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 11-12-2026 a las 20:23:52
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `amason-sac`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaciones_herramientas`
--

CREATE TABLE `asignaciones_herramientas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `herramienta_id` bigint(20) UNSIGNED NOT NULL,
  `tecnico_id` bigint(20) UNSIGNED NOT NULL,
  `orden_trabajo_id` bigint(20) UNSIGNED DEFAULT NULL,
  `asignado_por` bigint(20) UNSIGNED NOT NULL,
  `fecha_asignacion` datetime NOT NULL,
  `condicion_entrega` varchar(255) DEFAULT NULL,
  `fecha_devolucion` datetime DEFAULT NULL,
  `recibido_por` bigint(20) UNSIGNED DEFAULT NULL,
  `condicion_devolucion` varchar(255) DEFAULT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'prestada',
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('amason-sac-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:46:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:9:\"panel.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"usuarios.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:14:\"usuarios.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:15:\"usuarios.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:17:\"usuarios.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:9:\"roles.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:12:\"roles.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:12:\"clientes.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:14:\"clientes.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:15:\"clientes.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:17:\"clientes.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:13:\"vehiculos.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:15:\"vehiculos.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:16:\"vehiculos.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:18:\"vehiculos.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:19:\"vehiculos.historial\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:15:\"proveedores.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:17:\"proveedores.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:18:\"proveedores.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:20:\"proveedores.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:12:\"tecnicos.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:14:\"tecnicos.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:15:\"tecnicos.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:17:\"tecnicos.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:13:\"servicios.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:15:\"servicios.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:16:\"servicios.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:18:\"servicios.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:19:\"ordenes_trabajo.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:21:\"ordenes_trabajo.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:22:\"ordenes_trabajo.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:24:\"ordenes_trabajo.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:32:\"ordenes_trabajo.asignar_tecnicos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:37:\"ordenes_trabajo.registrar_actividades\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:6;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:16:\"herramientas.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:18:\"herramientas.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:19:\"herramientas.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:21:\"herramientas.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:20:\"herramientas.asignar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:13:\"repuestos.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:15:\"repuestos.crear\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:16:\"repuestos.editar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:18:\"repuestos.eliminar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:6;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:16:\"inventario.mover\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:44;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:12:\"reportes.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:6;i:1;i:7;}}i:45;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:14:\"inventario.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:3;i:1;i:6;i:2;i:7;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:8:\"Técnico\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:7:\"Gerente\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:7;s:1:\"b\";s:10:\"Secretario\";s:1:\"c\";s:3:\"web\";}}}', 1797096306);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_documento` varchar(10) NOT NULL DEFAULT 'DNI',
  `numero_documento` varchar(20) NOT NULL,
  `nombre` varchar(180) NOT NULL,
  `nombre_comercial` varchar(180) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `tipo_documento`, `numero_documento`, `nombre`, `nombre_comercial`, `telefono`, `correo`, `direccion`, `observaciones`, `activo`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'DNI', '77322290', 'franklin gustavo', 'GGGGGGGGGGGG', '901153248', 'franklin@gmail.com', 'avn calloña sin numero', NULL, 0, '2026-11-11 03:52:52', '2026-12-11 15:23:11', NULL),
(2, 'RUC', '20437592133', 'servosa cargo', 'servosa', '454656897897', 'servosa@gmail.com', 'copraque', NULL, 1, '2026-12-10 15:43:46', '2026-12-10 15:43:46', NULL),
(3, 'DNI', '78451236', 'mateo', 'cliente normak', '123456789+', '60840612@iestpespinar.edu.pe', 'Mexi, Sant\'Ambrogio, Zoagli, Génova, Liguria, 16035, Italia', 'asdfghjklñ', 1, '2026-12-11 17:20:08', '2026-12-11 17:20:08', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `herramientas`
--

CREATE TABLE `herramientas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `marca` varchar(80) DEFAULT NULL,
  `numero_serie` varchar(80) DEFAULT NULL,
  `categoria` varchar(80) DEFAULT NULL,
  `ubicacion` varchar(100) DEFAULT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'disponible',
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `herramientas`
--

INSERT INTO `herramientas` (`id`, `codigo`, `nombre`, `marca`, `numero_serie`, `categoria`, `ubicacion`, `estado`, `observaciones`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'HER-001', 'Juego de llaves mixtas', NULL, NULL, 'Herramientas manuales', 'Estante A', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(2, 'HER-002', 'Juego de dados y rachas', NULL, NULL, 'Herramientas manuales', 'Estante A', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(3, 'HER-003', 'Llave de impacto', NULL, NULL, 'Herramientas eléctricas', 'Estante B', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(4, 'HER-004', 'Torquímetro', NULL, NULL, 'Herramientas de precisión', 'Estante B', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(5, 'HER-005', 'Gata hidráulica', NULL, NULL, 'Herramientas hidráulicas', 'Zona de trabajo', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(6, 'HER-006', 'Multímetro digital', NULL, NULL, 'Herramientas eléctricas', 'Estante C', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(7, 'HER-007', 'Compresora de aire', NULL, NULL, 'Equipos de taller', 'Zona de trabajo', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(8, 'HER-008', 'Taladro eléctrico', NULL, NULL, 'Herramientas eléctricas', 'Estante C', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(9, 'HER-009', 'Extractor de rodamientos', NULL, NULL, 'Herramientas mecánicas', 'Estante D', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(10, 'HER-010', 'Prensa hidráulica', NULL, NULL, 'Equipos de taller', 'Zona de trabajo', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(11, 'HER-011', 'Cargador de baterías', NULL, NULL, 'Equipos eléctricos', 'Estante E', 'disponible', 'Registro inicial de ejemplo.', '2026-12-10 15:08:55', '2026-12-10 15:08:55', NULL),
(12, 'HER-012', 'Pistola neumática', 'chino', '011', 'Herramientas neumáticas', 'Estante E', 'disponible', 'problema en el agarrado', '2026-12-10 15:08:55', '2026-12-10 15:24:14', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_crear_tablas_usuarios', 1),
(2, '0001_01_01_000001_crear_tablas_cache', 1),
(3, '0001_01_01_000002_crear_tablas_colas', 1),
(4, '2026_11_10_000001_crear_tablas_catalogos_maestros', 1),
(5, '2026_11_10_000002_crear_tablas_herramientas_y_repuestos', 1),
(6, '2026_11_10_000003_crear_tablas_ordenes_trabajo', 1),
(7, '2026_11_10_000004_crear_tablas_operaciones_taller', 1),
(8, '2026_11_10_000005_crear_tablas_permisos', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modelo_tiene_permisos`
--

CREATE TABLE `modelo_tiene_permisos` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modelo_tiene_roles`
--

CREATE TABLE `modelo_tiene_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `modelo_tiene_roles`
--

INSERT INTO `modelo_tiene_roles` (`role_id`, `model_type`, `model_id`) VALUES
(3, 'App\\Models\\Usuario', 3),
(6, 'App\\Models\\Usuario', 2),
(7, 'App\\Models\\Usuario', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_inventario`
--

CREATE TABLE `movimientos_inventario` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `repuesto_id` bigint(20) UNSIGNED NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `motivo` varchar(50) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `costo_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_anterior` int(11) NOT NULL,
  `stock_posterior` int(11) NOT NULL,
  `proveedor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `orden_trabajo_id` bigint(20) UNSIGNED DEFAULT NULL,
  `documento_referencia` varchar(80) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_movimiento` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos_inventario`
--

INSERT INTO `movimientos_inventario` (`id`, `repuesto_id`, `tipo`, `motivo`, `cantidad`, `costo_unitario`, `stock_anterior`, `stock_posterior`, `proveedor_id`, `orden_trabajo_id`, `documento_referencia`, `observaciones`, `usuario_id`, `fecha_movimiento`, `created_at`, `updated_at`) VALUES
(1, 6, 'entrada', 'compra_proveedor', 6, 15.00, 0, 6, NULL, NULL, 'asdfghjkl', 'asdfghjk', 4, '2026-12-10 10:17:24', '2026-12-10 15:17:24', '2026-12-10 15:17:24'),
(2, 13, 'entrada', 'inventario_inicial', 7, 20.00, 0, 7, NULL, NULL, NULL, 'Stock inicial al registrar repuesto', 4, '2026-12-10 10:20:02', '2026-12-10 15:20:02', '2026-12-10 15:20:02'),
(3, 11, 'entrada', 'compra_proveedor', 9, 25.00, 0, 9, NULL, NULL, NULL, NULL, 4, '2026-12-10 10:22:18', '2026-12-10 15:22:18', '2026-12-10 15:22:18'),
(4, 13, 'salida', 'consumo_ot', 1, 20.00, 7, 6, NULL, 1, 'OT-2026-0001', 'Consumo en orden OT-2026-0001', 4, '2026-12-10 10:47:04', '2026-12-10 15:47:04', '2026-12-10 15:47:04'),
(5, 13, 'salida', 'consumo_ot', 1, 20.00, 6, 5, NULL, 3, 'OT-2026-0003', 'Consumo en orden OT-2026-0003', 2, '2026-12-11 10:20:50', '2026-12-11 15:20:50', '2026-12-11 15:20:50'),
(6, 11, 'entrada', 'compra_proveedor', 3, 23.00, 0, 3, NULL, NULL, NULL, NULL, 2, '2026-12-11 10:48:19', '2026-12-11 15:48:19', '2026-12-11 15:48:19'),
(7, 11, 'salida', 'consumo_ot', 1, 0.00, 3, 2, NULL, 4, 'OT-2026-0004', 'Consumo en orden OT-2026-0004', 2, '2026-12-11 12:18:27', '2026-12-11 17:18:27', '2026-12-11 17:18:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ordenes_trabajo`
--

CREATE TABLE `ordenes_trabajo` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `vehiculo_id` bigint(20) UNSIGNED NOT NULL,
  `creado_por` bigint(20) UNSIGNED NOT NULL,
  `kilometraje_ingreso` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `fecha_ingreso` datetime NOT NULL,
  `fecha_salida_estimada` datetime DEFAULT NULL,
  `fecha_salida_real` datetime DEFAULT NULL,
  `motivo_ingreso` text DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'pendiente',
  `total_servicios` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_repuestos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_general` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ordenes_trabajo`
--

INSERT INTO `ordenes_trabajo` (`id`, `codigo`, `cliente_id`, `vehiculo_id`, `creado_por`, `kilometraje_ingreso`, `fecha_ingreso`, `fecha_salida_estimada`, `fecha_salida_real`, `motivo_ingreso`, `diagnostico`, `observaciones`, `estado`, `total_servicios`, `total_repuestos`, `total_general`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'OT-2026-0001', 2, 1, 4, 7854623, '2026-12-10 10:45:00', NULL, NULL, 'espejos', 'sdfghb', 'sdxcfvbnm', 'pendiente', 0.00, 15.00, 15.00, '2026-12-10 15:47:04', '2026-12-10 15:47:04', NULL),
(2, 'OT-2026-0002', 2, 1, 2, 7854623, '2026-12-11 10:14:00', '2026-12-12 10:16:00', NULL, 'fallas de un motoir', 'estrado normal', NULL, 'pendiente', 0.00, 0.00, 0.00, '2026-12-11 15:16:42', '2026-12-11 15:16:43', NULL),
(3, 'OT-2026-0003', 2, 1, 2, 7854623, '2026-12-11 10:14:00', '2026-12-12 10:16:00', NULL, 'fallas de un motoir', 'estrado normal', NULL, 'en_proceso', 30.00, 15.00, 45.00, '2026-12-11 15:16:44', '2026-12-11 15:21:31', NULL),
(4, 'OT-2026-0004', 2, 1, 2, 7854623, '2026-12-11 12:15:00', '2026-12-11 12:16:00', NULL, 'fallas de motor', 'goteos de aceite', 'persona', 'pendiente', 40.00, 0.02, 40.02, '2026-12-11 17:18:27', '2026-12-11 17:18:27', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_trabajo_actividades`
--

CREATE TABLE `orden_trabajo_actividades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `orden_trabajo_id` bigint(20) UNSIGNED NOT NULL,
  `tecnico_id` bigint(20) UNSIGNED NOT NULL,
  `orden_trabajo_servicio_id` bigint(20) UNSIGNED DEFAULT NULL,
  `descripcion` text NOT NULL,
  `fecha_inicio` datetime DEFAULT NULL,
  `fecha_fin` datetime DEFAULT NULL,
  `horas_trabajadas` decimal(5,2) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `orden_trabajo_actividades`
--

INSERT INTO `orden_trabajo_actividades` (`id`, `orden_trabajo_id`, `tecnico_id`, `orden_trabajo_servicio_id`, `descripcion`, `fecha_inicio`, `fecha_fin`, `horas_trabajadas`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 2, 'cambio de aceite d motor', '2026-12-11 10:20:00', '2026-12-11 10:21:00', 1.00, NULL, '2026-12-11 15:21:31', '2026-12-11 15:21:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_trabajo_repuestos`
--

CREATE TABLE `orden_trabajo_repuestos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `orden_trabajo_id` bigint(20) UNSIGNED NOT NULL,
  `repuesto_id` bigint(20) UNSIGNED NOT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `orden_trabajo_repuestos`
--

INSERT INTO `orden_trabajo_repuestos` (`id`, `orden_trabajo_id`, `repuesto_id`, `cantidad`, `precio_unitario`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 13, 1, 15.00, 15.00, '2026-12-10 15:47:04', '2026-12-10 15:47:04'),
(2, 3, 13, 1, 15.00, 15.00, '2026-12-11 15:20:50', '2026-12-11 15:20:50'),
(3, 4, 11, 1, 0.02, 0.02, '2026-12-11 17:18:27', '2026-12-11 17:18:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_trabajo_servicios`
--

CREATE TABLE `orden_trabajo_servicios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `orden_trabajo_id` bigint(20) UNSIGNED NOT NULL,
  `servicio_id` bigint(20) UNSIGNED NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `cantidad` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `orden_trabajo_servicios`
--

INSERT INTO `orden_trabajo_servicios` (`id`, `orden_trabajo_id`, `servicio_id`, `descripcion`, `cantidad`, `precio_unitario`, `subtotal`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 'Cambio de filtros', 2, 0.00, 0.00, '2026-12-10 15:47:04', '2026-12-10 15:47:04'),
(2, 3, 3, 'Cambio de aceite de motor', 1, 30.00, 30.00, '2026-12-11 15:20:33', '2026-12-11 15:20:33'),
(3, 4, 4, 'Cambio de filtros', 1, 40.00, 40.00, '2026-12-11 17:18:27', '2026-12-11 17:18:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orden_trabajo_tecnicos`
--

CREATE TABLE `orden_trabajo_tecnicos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `orden_trabajo_id` bigint(20) UNSIGNED NOT NULL,
  `tecnico_id` bigint(20) UNSIGNED NOT NULL,
  `rol_en_orden` varchar(60) DEFAULT NULL,
  `fecha_asignacion` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `orden_trabajo_tecnicos`
--

INSERT INTO `orden_trabajo_tecnicos` (`id`, `orden_trabajo_id`, `tecnico_id`, `rol_en_orden`, `fecha_asignacion`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, '2026-12-10 12:25:00', '2026-12-10 17:25:00', '2026-12-10 17:25:00'),
(2, 2, 2, NULL, '2026-12-11 10:16:42', '2026-12-11 15:16:42', '2026-12-11 15:16:42'),
(3, 3, 2, NULL, '2026-12-11 10:16:44', '2026-12-11 15:16:44', '2026-12-11 15:16:44'),
(4, 4, 1, NULL, '2026-12-11 12:18:27', '2026-12-11 17:18:27', '2026-12-11 17:18:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permisos`
--

CREATE TABLE `permisos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `permisos`
--

INSERT INTO `permisos` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'panel.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(2, 'usuarios.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(3, 'usuarios.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(4, 'usuarios.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(5, 'usuarios.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(6, 'roles.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(7, 'roles.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(8, 'clientes.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(9, 'clientes.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(10, 'clientes.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(11, 'clientes.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(12, 'vehiculos.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(13, 'vehiculos.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(14, 'vehiculos.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(15, 'vehiculos.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(16, 'vehiculos.historial', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(17, 'proveedores.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(18, 'proveedores.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(19, 'proveedores.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(20, 'proveedores.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(21, 'tecnicos.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(22, 'tecnicos.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(23, 'tecnicos.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(24, 'tecnicos.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(25, 'servicios.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(26, 'servicios.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(27, 'servicios.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(28, 'servicios.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(29, 'ordenes_trabajo.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(30, 'ordenes_trabajo.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(31, 'ordenes_trabajo.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(32, 'ordenes_trabajo.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(33, 'ordenes_trabajo.asignar_tecnicos', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(34, 'ordenes_trabajo.registrar_actividades', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(35, 'herramientas.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(36, 'herramientas.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(37, 'herramientas.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(38, 'herramientas.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(39, 'herramientas.asignar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(40, 'repuestos.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(41, 'repuestos.crear', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(42, 'repuestos.editar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(43, 'repuestos.eliminar', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(44, 'inventario.mover', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(47, 'reportes.ver', 'web', '2026-11-11 03:42:57', '2026-11-11 03:42:57'),
(48, 'inventario.ver', 'web', '2026-11-18 15:53:55', '2026-11-18 15:53:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ruc` varchar(11) NOT NULL,
  `razon_social` varchar(180) NOT NULL,
  `nombre_contacto` varchar(120) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `ruc`, `razon_social`, `nombre_contacto`, `telefono`, `correo`, `direccion`, `activo`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '10325654789', 'empresa de repuestoas usca', 'darien taype', '4988989', 'fruteria@gmail.com', 'Mexi, Sant\'Ambrogio, Zoagli, Génova, Liguria, 16035, Italia', 1, '2026-12-11 15:27:39', '2026-12-11 15:27:39', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `repuestos`
--

CREATE TABLE `repuestos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(40) NOT NULL,
  `nombre` varchar(180) NOT NULL,
  `marca` varchar(80) DEFAULT NULL,
  `categoria` varchar(80) DEFAULT NULL,
  `vehiculos_compatibles` varchar(255) DEFAULT NULL,
  `unidad` varchar(20) NOT NULL DEFAULT 'UND',
  `ubicacion` varchar(80) DEFAULT NULL,
  `precio_costo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `precio_venta` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_actual` int(11) NOT NULL DEFAULT 0,
  `stock_minimo` int(11) NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `repuestos`
--

INSERT INTO `repuestos` (`id`, `sku`, `nombre`, `marca`, `categoria`, `vehiculos_compatibles`, `unidad`, `ubicacion`, `precio_costo`, `precio_venta`, `stock_actual`, `stock_minimo`, `activo`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'REP-001', 'Filtro de aceite', NULL, 'Filtros', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(2, 'REP-002', 'Filtro de aire', NULL, 'Filtros', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(3, 'REP-003', 'Filtro de combustible', NULL, 'Filtros', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(4, 'REP-004', 'Pastillas de freno', NULL, 'Sistema de frenos', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(5, 'REP-005', 'Disco de freno', NULL, 'Sistema de frenos', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(6, 'REP-006', 'Bujías', NULL, 'Sistema de encendido', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(7, 'REP-007', 'Correa de distribución', NULL, 'Motor', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(8, 'REP-008', 'Correa de accesorios', NULL, 'Motor', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(9, 'REP-009', 'Batería automotriz', NULL, 'Sistema eléctrico', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(10, 'REP-010', 'Rodamiento de rueda', NULL, 'Sistema de transmisión', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(11, 'REP-011', 'Amortiguador', NULL, 'Suspensión', NULL, 'UND', 'Almacén', 0.00, 0.00, 2, 2, 1, '2026-12-10 15:39:50', '2026-12-11 17:18:27', NULL),
(12, 'REP-012', 'Terminal de dirección', NULL, 'Dirección', NULL, 'UND', 'Almacén', 0.00, 0.00, 0, 2, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(13, 'REP-015', 'MECANICO', 'chino', 'Suspensión', 'volvo', 'UND', 'Almacén', 20.00, 15.00, 5, 1, 1, '2026-12-10 15:20:02', '2026-12-11 15:20:50', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(3, 'Técnico', 'web', '2026-11-11 03:42:57', '2026-12-10 14:51:58'),
(6, 'Gerente', 'web', '2026-11-18 15:53:55', '2026-11-18 15:53:55'),
(7, 'Secretario', 'web', '2026-11-18 15:53:56', '2026-11-18 15:53:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol_tiene_permisos`
--

CREATE TABLE `rol_tiene_permisos` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rol_tiene_permisos`
--

INSERT INTO `rol_tiene_permisos` (`permission_id`, `role_id`) VALUES
(1, 3),
(1, 6),
(1, 7),
(2, 6),
(3, 6),
(4, 6),
(5, 6),
(6, 6),
(7, 6),
(8, 3),
(8, 6),
(8, 7),
(9, 6),
(9, 7),
(10, 6),
(10, 7),
(11, 6),
(12, 3),
(12, 6),
(12, 7),
(13, 6),
(13, 7),
(14, 6),
(14, 7),
(15, 6),
(16, 3),
(16, 6),
(16, 7),
(17, 6),
(17, 7),
(18, 6),
(18, 7),
(19, 6),
(19, 7),
(20, 6),
(21, 6),
(21, 7),
(22, 6),
(22, 7),
(23, 6),
(23, 7),
(24, 6),
(25, 3),
(25, 6),
(25, 7),
(26, 6),
(26, 7),
(27, 6),
(27, 7),
(28, 6),
(29, 3),
(29, 6),
(29, 7),
(30, 6),
(30, 7),
(31, 6),
(31, 7),
(32, 6),
(33, 6),
(33, 7),
(34, 3),
(34, 6),
(35, 3),
(35, 6),
(35, 7),
(36, 6),
(36, 7),
(37, 6),
(37, 7),
(38, 6),
(39, 6),
(39, 7),
(40, 3),
(40, 6),
(40, 7),
(41, 6),
(41, 7),
(42, 6),
(42, 7),
(43, 6),
(44, 6),
(44, 7),
(47, 6),
(47, 7),
(48, 3),
(48, 6),
(48, 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(30) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `categoria` varchar(30) NOT NULL DEFAULT 'preventivo',
  `precio_base` decimal(10,2) NOT NULL DEFAULT 0.00,
  `minutos_estimados` int(10) UNSIGNED NOT NULL DEFAULT 60,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `codigo`, `nombre`, `descripcion`, `categoria`, `precio_base`, `minutos_estimados`, `activo`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'SERV 001', 'Cargador Carga Rápida  25W', NULL, 'preventivo', 3000.00, 60, 1, '2026-11-11 04:23:33', '2026-11-11 04:23:33', NULL),
(2, 'SER-001', 'Mantenimiento preventivo', 'Revisión general y mantenimiento periódico del vehículo.', 'preventivo', 0.00, 120, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(3, 'SER-002', 'Cambio de aceite de motor', 'Drenaje y reemplazo del aceite del motor.', 'preventivo', 0.00, 45, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(4, 'SER-003', 'Cambio de filtros', 'Revisión y reemplazo de filtros de aceite, aire y combustible.', 'preventivo', 0.00, 60, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(5, 'SER-004', 'Revisión del sistema de frenos', 'Inspección de pastillas, discos y componentes del sistema de frenos.', 'preventivo', 0.00, 90, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(6, 'SER-005', 'Reparación de motor', 'Diagnóstico y reparación de componentes del motor.', 'correctivo', 0.00, 240, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(7, 'SER-006', 'Reparación del sistema eléctrico', 'Revisión y reparación de instalaciones y componentes eléctricos.', 'correctivo', 0.00, 180, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(8, 'SER-007', 'Revisión de suspensión', 'Inspección de amortiguadores, resortes y componentes de suspensión.', 'preventivo', 0.00, 90, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(9, 'SER-008', 'Reparación del sistema de dirección', 'Inspección y reparación de componentes de dirección.', 'correctivo', 0.00, 180, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(10, 'SER-009', 'Diagnóstico computarizado', 'Evaluación electrónica mediante equipo de diagnóstico.', 'diagnostico', 0.00, 60, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(11, 'SER-010', 'Revisión del sistema de refrigeración', 'Inspección del radiador, mangueras y sistema de refrigeración.', 'preventivo', 0.00, 90, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(12, 'SER-011', 'Reparación de transmisión', 'Inspección y reparación de componentes de transmisión.', 'correctivo', 0.00, 240, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL),
(13, 'SER-012', 'Inspección general del vehículo', 'Evaluación del estado general y detección de posibles fallas.', 'diagnostico', 0.00, 60, 1, '2026-12-10 15:39:50', '2026-12-10 15:39:50', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('bcTBISijqkDhL2xy75OZjtHcbCtQpShh8bnxSFg5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiVEs2TzVsSHowVTR5T2xEUzhkWDMzOEMxSkMxNmhkZndJWEYzMlM1TyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797000549),
('TzDeZ78gHktXQWNPIsyPkJb3qb97xlnRjCGytvvV', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQU1va0luOU96Mmg5dDY4MHZ1ZWFxSkJWcDBNdFVYOVRIcW11M2tVbCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYW5lbCI7czo1OiJyb3V0ZSI7czo1OiJwYW5lbCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjNkMDFkYTIyZmZiMjM5NjA0MTNlN2FhOTFiNTA4YWQyNDY5NWUzNDIzZmUxZmNlMTE3NTc2NTFmYzY2MDVmMzciO30=', 1797010582),
('WhF8ZEnaHP38C0RfPU4A8DGLpVxerjHDefv1baYk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoialkxQ2Y4dHd2NmFwQ21KQ0dYY1B5cG5Gb2JVM1hyOGVDZW5aQ2dUSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797000550);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tecnicos`
--

CREATE TABLE `tecnicos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED DEFAULT NULL,
  `dni` varchar(15) NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tecnicos`
--

INSERT INTO `tecnicos` (`id`, `usuario_id`, `dni`, `nombre_completo`, `especialidad`, `telefono`, `correo`, `fecha_ingreso`, `activo`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, '12345678', 'juan', 'mecanuco junior', '999000000', 'mecaNI@GMAIL.COM', '2026-11-30', 1, '2026-12-10 17:24:32', '2026-12-10 17:24:32', NULL),
(2, 3, '45123698', 'Mario Mamani', 'mecánico', '945023156', 'Mario@gmail.com', '2026-12-10', 1, '2026-12-11 15:06:07', '2026-12-11 15:06:07', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tokens_restablecimiento_contrasena`
--

CREATE TABLE `tokens_restablecimiento_contrasena` (
  `correo` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `correo_verificado_en` timestamp NULL DEFAULT NULL,
  `contrasena` varchar(255) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `token_recuerdo` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `telefono`, `correo_verificado_en`, `contrasena`, `activo`, `token_recuerdo`, `created_at`, `updated_at`) VALUES
(2, 'Administrador AMAZON', 'admin@gmail.com', '999000000', NULL, '$2y$12$kKFadPj8/xrk9LyD/O5BTOW2XfimlurGQ.hurtEgwaVObQVtGhvBm', 1, NULL, '2026-11-11 13:54:49', '2026-12-10 14:27:11'),
(3, 'MECANICO', 'tecnico@gmail.com', '123456789', NULL, '$2y$12$TZeVvlHrSGs5YhJztx9XL.qETKuZzfyaZHPeltp2jhtwOIXSOvZTS', 1, NULL, '2026-12-10 14:54:17', '2026-12-10 14:54:17'),
(4, 'SECRETARIA', 'secretaria@gmail.com', '123456789', NULL, '$2y$12$hurYWsZIl0owXhdG/20DhuBF6b7OAPgAA4TuzeC554a0jyb1rla6S', 1, NULL, '2026-12-10 14:57:33', '2026-12-10 14:57:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `placa` varchar(20) NOT NULL,
  `marca` varchar(80) NOT NULL,
  `modelo` varchar(80) NOT NULL,
  `anio` smallint(5) UNSIGNED DEFAULT NULL,
  `vin` varchar(50) DEFAULT NULL,
  `numero_motor` varchar(60) DEFAULT NULL,
  `color` varchar(40) DEFAULT NULL,
  `tipo_combustible` varchar(30) DEFAULT NULL,
  `kilometraje_actual` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vehiculos`
--

INSERT INTO `vehiculos` (`id`, `cliente_id`, `placa`, `marca`, `modelo`, `anio`, `vin`, `numero_motor`, `color`, `tipo_combustible`, `kilometraje_actual`, `observaciones`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 'BJS-678', 'Scania', 'fdghjkl', 2026, 'azsxdcfvbnm', 'asdfgbn', 'negreo', 'GLP', 7854623, 'cambio de aceite', '2026-12-10 15:44:59', '2026-12-10 15:44:59', NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignaciones_herramientas`
--
ALTER TABLE `asignaciones_herramientas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `asignaciones_herramientas_tecnico_id_foreign` (`tecnico_id`),
  ADD KEY `asignaciones_herramientas_orden_trabajo_id_foreign` (`orden_trabajo_id`),
  ADD KEY `asignaciones_herramientas_asignado_por_foreign` (`asignado_por`),
  ADD KEY `asignaciones_herramientas_recibido_por_foreign` (`recibido_por`),
  ADD KEY `asignaciones_herramientas_herramienta_id_estado_index` (`herramienta_id`,`estado`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clientes_numero_documento_unique` (`numero_documento`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `herramientas`
--
ALTER TABLE `herramientas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `herramientas_codigo_unique` (`codigo`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `modelo_tiene_permisos`
--
ALTER TABLE `modelo_tiene_permisos`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `modelo_tiene_permisos_modelo_idx` (`model_id`,`model_type`);

--
-- Indices de la tabla `modelo_tiene_roles`
--
ALTER TABLE `modelo_tiene_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `modelo_tiene_roles_modelo_idx` (`model_id`,`model_type`);

--
-- Indices de la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movimientos_inventario_proveedor_id_foreign` (`proveedor_id`),
  ADD KEY `movimientos_inventario_orden_trabajo_id_foreign` (`orden_trabajo_id`),
  ADD KEY `movimientos_inventario_usuario_id_foreign` (`usuario_id`),
  ADD KEY `movimientos_inventario_repuesto_id_fecha_movimiento_index` (`repuesto_id`,`fecha_movimiento`);

--
-- Indices de la tabla `ordenes_trabajo`
--
ALTER TABLE `ordenes_trabajo`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ordenes_trabajo_codigo_unique` (`codigo`),
  ADD KEY `ordenes_trabajo_cliente_id_foreign` (`cliente_id`),
  ADD KEY `ordenes_trabajo_creado_por_foreign` (`creado_por`),
  ADD KEY `ordenes_trabajo_vehiculo_id_fecha_ingreso_index` (`vehiculo_id`,`fecha_ingreso`),
  ADD KEY `ordenes_trabajo_estado_index` (`estado`);

--
-- Indices de la tabla `orden_trabajo_actividades`
--
ALTER TABLE `orden_trabajo_actividades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orden_trabajo_actividades_orden_trabajo_id_foreign` (`orden_trabajo_id`),
  ADD KEY `orden_trabajo_actividades_tecnico_id_foreign` (`tecnico_id`),
  ADD KEY `orden_trabajo_actividades_orden_trabajo_servicio_id_foreign` (`orden_trabajo_servicio_id`);

--
-- Indices de la tabla `orden_trabajo_repuestos`
--
ALTER TABLE `orden_trabajo_repuestos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orden_trabajo_repuestos_orden_trabajo_id_foreign` (`orden_trabajo_id`),
  ADD KEY `orden_trabajo_repuestos_repuesto_id_foreign` (`repuesto_id`);

--
-- Indices de la tabla `orden_trabajo_servicios`
--
ALTER TABLE `orden_trabajo_servicios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orden_trabajo_servicios_orden_trabajo_id_foreign` (`orden_trabajo_id`),
  ADD KEY `orden_trabajo_servicios_servicio_id_foreign` (`servicio_id`);

--
-- Indices de la tabla `orden_trabajo_tecnicos`
--
ALTER TABLE `orden_trabajo_tecnicos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orden_trabajo_tecnicos_orden_trabajo_id_tecnico_id_unique` (`orden_trabajo_id`,`tecnico_id`),
  ADD KEY `orden_trabajo_tecnicos_tecnico_id_foreign` (`tecnico_id`);

--
-- Indices de la tabla `permisos`
--
ALTER TABLE `permisos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permisos_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `proveedores_ruc_unique` (`ruc`);

--
-- Indices de la tabla `repuestos`
--
ALTER TABLE `repuestos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `repuestos_sku_unique` (`sku`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indices de la tabla `rol_tiene_permisos`
--
ALTER TABLE `rol_tiene_permisos`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `rol_tiene_permisos_role_id_foreign` (`role_id`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `servicios_codigo_unique` (`codigo`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `tecnicos`
--
ALTER TABLE `tecnicos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tecnicos_dni_unique` (`dni`),
  ADD UNIQUE KEY `tecnicos_usuario_id_unique` (`usuario_id`);

--
-- Indices de la tabla `tokens_restablecimiento_contrasena`
--
ALTER TABLE `tokens_restablecimiento_contrasena`
  ADD PRIMARY KEY (`correo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuarios_correo_unique` (`correo`);

--
-- Indices de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vehiculos_placa_unique` (`placa`),
  ADD UNIQUE KEY `vehiculos_vin_unique` (`vin`),
  ADD KEY `vehiculos_cliente_id_foreign` (`cliente_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignaciones_herramientas`
--
ALTER TABLE `asignaciones_herramientas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `herramientas`
--
ALTER TABLE `herramientas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `ordenes_trabajo`
--
ALTER TABLE `ordenes_trabajo`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `orden_trabajo_actividades`
--
ALTER TABLE `orden_trabajo_actividades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `orden_trabajo_repuestos`
--
ALTER TABLE `orden_trabajo_repuestos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `orden_trabajo_servicios`
--
ALTER TABLE `orden_trabajo_servicios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `orden_trabajo_tecnicos`
--
ALTER TABLE `orden_trabajo_tecnicos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `permisos`
--
ALTER TABLE `permisos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `repuestos`
--
ALTER TABLE `repuestos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `tecnicos`
--
ALTER TABLE `tecnicos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignaciones_herramientas`
--
ALTER TABLE `asignaciones_herramientas`
  ADD CONSTRAINT `asignaciones_herramientas_asignado_por_foreign` FOREIGN KEY (`asignado_por`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `asignaciones_herramientas_herramienta_id_foreign` FOREIGN KEY (`herramienta_id`) REFERENCES `herramientas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `asignaciones_herramientas_orden_trabajo_id_foreign` FOREIGN KEY (`orden_trabajo_id`) REFERENCES `ordenes_trabajo` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `asignaciones_herramientas_recibido_por_foreign` FOREIGN KEY (`recibido_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `asignaciones_herramientas_tecnico_id_foreign` FOREIGN KEY (`tecnico_id`) REFERENCES `tecnicos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `modelo_tiene_permisos`
--
ALTER TABLE `modelo_tiene_permisos`
  ADD CONSTRAINT `modelo_tiene_permisos_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `modelo_tiene_roles`
--
ALTER TABLE `modelo_tiene_roles`
  ADD CONSTRAINT `modelo_tiene_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `movimientos_inventario`
--
ALTER TABLE `movimientos_inventario`
  ADD CONSTRAINT `movimientos_inventario_orden_trabajo_id_foreign` FOREIGN KEY (`orden_trabajo_id`) REFERENCES `ordenes_trabajo` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `movimientos_inventario_proveedor_id_foreign` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedores` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `movimientos_inventario_repuesto_id_foreign` FOREIGN KEY (`repuesto_id`) REFERENCES `repuestos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `movimientos_inventario_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `ordenes_trabajo`
--
ALTER TABLE `ordenes_trabajo`
  ADD CONSTRAINT `ordenes_trabajo_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `ordenes_trabajo_creado_por_foreign` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `ordenes_trabajo_vehiculo_id_foreign` FOREIGN KEY (`vehiculo_id`) REFERENCES `vehiculos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `orden_trabajo_actividades`
--
ALTER TABLE `orden_trabajo_actividades`
  ADD CONSTRAINT `orden_trabajo_actividades_orden_trabajo_id_foreign` FOREIGN KEY (`orden_trabajo_id`) REFERENCES `ordenes_trabajo` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orden_trabajo_actividades_orden_trabajo_servicio_id_foreign` FOREIGN KEY (`orden_trabajo_servicio_id`) REFERENCES `orden_trabajo_servicios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orden_trabajo_actividades_tecnico_id_foreign` FOREIGN KEY (`tecnico_id`) REFERENCES `tecnicos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `orden_trabajo_repuestos`
--
ALTER TABLE `orden_trabajo_repuestos`
  ADD CONSTRAINT `orden_trabajo_repuestos_orden_trabajo_id_foreign` FOREIGN KEY (`orden_trabajo_id`) REFERENCES `ordenes_trabajo` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orden_trabajo_repuestos_repuesto_id_foreign` FOREIGN KEY (`repuesto_id`) REFERENCES `repuestos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `orden_trabajo_servicios`
--
ALTER TABLE `orden_trabajo_servicios`
  ADD CONSTRAINT `orden_trabajo_servicios_orden_trabajo_id_foreign` FOREIGN KEY (`orden_trabajo_id`) REFERENCES `ordenes_trabajo` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orden_trabajo_servicios_servicio_id_foreign` FOREIGN KEY (`servicio_id`) REFERENCES `servicios` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `orden_trabajo_tecnicos`
--
ALTER TABLE `orden_trabajo_tecnicos`
  ADD CONSTRAINT `orden_trabajo_tecnicos_orden_trabajo_id_foreign` FOREIGN KEY (`orden_trabajo_id`) REFERENCES `ordenes_trabajo` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orden_trabajo_tecnicos_tecnico_id_foreign` FOREIGN KEY (`tecnico_id`) REFERENCES `tecnicos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `rol_tiene_permisos`
--
ALTER TABLE `rol_tiene_permisos`
  ADD CONSTRAINT `rol_tiene_permisos_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permisos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rol_tiene_permisos_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tecnicos`
--
ALTER TABLE `tecnicos`
  ADD CONSTRAINT `tecnicos_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD CONSTRAINT `vehiculos_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
