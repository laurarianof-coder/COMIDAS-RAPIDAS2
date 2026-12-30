# Pruebas de validación (QA)

## Estrategia
- **API:** colección de Postman con aserciones automáticas, en `tests/postman/`.
- **Unitarias e integración:** mínimo cuatro pruebas automatizadas con PHPUnit.
- **Funcionales y conectividad:** formularios, vistas responsivas y conexión con la nube.
- **Entrada:** funcionalidad disponible y datos de prueba cargados.
- **Salida:** casos ejecutados con evidencia y sin defectos críticos abiertos.

## Matriz de casos de prueba
| Caso | Tipo | Prueba | Resultado esperado | Herramienta | Estado |
|---|---|---|---|---|---|
| CP-01 | Funcional | Abrir el menú | Productos con precio | Navegador (manual) | Pendiente |
| CP-02 | API | Pedido válido | 201 y total correcto | Postman | Pendiente |
| CP-03 | API | Eliminar un pedido | 200 y luego 404 | Postman | Pendiente |
| CP-04 | API | Listar y consultar pedidos | 200 | Postman | Pendiente |
| CP-05 | Funcional | Campos solo con espacios | No se guarda | Navegador (manual) | Pendiente |
| CP-06 | Funcional | Interfaz gráfica | Cumple los lineamientos del boceto | Navegador (manual) | Pendiente |
| CP-07 | Funcional | Agregar y eliminar un ingrediente | El inventario se actualiza | Navegador (manual) | Pendiente |
| CP-08 | Unitaria | Cálculo del total | Usa precios del servidor | PHPUnit | Pendiente |
| CP-09 | API | Login correcto | 200 | Postman | Pendiente |
| CP-10 | Integración | Pedido sin stock | 409 y stock intacto | PHPUnit | Pendiente |
| CP-11 | API | Contraseña incorrecta | 401 | Postman | Pendiente |
| CP-12 | API | Inventario sin sesión | 401 | Postman | Pendiente |
| CP-13 | API | Editar un ingrediente | 200 y valor nuevo | Postman | Pendiente |
| CP-14 | API | Stock negativo | 400 | Postman | Pendiente |
| CP-15 | API | Ingrediente inexistente | 404 | Postman | Pendiente |
| CP-16 | Unitaria | Regla de stock bajo | Marca menor o igual al mínimo | PHPUnit | Pendiente |
| CP-17 | Unitaria | Conteo por semana y mes | Cada pedido en su periodo | PHPUnit | Pendiente |
| CP-18 | Integración | Crear pedido | Guarda y descuenta ingredientes | PHPUnit | Pendiente |
| CP-19 | Conectividad | Frontend en la nube consume la API | HTTPS sin error de CORS | Navegador (manual) | Pendiente |

## Resultados
| Grupo | Ejecutados | Aprobados | Fallidos |
|---|---|---|---|
| API |  |  |  |
| Unitarias e integración |  |  |  |
| Funcionales y conectividad |  |  |  |

## Evidencias
Pendientes.
