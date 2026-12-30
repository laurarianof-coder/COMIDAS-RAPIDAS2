# Requisitos y criterios de aceptación

## Requisitos funcionales
| Código | Requisito |
|---|---|
| RF-01 | Mostrar el menú con precios |
| RF-02 | Registrar un pedido con nombre, dirección y cantidades |
| RF-03 | Calcular y mostrar el total |
| RF-04 | Iniciar sesión como administrador |
| RF-05 | Crear, consultar, editar y eliminar ingredientes |
| RF-06 | Descontar ingredientes al registrar un pedido |
| RF-07 | Ver la cantidad de pedidos por semana y por mes |
| RF-08 | Alertar cuando un ingrediente llegue a su stock mínimo |
| RF-09 | Consultar, actualizar el estado y eliminar pedidos como administrador |

## Requisitos no funcionales
| Código | Requisito |
|---|---|
| RNF-01 | Diseño responsivo en 360, 768 y 1366 px |
| RNF-02 | Validación en cliente y servidor |
| RNF-03 | Contraseñas guardadas con hash y secretos en variables de entorno |
| RNF-04 | Comunicación por HTTPS |
| RNF-05 | Uso de cupos gratuitos |

## Criterios de aceptación
| Criterio | Requisito | Se cumple cuando |
|---|---|---|
| CA-01 | RF-01 | Al cargar la página se ven los productos con precio en COP |
| CA-02 | RF-02, RF-03 | Un pedido con datos completos responde 201 con número y total calculado en el servidor |
| CA-03 | RF-02 | Sin productos, con cantidades no válidas o con campos en blanco no se guarda (400) |
| CA-04 | RF-06 | El pedido descuenta los ingredientes según la receta |
| CA-05 | RF-06 | Sin stock suficiente no se guarda ni se descuenta (409) |
| CA-06 | RF-04 | Credenciales correctas responden 200; incorrectas o sin sesión, 401 |
| CA-07 | RF-05 | Se crean (201), consultan, editan y eliminan (200) ingredientes |
| CA-08 | RF-05 | Stock negativo responde 400 y un ingrediente inexistente, 404 |
| CA-09 | RF-07 | El conteo semanal va de lunes a domingo y el mensual por mes calendario, hora de Colombia |
| CA-10 | RF-08 | Un stock menor o igual al mínimo se marca como stock bajo |
| CA-11 | RF-09 | El administrador consulta, cambia el estado y elimina pedidos |
