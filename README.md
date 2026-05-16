# Snackify 🍿 — Enterprise Vending & E-Commerce Platform

> Enterprise-grade web application for the digitization and automation of the commercial vending ecosystem of Bellifemmine Solutions.

![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10.4.24-003545?style=flat-square&logo=mariadb&logoColor=white)
![Architecture](https://img.shields.io/badge/Architecture-Three--Tier%20%7C%20Singleton-success?style=flat-square)
![Security](https://img.shields.io/badge/Security-Hardened-critical?style=flat-square)

---

# 🇬🇧 English Documentation

Snackify is an enterprise-grade, secure web application designed for the digitization and automation of the commercial vending ecosystem of **Bellifemmine Solutions**.

The platform transforms a traditional brick-and-mortar vending operation into a scalable and modular web infrastructure utilizing secure transactional workflows, role-based access controls (RBAC), object-oriented database abstractions, and hardened session lifecycle protections.

Developed as part of the **Programmazione di Applicazioni Web (PAW)** curriculum at **Università degli Studi di Bari Aldo Moro** (A.Y. 2024/2025).

---

# 🚀 Core Engineering Highlights

## 🔒 Secure Public Document Root

The application adopts a dedicated `/public` document root architecture to isolate backend resources from direct HTTP exposure.

Sensitive internal resources such as:

- configuration files (`.env`)
- database credentials
- authentication wrappers
- reusable includes
- session handlers

remain inaccessible from external requests, significantly reducing attack surfaces and unauthorized access attempts.

---

## ⚡ Hardened Database Layer

Database interactions are centralized through a secure **PDO Singleton Connection Manager** implementing:

- prepared statements exclusively
- disabled SQL emulation
- exception-based error handling
- strict UTF-8 multi-byte encoding
- centralized connection lifecycle management

```php
PDO::ATTR_EMULATE_PREPARES => false
```

This architecture minimizes SQL injection vectors while improving query consistency, transactional integrity, and execution safety.

Alphanumeric identifiers (e.g., `CIP001`, `F001`) are automatically generated through database `BEFORE INSERT` triggers.

---

## 👥 Role-Based Access Control (RBAC)

The platform enforces strict privilege separation following the **Principle of Least Privilege**.

### Administrator (`admin`)

Full CRUD permissions and centralized governance access for:

- product inventory management
- client directory oversight
- reservation management
- order resolution workflows
- customer feedback moderation

### Client (`client`)

Restricted operational domain dedicated to:

- product catalog exploration
- shopping cart interactions
- checkout workflows
- profile management
- purchase history consultation
- reservation and feedback submission

Authorization checks are centralized through reusable authentication middleware to ensure consistent access enforcement across protected application routes.

---

## 🛡️ Session Security & State Protection

Authentication and session lifecycle management include:

- CSRF token validation on all state-changing requests
- `HttpOnly` secure cookie policies
- `SameSite=Lax` protections
- secure session initialization and regeneration
- centralized authentication wrappers
- Post/Redirect/Get (PRG) architecture
- strict cache-control directives
- BFCache mitigation mechanisms

This mitigates:

- CSRF attacks
- session fixation attempts
- duplicate form submissions
- unauthorized session reuse
- unsafe browser state persistence

Frontend JavaScript listeners additionally force strict revalidation during browser back/forward navigation events.

---

# 📁 System Architecture Tree

```text
snackify/
├── config/
│   └── database.php          # Secure PDO Singleton Connection Manager
├── includes/
│   ├── auth.php              # Authentication Middleware & Session Validation
│   ├── header.php            # Shared Structural Layout Header
│   └── footer.php            # Shared Structural Layout Footer
├── docs/
│   └── assets/               # Documentation Screenshots & Media Assets
├── public/
│   ├── assets/
│   │   └── placeholder.svg   # Scalable Vector Graphics Platform Asset
│   ├── add_to_cart.php       # Session Cart Transactional Controller
│   ├── admin.php             # Stateful Administrative Governance Dashboard
│   ├── admin_actions.php     # Administrative CRUD Action Dispatcher
│   ├── admin_product.php     # Inventory Modification Interface
│   ├── cart.php              # Aggregated Shopping Cart Engine
│   ├── checkout.php          # Transactional Checkout & Order Finalizer
│   ├── contact.php           # Corporate Contact Interface
│   ├── edit_profile.php      # User Demographics Update Processor
│   ├── feedback.php          # Customer Review Intake Module
│   ├── index.php             # Centralized Product Catalog Showcase
│   ├── login.php             # Unified Authentication Controller
│   ├── product.php           # Dynamic Product Quantity Interface
│   ├── product_detail.php    # Technical Product Specification Renderer
│   ├── register.php          # Client Onboarding Registration System
│   ├── reservation.php       # Special Order Intake Workflow
│   ├── script.js             # Frontend Interaction & BFCache Logic Engine
│   └── styles.css            # Enterprise Design System & UI Tokens
└── .env                      # Environment Database Parameters
```

---

# 📸 Application Previews

<details>
<summary><b>Click to expand screenshots</b></summary>

| Product Catalog | Product Details |
| :---: | :---: |
| <img src="docs/assets/catalog.png" width="400" alt="Product Catalog"> | <img src="docs/assets/product_detail.png" width="400" alt="Product Details"> |

| Shopping Cart | Checkout System |
| :---: | :---: |
| <img src="docs/assets/cart.png" width="400" alt="Shopping Cart"> | <img src="docs/assets/checkout.png" width="400" alt="Checkout System"> |

| Authentication Portal | Administration Dashboard |
| :---: | :---: |
| <img src="docs/assets/login.png" width="400" alt="Login Portal"> | <img src="docs/assets/admin_dashboard.png" width="400" alt="Admin Dashboard"> |

| Reservation Interface | Customer Feedback System |
| :---: | :---: |
| <img src="docs/assets/reservation.png" width="400" alt="Reservation Interface"> | <img src="docs/assets/feedback.png" width="400" alt="Feedback System"> |

</details>

---

# ⚙️ System Setup & Execution

## 1. Configure the Environment

Clone or extract the project into your local environment path:

```bash
C:/xampp/htdocs/snackify
```

Create the environment configuration file:

```bash
cp .env.example .env
```

Update the database credentials inside the `.env` file.

---

## 2. Configure the Database

Create a MariaDB/MySQL database instance named:

```text
snackify_database
```

Then import the initialization schema:

```bash
mysql -u root -p < snackify_database.sql
```

This operation generates:

- relational tables
- foreign-key constraints
- triggers
- indexes
- transactional structures
- seed datasets

---

## 3. Start the Local Development Server

Run the PHP built-in server using the isolated public document root:

```bash
C:\xampp\php\php.exe -S localhost:8000 -t public/
```

> Adjust the PHP binary path if necessary.

---

## 4. Access the Application

Open your browser and navigate to:

```text
http://localhost:8000
```

---

# 🛡️ Security Features

The platform integrates multiple defensive layers designed to minimize modern web application attack surfaces:

- PDO prepared statements exclusively
- SQL injection mitigation
- CSRF token validation
- Session hardening policies
- RBAC privilege isolation
- Secure authentication workflows
- XSS-safe output rendering
- PRG request architecture
- BFCache mitigation mechanisms
- Secure cookie handling
- Centralized authorization controls
- Restricted filesystem exposure

---

# 📚 Technology Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.1.6 |
| Database | MariaDB 10.4.24 (MySQL) |
| Web Server | Apache 2.4.53 |
| Frontend | HTML5, CSS3, Bootstrap 5.3, Vanilla JavaScript ES6+ |
| Architecture | Three-Tier, Singleton, MVC-inspired Structure |
| Security | PDO, CSRF, RBAC, Session Hardening |

---

# 📄 License

This project is provided exclusively for educational, architectural, and secure software engineering reference purposes.

Before deploying in production environments, ensure:

- infrastructure hardening
- HTTPS enforcement
- secure credential management
- dependency auditing
- production monitoring
- security compliance validation

The authors assume no liability for improper deployment, insecure configurations, or misuse in unmanaged production environments.

---

# 👥 Authors & Academic Credentials

- **Giovanni Rutigliano** — Student ID: *781806*  
  `g.rutigliano33@studenti.uniba.it`

- **Michele Magrone** — Student ID: *778705*  
  `m.magrone11@studenti.uniba.it`

---

**Università degli Studi di Bari Aldo Moro**  
*Department of Computer Science (ITPS) — Academic Year 2024/2025*