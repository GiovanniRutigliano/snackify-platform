# Snackify Platform

Snackify is a vending and e-commerce demo for Bellifemmine Solutions. Customers can search the catalog, place simulated orders, request reservations, manage their profile, and leave feedback. Administrators manage products, stock, customers, reservations, and feedback.

![Snackify catalog](docs/assets/portfolio-desktop.png)

## Run locally

Use PHP with PDO MySQL and MariaDB 10.4 or later. Import [the schema and synthetic catalog](database/setup.sql) with an initialization account. The application needs a separate database user with `SELECT, INSERT, UPDATE, DELETE` on the Snackify database.

```sh
mariadb --default-character-set=utf8mb4 -u root -p < database/setup.sql
php -S 127.0.0.1:8081 -t public
```

Export the five variables in [.env.example](.env.example) into the server process environment before starting PHP. The app reads process variables directly. Keep the document root at `public/`.

To create demo users, set `DEMO_ACCOUNT_PASSWORD` in the CLI process environment and run the corresponding command. Use a sample password of 12–72 bytes.

```sh
php bin/demo-account.php client cliente@snackify.test
php bin/demo-account.php admin admin@snackify.test
```

For an existing development database, apply the schema again to add stock, then configure CLI database access and run `php bin/demo-account.php --hash-existing` once to convert legacy password fields. Back up the database before migrating real application data. The schema and CLI do not require production credentials.

## Design and checks

Public PHP controllers use password hashing, session roles, and CSRF tokens on account and cart forms. The checkout service locks inventory rows, verifies requested quantities, and records the order and inventory changes in one transaction. The demo processes no payment.

Run `php -l` on PHP source files. With separate demo customer and admin sessions, check stock updates and verify that a customer cannot enter the admin area.

## Italiano

Snackify simula catalogo, carrello, ordini, prenotazioni e feedback. Importa lo schema, configura le variabili di processo e avvia PHP con `public/` come document root. Il comando demo crea gli account applicativi. Il checkout aggiorna il magazzino e registra l’ordine nella stessa transazione, senza elaborare pagamenti.

## Academic context and attribution

Giovanni Rutigliano and Michele Magrone. **Programmazione di Applicazioni Web (PAW)**, Università degli Studi di Bari Aldo Moro, Department of Computer Science (ITPS), A.Y. 2024/2025. See the [academic archive](docs/academic_archive). The repository does not declare an open-source license.
