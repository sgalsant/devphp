# Plantilla DevContainer: Apache + PHP-FPM + MariaDB + phpMyAdmin + CRUD de usuarios

Entorno listo para VS Code (Dev Containers) con:
- PHP 8.3 **FPM** (`app`) con Composer, Xdebug, extensiones PDO/MySQL
- **Apache 2.4** (`web`) como proxy FastCGI hacia PHP-FPM
- **MariaDB 11** (`db`) con init scripts en `db/init/*.sql`
- **phpMyAdmin** (`pma`) en `http://localhost:8081`
- **CRUD de usuarios** en `src/users/` (PDO + consultas preparadas)

## Uso rápido
1) Instala VS Code + extensiones **Dev Containers** y **Docker**.  
2) Abre la carpeta en VS Code.  
3) `F1` → **Dev Containers: Reopen in Container**.  
4) Visita:  
   - App: `http://localhost:8080`  
   - phpMyAdmin: `http://localhost:8081` (host: `db`, user: `appuser`, pass: `secret`)

## Estructura
```
.devcontainer/
  devcontainer.json
  docker-compose.yml
  Dockerfile                 # PHP-FPM + Composer + Xdebug
  php/conf.d/custom.ini
  web/Dockerfile             # Apache 2.4
  web/vhost.conf             # Proxy FastCGI hacia app:9000
db/
  init/01-schema.sql         # users + datos de ejemplo
src/
  index.php
  info.php
  db.php
  header.php
  footer.php
  users/
    index.php  create.php  store.php
    show.php   edit.php    update.php  destroy.php
```

## Notas
- Contraseñas de ejemplo para docencia; cámbialas en `docker-compose.yml`.
- Para producción, usa `password_hash()`/`password_verify()` en lugar de `SHA2`.
