# Taller #7 – Instrucciones de ejecución

## Requisitos
- Docker + Docker Compose
- JAR `bank-service-1.0.0.jar` corriendo en `localhost:8083`

## Estructura
```
taller7/
├── docker-compose.yml
├── backend/
│   ├── schema.sql       ← crea tablas y datos semilla automáticamente
│   ├── db.php           ← conexión PDO + helpers
│   ├── balance.php      ← GET saldo (proxy a API bank)
│   ├── products.php     ← GET productos desde DB
│   ├── expense.php      ← POST registrar gasto
│   ├── expenses.php     ← GET historial de gastos
│   └── tamalbits.php    ← GET total Tamalbits
├── frontend/
│   └── index.html       ← SPA completa
└── docs/
    └── documentacion.md ← doc + diagrama ER
```

## Levantar

```bash
# 1. Asegúrate de que el JAR esté corriendo:
java -jar bank-service-1.0.0.jar

# 2. Levanta los contenedores:
cd taller7
docker compose up --build

# 3. Abre la app:
http://localhost:8080
```

## Notas
- La app corre en el puerto `8080`.
- La API bank debe estar en `localhost:8083` (accesible desde el host).
- El personId es libre: escribe cualquier string en el campo ID (ej: `user1`, `juan`).
- Los productos vienen de la tabla `product` en MySQL.
