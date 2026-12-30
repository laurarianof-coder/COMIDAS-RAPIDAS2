# Arquitectura y organización del equipo

## Arquitectura cliente-servidor
El navegador consume por HTTPS una API REST en formato JSON y solo el backend accede a la base de datos.

```mermaid
flowchart TB
  N[Navegador] -->|HTTPS| F[Frontend: Vue en AWS Amplify]
  F -->|API REST y JSON| B[Backend: Laravel en AWS EC2]
  B --> DB[(MySQL en AWS EC2)]
```

## Modelo de base de datos (MER)
Un pedido tiene uno o varios detalles; cada detalle corresponde a un producto; cada producto usa ingredientes según su receta.

```mermaid
erDiagram
  PEDIDO ||--|{ DETALLE_PEDIDO : contiene
  PRODUCTO ||--o{ DETALLE_PEDIDO : aparece
  PRODUCTO ||--o{ RECETA : usa
  INGREDIENTE ||--o{ RECETA : compone
  PEDIDO {
    int id PK
    string cliente
    string direccion
    datetime fecha
    string estado
    int total
  }
  DETALLE_PEDIDO {
    int id PK
    int pedido_id FK
    int producto_id FK
    int cantidad
    int precio_unitario
  }
  PRODUCTO {
    int id PK
    string nombre
    int precio
  }
  RECETA {
    int producto_id PK, FK
    int ingrediente_id PK, FK
    decimal cantidad
  }
  INGREDIENTE {
    int id PK
    string nombre
    string unidad
    decimal stock
    decimal stock_minimo
  }
  ADMINISTRADOR {
    int id PK
    string usuario
    string password_hash
  }
```

## Stack tecnológico
| Capa | Tecnología | Justificación |
|---|---|---|
| Frontend | HTML, JavaScript, Vue y Bootstrap | Componentes y diseño responsivo |
| Backend | PHP con Laravel | Framework admitido para API REST |
| Base de datos | MySQL | Modelo relacional |
| Herramientas | XAMPP, Visual Studio Code y MySQL Workbench | Entorno local y gestión de la base |
| Nube | AWS Amplify y AWS EC2 | Frontend en Amplify; backend y base de datos en EC2 |
| Pruebas | Postman y PHPUnit | API y pruebas automatizadas |
| Repositorio | GitHub | Control de versiones y commits individuales |

Ambientes: desarrollo (equipo local) y producción (nube).

## Matriz de roles
| Rol | Responsabilidades | Integrante |
|---|---|---|
| Arquitectura y nube | Despliegue, seguridad y variables de entorno | Laura Riaño |
| Frontend | Interfaz de cliente y administrador | Carlos Rico |
| Backend | API y base de datos | Hernan Buelvas, Carlos Rico |
| Documentación | Documentación, criterios, diseño y diagramas | Erica Marin |
| QA | Pruebas funcionales y automatizadas | Jeisson Lozano, Erica Marin |
