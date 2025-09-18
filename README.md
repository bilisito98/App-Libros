1\. App Libros
/ (raíz)
- backend/    # API Symfony 6 (Doctrine ORM, migraciones, fixtures, validaciones)
- frontend/   # Cliente Vue 3 (Vite, axios)
- README.md   # Instrucciones de instalación y uso

2\. Requisitos (PHP version, Composer, Node, npm/yarn, MySQL/Postgres)

PHP >= 8.1
Composer version 2.8.11
Node.js >= 18 + npm
PostgreSQL = 15

3\. Instrucciones de instalación:

• Clonar repo
git clone https://github.com/bilisito98/App-Libros
cd App-Libros/backend

• Copiar .env.example → .env y configurar DB
archivo realizado para db en pgAdmin, .env:
DATABASE_URL="postgresql://postgres:1234567@127.0.0.1:5432/tidelit_db?serverVersion=15&charset=utf8"

• composer install

• php bin/console doctrine:database:create

• php bin/console make:migration

• php bin/console doctrine:migrations:migrate
[OK] Successfully migrated to version: DoctrineMigrations\Version20250918162338

• php bin/console doctrine:fixtures:load
> purging database
> loading App\DataFixtures\AppFixtures

• symfony server:start

4\. Cómo correr el frontend

• cd frontend

• npm install

• npm run dev

corre en: http://localhost:5173/

5\. Endpoints

• GET http://127.0.0.1:8000/api/books

[
{
"title": "Clean Code",
"author": "Robert C. Martin",
"publishedYear": 2008,
"average_rating": 4
},
{
"title": "Refactoring",
"author": "Martin Fowler",
"publishedYear": 1999,
"average_rating": 4.5
},
{
"title": "El Arte de Programar",
"author": "Donald Knuth",
"publishedYear": 1968,
"average_rating": 4.5
}
]


• POST http://127.0.0.1:8000/api/reviews

201 Create
{
"id": 8,
"created_at": "2025-09-18T20:35:43+02:00"
}

6\. Captura o curl que muestre el endpoint funcionando (ejemplo).

![img_1.png](img_1.png)

![img.png](img.png)

7\. Respuestas esperadas ante errores de validación.

400 Bad Request
{
"errors": {
"rating": "This value should be between 1 and 5."
}
}

{
"errors": {
"book_id": "Book not found"
}
}

8\. Pregunta opcional (en el README): ¿Qué cambiarías para escalar esta app a cientos de miles de libros y

usuarios? (respuesta libre — máximo 300 palabras).

Respuesta: 

Para escalar esta aplicación a cientos de miles de libros y usuarios, empezaría optimizando la persistencia de datos. Usaría índices en columnas de búsqueda frecuentes (ej. título, autor, año) y en las claves foráneas, para que las consultas sigan siendo rápidas. También implementaría paginación en los endpoints, de modo que /api/books nunca devuelva miles de registros de una sola vez.
El cálculo de average_rating pasaría de hacerse en cada consulta a almacenarse en una columna precalculada, actualizada mediante eventos (listeners en Doctrine o colas de mensajes). Esto reduce carga de cómputo y mejora tiempos de respuesta.
En cuanto a arquitectura, adoptaría una separación clara entre backend API y frontend, y a medida que creciera el tráfico, escalaría horizontalmente el backend detrás de un balanceador de carga. Para evitar cuellos de botella, incluiría caché (Redis) para respuestas de libros más consultados y para resultados de queries costosas.
Para usuarios y autenticación, integraría un sistema de seguridad y JWT tokens, lo que permite que la API sea consumida de manera segura desde diferentes clientes.
Finalmente, consideraría migrar a un enfoque de microservicios si la aplicación creciera en funcionalidades (ej. un servicio para reseñas, otro para gestión de usuarios, otro para catálogo). Esto permitiría escalar de manera independiente cada módulo según la carga.
Con estas medidas —paginación, índices, precálculo, caché y escalabilidad horizontal— la aplicación estaría preparada para soportar cientos de miles de libros y usuarios de forma eficiente.

9\. Nota: branch evaluado y commit final.

Commit_README.md

