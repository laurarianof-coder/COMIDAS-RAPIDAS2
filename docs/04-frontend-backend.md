# Frontend y backend

## Módulos
| Vista | Función |
|---|---|
| Menú y pedido | Ver productos, ingresar datos y confirmar |
| Inicio de sesión | Acceso del administrador |
| Panel | Pedidos por semana y mes, stock bajo |
| Inventario | CRUD de ingredientes |
| Pedidos | Consultar, cambiar estado y eliminar |

## Endpoints
| Método | Ruta | Función | Acceso |
|---|---|---|---|
| POST | /api/auth/login | Iniciar sesión | Público |
| GET | /api/productos | Listar el menú | Público |
| POST | /api/pedidos | Crear pedido | Público |
| GET | /api/pedidos y /api/pedidos/{id} | Consultar pedidos | Administrador |
| PATCH | /api/pedidos/{id} | Actualizar estado | Administrador |
| DELETE | /api/pedidos/{id} | Eliminar pedido | Administrador |
| GET | /api/ingredientes y /api/ingredientes/{id} | Consultar ingredientes | Administrador |
| POST | /api/ingredientes | Crear ingrediente | Administrador |
| PUT | /api/ingredientes/{id} | Editar ingrediente | Administrador |
| DELETE | /api/ingredientes/{id} | Eliminar ingrediente | Administrador |
| GET | /api/estadisticas/pedidos | Conteo por semana o mes | Administrador |

## Códigos HTTP
| Código | Significado |
|---|---|
| 200 | Éxito |
| 201 | Creado |
| 400 | Datos inválidos |
| 401 | Sin sesión |
| 404 | No existe |
| 409 | Stock insuficiente |
| 500 | Error interno, sin exponer detalles |

Laravel responde 422 ante errores de validación por defecto; debe configurarse para responder 400. CORS permitirá solo el dominio del frontend.

## Secuencia: registrar pedido
```mermaid
sequenceDiagram
  actor C as Cliente
  participant F as Frontend (Vue)
  participant B as Backend (Laravel)
  participant D as Base de datos (MySQL)
  C->>F: Confirma el pedido
  F->>F: Valida los datos
  F->>B: POST /api/pedidos
  B->>B: Valida los datos
  alt Datos inválidos
    B-->>F: 400
    F-->>C: Muestra el error
  else Datos válidos
    B->>D: Consulta precios y stock
    D-->>B: Precios y stock
    alt Stock suficiente
      B->>B: Calcula el total
      B->>D: Guarda el pedido y descuenta el stock
      B-->>F: 201 con número y total
      F-->>C: Muestra la confirmación
    else Stock insuficiente
      B-->>F: 409
      F-->>C: Informa la falta de stock
    end
  end
```
