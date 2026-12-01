## Despliegue con Docker

Este proyecto Symfony está preparado para funcionar con Docker, utilizando tres contenedores: MariaDB, Symfony y Nginx.

### 1. Configuración

Primero hay que crear el archivo `.env.docker` a partir de `.env.docker.dist` y configurar las contraseñas y las variables necesarias.

```bash
cp .env.docker.dist .env.docker
```

### 2. Construir los contenedores

```bash
docker compose -f docker-compose.yml --env-file .env.docker build
```

### 3. Arrancar la aplicación

```bash
docker compose -f docker-compose.yml --env-file .env.docker up -d
```

### 4. Comprobar los contenedores

```bash
docker compose -f docker-compose.yml --env-file .env.docker ps
```

### 5. Acceder a Symfony

La aplicación funciona mediante HTTPS.

Por ejemplo:

`https://localhost/doble/5`

El navegador puede mostrar un aviso de seguridad porque se utiliza un certificado SSL autofirmado.

### 6. Detener los contenedores

```bash
docker compose -f docker-compose.yml --env-file .env.docker down
```

Los datos de MariaDB y los certificados se conservan en volúmenes de Docker.
