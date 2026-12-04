# Atelier 3D — 3D Smart Interior and Furniture Planner

An interactive 3D web platform built with WebGL, Three.js, PHP, and MySQL that enables users and interior designers to design rooms in a 3D space, add furniture items, customize colors and positions, simulate day and evening lighting, and save floor plans in MySQL.

## Live Demo

https://eman-pro.alwaysdata.net/atelier3d/

## Key Features and Pages

- Wide architectural layout supporting both Arabic and English with clean minimal navigation and no navigation arrows.
- `index.php`: Architectural landing page with an auto-rotating gallery and highlights from the 3D model library.
- `studio.php`: Interactive 3D digital twin studio powered by Three.js and OrbitControls with 360-degree rotation, six furniture categories (sofas, chairs, marble tables, lamps, TV units, and rugs), wall and floor color customization, and day and evening lighting simulation.
- `catalog.php`: Furniture catalog displaying dimensions, pricing, and instant 3D preview options.
- `my-designs.php`: Archive of saved 3D floor plans stored in MySQL.
- `login.php`: Sign-in portal with a ready-to-use demo interior designer account.
- `admin/login.php`: Private administration panel for managing platform content.

## Local Setup (XAMPP)

1. Move the `atelier3d-interior` folder into `C:\xampp\htdocs\atelier3d-interior`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/atelier3d-interior/` in your browser.
4. Import the project database file in phpMyAdmin if tables are not created automatically.

### Demo Credentials

- **Demo Designer Account:** Use the demo login button in the top bar or sign in with `architect@atelier3d.io` / `demo1234`.
- **Admin Panel:** Open `http://localhost/atelier3d-interior/admin/login.php` and sign in with `admin` / `admin123`.

## Deployment on AlwaysData

- **Live URL:** https://eman-pro.alwaysdata.net/atelier3d/
- Upload the project files to the web directory and configure the MySQL host, database name, username, and password in the project configuration file.
