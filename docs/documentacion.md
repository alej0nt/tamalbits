# Taller #7 – Gestión de Saldo con API Bank

## Descripción

Aplicación web que consume la API REST **bank-service** para gestionar gastos simulados de usuarios, llevar registro de categorías y calcular recompensas en moneda digital **Tamalbit**.

---

## Tecnologías

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.2 (puro, sin frameworks) |
| Base de datos | MySQL 8 |
| Frontend | HTML5 + CSS3 + JavaScript (vanilla) |
| Contenedores | Docker + Docker Compose |
| API externa | bank-service JAR en `localhost:8083` |

---

## Navegación

```
/             → index.html   (Dashboard: saldo, Tamalbits, listado de gastos)
/products     → Catálogo de productos cargado desde DB
/expense      → Registrar gasto (llama POST a API y guarda en DB)
```

El frontend es una SPA de una sola página con secciones mostradas/ocultadas por JS.

---

## Modelo Entidad-Relación

```mermaid
erDiagram
    PRODUCT {
        int id PK
        varchar name
        decimal price
        varchar category
        tinyint(1) is_chicken_ears
    }

    EXPENSE {
        int id PK
        varchar person_id
        int product_id FK
        decimal amount
        varchar category
        text description
        int tamalbits_earned
        datetime created_at
    }

    PRODUCT ||--o{ EXPENSE : "origina"
```

### Descripción de tablas

**PRODUCT** — Catálogo de productos cargado desde la base de datos.  
- `is_chicken_ears`: flag booleano para identificar el plato "orejas de pollo" y aplicar la lógica Tamalbit.

**EXPENSE** — Registro de cada gasto realizado.  
- `person_id`: identificador del usuario (string, viene del campo de la UI y se usa en la API).  
- `tamalbits_earned`: Tamalbits generados por ese gasto (0 si el producto no es "orejas de pollo").

---

## Regla de negocio: Tamalbit

```
tamalbits = floor(amount / 10)   si el producto es "orejas de pollo"
tamalbits = 0                    en cualquier otro caso
```

Solo se otorgan si el POST a la API responde con éxito (saldo descontado).

---

## Flujo de una compra

```
1. Usuario elige producto → precio tomado de DB
2. Frontend llama POST /api/expense
3. Backend verifica saldo vía GET /api/account/{personId}
4. Si saldo >= precio → llama POST /api/account/{personId}/deduct
5. Si API responde OK → INSERT en EXPENSE + calcular Tamalbits
6. Retorna respuesta JSON al frontend
```

---

## Endpoints PHP (backend propio)

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/api/balance.php?person_id=X` | Proxy al GET de la API bank |
| GET | `/api/products.php` | Lista productos desde DB |
| POST | `/api/expense.php` | Registra gasto (valida saldo, llama API, guarda) |
| GET | `/api/expenses.php?person_id=X` | Historial de gastos del usuario |
| GET | `/api/tamalbits.php?person_id=X` | Total Tamalbits acumulados |
