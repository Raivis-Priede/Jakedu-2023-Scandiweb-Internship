# Custom MVC Product Management System

A lightweight, object-oriented PHP web application built using a custom Model-View-Controller (MVC) architecture. This project showcases enterprise-ready infrastructure design including object-oriented patterns, custom routing, data validation, and containerized deployment pipelines.

🚀 Key Features
* Custom MVC Architecture: Implemented completely from scratch without external heavy frameworks to demonstrate core design pattern mastery.
* Inversion of Control / Dependency Injection: Decoupled dependencies by injecting application core contexts (`App`, `Template`) via class constructors.
* Custom Routing System: Dynamic HTTP Request Dispatcher handling explicit `GET` and `POST` routes natively.
* Validation & Logging Engine: Built-in validation controllers and error logging utilities (`Logger.php`) to capture application states.
* Modern Frontend: Fully responsive UI constructed using Bootstrap, custom SCSS/CSS layers, and asynchronous JavaScript interactions (`add.js`, `list.js`).
* Containerized Infrastructure: Complete environment orchestration via Docker, utilizing separate production and development tracking states.

---

🛠️ Tech Stack & Architecture

* Backend: PHP 8.x (Object-Oriented, Namespaces, Strict Typing patterns)
* Frontend: Bootstrap, JavaScript (ES6+), HTML5, SCSS / CSS3
* Database: MySQL / Relational Database Strategy (`database.sql`)
* Infrastructure & DevOps: Docker, Docker Compose, Nginx Web Server, Linux (Ubuntu environment testing target)
