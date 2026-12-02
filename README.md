# Sistema web de gestión de pedidos de ropa personalizada

Proyecto académico desarrollado con PHP y MySQL/MariaDB para administrar clientes y pedidos de prendas personalizadas.

## Tecnologías

- PHP 8 o superior
- MySQL o MariaDB
- HTML y CSS
- PDO para la conexión con la base de datos
- XAMPP para el entorno local de desarrollo

## Funcionalidades incluidas en el código

- Inicio y cierre de sesión.
- Creación del primer usuario administrador.
- Panel principal.
- Gestión de usuarios.
- Gestión de clientes.
- Registro y consulta de pedidos y actualización de su estado de confección.
- Registro y consulta de pagos.
- Registro de entregas.

> Nota: la presencia de un módulo en el código no sustituye su prueba. Antes de la entrega, el equipo debe ejecutar cada operación y documentar cualquier funcionalidad pendiente o con errores.

## Requisitos

- XAMPP con Apache, PHP 8+ y MySQL/MariaDB.
- Navegador web.

## Instalación en Windows con XAMPP

1. Copiar la carpeta `ropa_personalizada` dentro de `C:\xampp\htdocs\`.
2. Abrir el Panel de Control de XAMPP e iniciar **Apache** y **MySQL**.
3. Abrir `http://localhost/phpmyadmin`.
4. Seleccionar **Importar** y cargar `database/ropa_personalizada_db.sql`.
5. Verificar los datos de conexión en `configuracion/conexion.php`. La configuración inicial usa `localhost`, base de datos `ropa_personalizada_db`, usuario `root` y contraseña vacía; modificarla si el entorno local utiliza otros datos.
6. Abrir `http://localhost/ropa_personalizada/`.
7. Seleccionar **Crear primer administrador** y registrar los datos solicitados.
8. Iniciar sesión con el usuario creado.

## Estructura del proyecto

```text
ropa_personalizada/
├── assets/             # Hojas de estilo
├── autenticacion/      # Inicio/cierre de sesión y creación del administrador
├── clientes/           # Gestión de clientes
├── configuracion/      # Conexión y configuración
├── database/           # Script SQL de creación de la base de datos
├── entregas/           # Registro y consulta de entregas
├── includes/           # Funciones y componentes comunes
├── pagos/              # Registro y consulta de pagos
├── panel/              # Panel principal
├── pedidos/            # Gestión de pedidos
├── usuarios/           # Gestión de usuarios
├── index.php
└── README.md
```

## Base de datos

El script `database/ropa_personalizada_db.sql` crea la base de datos `ropa_personalizada_db` y las tablas `usuarios`, `clientes`, `pedidos`, `pagos` y `entregas`.

## Seguridad y entrega

- No publicar contraseñas reales, credenciales institucionales ni datos personales de prueba.
- Cambiar la contraseña de MySQL según la configuración del equipo.
- Utilizar datos ficticios durante las demostraciones.
- No subir copias de seguridad con información real de clientes.

## Estado del proyecto

La versión publicada debe corresponder al estado real del sistema al momento de la entrega. Registrar en Trello y en el informe las funciones probadas, las pendientes y los problemas conocidos; no marcar como terminada una función que no haya sido verificada.
