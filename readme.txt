

Habilitar la extension PDO_OCI: Entrar al fichero de configuración de php.ini y buscar la siguiente linea: (;extension=pdo_oci) borrar el punto y coma del inicio de la linea 
esto habilitara la extensión.

Habilitar la extension curl:

Abre el archivo php.ini (lo encuentras en C:\xampp\php\php.ini o en la carpeta de tu servidor).

Busca esta línea:
;extension=curl
Quita el ; para descomentarla:

Instalar Oracle Database 21c Express Edition para tu sistema operativo

iniciar el listener para crear conexiones:
net start OracleOraDB21Home1TNSListener

Crear usuario HR:

CREATE USER HR IDENTIFIED BY your_password;
GRANT CONNECT, RESOURCE TO HR;
ALTER USER HR ACCOUNT UNLOCK;
GRANT ALL PRIVILEGE TO HR;


Username
 HR

Password
daniel123164

1521
XE


sqlplus HR/daniel123164@//127.0.0.1:1521/XE
CONNECT HR/daniel123164@//127.0.0.1:1521/XE

copiar el código ddl del archivo proyecto_final.sql y pegarlo en la consola de sqlplus para crear todas las tablas.

entrar en el archivo parameters.php que encuentra en el directorio config y ajustar los parámetros de conexión

