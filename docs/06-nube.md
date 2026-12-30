# Propuesta e implementación en la nube

## Proveedor
Amazon Web Services. El frontend se publica en AWS Amplify; el backend en Laravel y la base de datos MySQL se instalan en una instancia de AWS EC2. XAMPP se usa solo para el desarrollo local.

## Cupos y costos
| Servicio | Cupo sin costo |
|---|---|
| AWS Amplify (plan Basic, consultado en diciembre de 2026) | 5 vCPU-hora de cómputo, 1 millón de solicitudes CDN y 100 GB de transferencia al mes |
| AWS EC2 | Detalle en la sección Límites de EC2 |

## Límites de EC2
- **Instancia:** t3.micro (2 vCPU, 1 GiB de RAM), tipo elegible en la capa gratuita.
- **Almacenamiento:** un disco EBS gp3 de 20 GB.
- **Transferencia:** hasta 100 GB de salida a Internet al mes sin costo, sumando los servicios de la cuenta.
- **Créditos:** USD 100 al registrarse y hasta USD 100 adicionales, válidos 6 meses o hasta agotarse (cuentas nuevas).
- **Consideración:** la instancia, el disco y la dirección IPv4 pública consumen créditos.

Se configurará una alerta en AWS Budgets, que avisa pero no detiene el consumo. La instancia se apagará o eliminará al terminar la evaluación.

## Seguridad básica
- HTTPS en el frontend y en la API (la API necesita dominio o subdominio y certificado).
- Grupo de seguridad: abrir solo los puertos 80 y 443; SSH únicamente desde las IP del equipo; MySQL sin acceso desde Internet.
- Secretos en variables de entorno (archivo `.env`, que no se sube al repositorio).
- CORS limitado al dominio de Amplify.
- Rutas de administrador protegidas y contraseñas con hash.

## Plan de despliegue
1. Crear la instancia EC2 y su grupo de seguridad.
2. Instalar PHP, el servidor web y MySQL.
3. Subir Laravel, configurar el `.env` y ejecutar las migraciones.
4. Activar HTTPS.
5. Conectar el repositorio a Amplify y publicar el frontend con la URL de la API.
6. Ejecutar las pruebas de conectividad.

## Evidencias
Pendientes: capturas de las consolas de Amplify y EC2 y URL pública.
