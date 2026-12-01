#!/bin/sh
# Shebang: indica que este script se debe ejecutar con 'sh' (Bourne shell).

set -e
# 'set -e' indica que el script debe terminar inmediatamente si CUALQUIER comando
# devuelve un código de salida distinto de 0.
# Es decir, si algo falla (openssl, mkdir, nginx, etc.), el contenedor no seguirá
# ejecutando comandos "como si nada", sino que fallará de forma explícita.
# Esto es muy importante en entorno DevOps para detectar errores rápidamente.

CERT_DIR=/etc/nginx/certs
# Variable que guarda la ruta donde se almacenarán los certificados y la clave privada.
# En este caso usamos /etc/nginx/certs, que luego montaremos como volumen en Docker
# para poder persistir los certificados entre reinicios de contenedor.

KEY_FILE="$CERT_DIR/server.key"
# Ruta completa al fichero de clave privada del servidor (formato PEM).
# Esta clave NO debe compartirse, es la que se usa para descifrar la información
# cifrada por los clientes con la clave pública del certificado.

CRT_FILE="$CERT_DIR/server.crt"
# Ruta completa al fichero de certificado del servidor (formato X.509 en PEM).
# Este archivo contiene la clave pública y los datos del sujeto (CN, organización, etc.).
# Nginx lo usará junto con 'server.key' para establecer conexiones TLS.

# Comprobamos si NO existe la clave o NO existe el certificado.
if [ ! -f "$KEY_FILE" ] || [ ! -f "$CRT_FILE" ]; then
    # Si falta la clave o el certificado, informamos por salida estándar.
    echo "[nginx] Certificado no encontrado, generando uno autofirmado..."

    # Creamos el directorio de certificados, por si no existe.
    mkdir -p "$CERT_DIR"

    # Ejecutamos openssl para generar un certificado autofirmado.
    openssl req -x509 -nodes -days 365 \
        -newkey rsa:2048 \
        -keyout "$KEY_FILE" \
        -out "$CRT_FILE" \
        -subj "/C=ES/ST=Andalucia/L=Castilleja de la Cuesta/O=pr2SaulRodriguez/OU=DAW/CN=localhost"

else
    # Si ya existen tanto la clave como el certificado, no los regeneramos.
    echo "[nginx] Certificado ya existe, reutilizándolo."
fi

# Mensaje informativo de que vamos a lanzar Nginx.
echo "[nginx] Arrancando Nginx..."

# Lanzamos Nginx en primer plano.
exec nginx -g "daemon off;"
