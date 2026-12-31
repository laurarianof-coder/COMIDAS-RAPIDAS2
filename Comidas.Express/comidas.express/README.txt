COMIDAS.EXPRESS V2 - PHP + MySQL (XAMPP)

1. Inicia Apache y MySQL en XAMPP.
2. En http://localhost/phpmyadmin abre la pestaña SQL, pega el contenido de database.sql y ejecútalo.
3. Descomprime esta carpeta en C:\xampp\htdocs\comidas.express (o copia todos los archivos allí).
4. Abre http://localhost/comidas.express/ para iniciar sesión o registrarte.
5. Si MySQL tiene contraseña, edita DB_USER y DB_PASS en config.php.
6. Para usar localhost:8000: abre terminal en la carpeta y ejecuta:
   & "C:\xampp\php\php.exe" -S localhost:8000
   (MySQL debe estar encendido igualmente.)
7. Abre administrador.html directamente en el navegador. ES INDEPENDIENTE, no usa MySQL.

RECUPERACIÓN DE CONTRASEÑA: en DEMO_RESET=true se genera un enlace visible solo en pantalla,
para pruebas LOCALES. No envía correos. No publicar esta configuración en Internet.
Para producción se requiere SMTP/correo, HTTPS, límites de intentos y protección adicional.

El administrador contiene cifras ficticias claramente identificadas. No se conecta a la BD.
Los pedidos de clientes SÍ se almacenan en MySQL. No hay pagos reales ni descontado automático de inventario.
