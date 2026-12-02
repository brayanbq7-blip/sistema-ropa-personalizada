SISTEMA WEB DE GESTION DE PEDIDOS DE ROPA PERSONALIZADA
Tecnologias: PHP 8+, MySQL/MariaDB, HTML y CSS. Preparado para XAMPP.

INSTALACION
1. Extrae la carpeta ropa_personalizada dentro de C:\xampp\htdocs\
2. Abre XAMPP e inicia Apache y MySQL.
3. Entra a http://localhost/phpmyadmin
4. Importa el archivo database/ropa_personalizada_db.sql
5. Abre http://localhost/ropa_personalizada/
6. Pulsa "Crear primer administrador" y registra el primer usuario.
7. Inicia sesion. Por seguridad, el instalador no permite crear otro administrador cuando ya existe uno.

ESTRUCTURA
- autenticacion/: login, verificacion, cierre de sesion y primer administrador
- configuracion/: conexion PDO y configuracion general
- includes/: funciones y encabezado/pie comunes
- panel/: dashboard
- clientes/: CRUD de clientes
- pedidos/: CRUD basico y actualizacion de estado
- pagos/: registro y consulta de pagos
- entregas/: registro de entregas
- assets/: estilos CSS
- database/: script SQL

IMPORTANTE
- Cambia la contraseña de la base de datos en configuracion/conexion.php si tu MySQL no usa usuario root sin contraseña.
- La version es una base funcional para continuar el proyecto academico. Prueba cada modulo con datos de prueba.
- No publiques credenciales reales en GitHub.
