PROYECTO: SISTEMA DE ALUMNOS CON PHP, MYSQL Y DOCKER

ESTRUCTURA
- src/: páginas PHP/HTML y estilos que Apache sirve.
- src/config/conexion.php: conexión centralizada a MySQL.
- database/bd.txt: creación de la tabla alumnos.
- Dockerfile y docker-compose.yml: configuración de contenedores.

REQUISITOS
- Docker Desktop instalado y en ejecución.

PARA INICIAR
1. Abre PowerShell en la carpeta Proyecto_Alumnos_Docker.
2. Ejecuta: docker compose up -d --build
3. Abre: http://localhost:8083

PARA COMPROBAR CONTENEDORES
docker compose ps

PARA DETENER
docker compose down

NOTAS
- PHP usa el host "db", que es el nombre del servicio MySQL en Docker.
- Usuario MySQL: root
- Contraseña MySQL: root
- Base de datos: escuela_db
- Puerto web: 8080
- Puerto MySQL publicado en Windows: 3307

IMPORTANTE SOBRE LA BASE DE DATOS
El archivo database/bd.txt se ejecuta automáticamente solo la primera vez que se crea
el volumen de MySQL. Si cambias el SQL y necesitas inicializar la base desde cero,
puedes ejecutar: docker compose down -v
ADVERTENCIA: ese comando elimina el volumen y los datos guardados en esa base.
