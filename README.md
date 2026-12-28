# Smart Parking Management System

A web-based **Smart Parking Management System** developed using PHP, MySQL, HTML, CSS, and JavaScript, with an additional Python-based animation application. The project provides a centralized interface for user authentication, vehicle entry and exit management, parking-lot viewing, and parking reports.

## 1. Overview

The Smart Parking Management System is developed to simplify basic parking operations through a web-based application.

The main application uses PHP for server-side processing and MySQL for database connectivity. It provides separate interfaces for user registration, login, vehicle entry, vehicle exit, parking-lot viewing, and report access.

The project also includes a separate Python application in the `animation/` directory. This module contains HTML templates and static resources used for visual parking animations and operates independently of the main PHP application.

## 2. Features

**User Authentication**
- User registration and login functionality.
- Database connectivity for authentication-related operations.

**Vehicle Entry and Exit**
- Separate interfaces for recording vehicle entry and exit.
- PHP-based processing of vehicle-related information.
- Maintenance of parking entry and exit records.

**Parking-Lot Interface**
- Dedicated parking-lot viewing page.
- Centralized access to parking-related application pages.

**Parking Reports**
- Dedicated reporting interface.
- Access to stored parking-related information.

**Animation Module**
- Independent Python application.
- HTML templates for animation-related pages.
- CSS, JavaScript, and image resources for visual presentation.

## 3. Technology Stack

| Technology | Application |
|---|---|
| HTML5 | Web page structure |
| CSS3 | Interface styling and layout |
| JavaScript | Client-side functionality |
| PHP | Server-side processing |
| MySQL | Database connectivity and storage |
| Python | Separate animation application |
| XAMPP | Local development environment |

## 4. Project Structure

The repository contains the following application components:

```text
ParkingSystem/
└── ParkingSystem/
    ├── animation/
    │   ├── app.py
    │   ├── static/
    │   │   ├── css/
    │   │   │   └── style.css
    │   │   ├── images/
    │   │   │   └── car.jpg
    │   │   └── js/
    │   │       └── script.js
    │   └── templates/
    │       ├── animation.html
    │       └── index.html
    │
    ├── db_connect.php
    ├── entry.html
    ├── entry.php
    ├── exit.html
    ├── exit.php
    ├── index.html
    ├── Login.html
    ├── login.php
    ├── parking-lot.html
    ├── reports.php
    ├── sign_up.php
    ├── .gitignore
    └── README.md
```

## 5. Application Workflow

The project consists of two independently executed components.

### Main Parking Management Application

1. **Authentication:** Users access the application through the registration and login interfaces.
2. **Vehicle Entry:** Vehicle information is submitted through the entry interface and handled by the corresponding PHP script.
3. **Parking-Lot View:** Users can access the parking-lot interface to view parking-related information.
4. **Vehicle Exit:** Vehicle departure information is submitted through the exit interface and processed by PHP.
5. **Reports:** Parking-related records can be accessed through the reporting page.

### Python Animation Application

The animation module is located in the `animation/` directory and is executed separately using `app.py`. It uses HTML templates and static resources to present the animation interface.

## 6. Installation and Configuration

### Prerequisites

Ensure that the following software is available:

- PHP
- Apache Web Server
- MySQL
- Python 3
- Git
- Modern web browser

[XAMPP](https://www.apachefriends.org/) can be used to provide the local Apache, PHP, and MySQL environment.

### 6.1 Clone the Repository

Clone the repository using Git:

```bash
git clone <YOUR_REPO_URL>
```

Navigate to the project directory:

```bash
cd ParkingSystem/ParkingSystem
```

### 6.2 Configure the PHP Environment

1. Copy the project directory into the XAMPP `htdocs` folder.
2. Open the XAMPP Control Panel.
3. Start the Apache and MySQL services.

### 6.3 Configure the Database

1. Open phpMyAdmin at `http://localhost/phpmyadmin`.
2. Create the MySQL database required by the application.
3. Create the necessary database tables according to the queries used in the PHP source files.
4. Configure the database connection in `db_connect.php`.

**Database Note:** The provided project archive does not include a separate SQL export file. The database schema must be configured based on the existing application source code.

### 6.4 Launch the Web Application

Open the following address in a browser:

```text
http://localhost/ParkingSystem/ParkingSystem/
```

The login interface can also be accessed directly:

```text
http://localhost/ParkingSystem/ParkingSystem/Login.html
```

### 6.5 Launch the Animation Application

Navigate to the animation directory:

```bash
cd animation
```

Execute the Python application:

```bash
python app.py
```

Refer to the imports and configuration in `app.py` to identify any required Python packages and the application URL.

## 7. Project Considerations

- The main parking management application and the Python animation module operate independently.
- The PHP application requires a correctly configured MySQL database.
- The database schema is not supplied as a separate SQL export in the provided archive.
- Python dependencies must be installed according to the requirements of `animation/app.py`.
- Database credentials and sensitive configuration information should not be committed to the repository.

## 8. Future Enhancements

The application can be extended with the following improvements:

- Real-time synchronization of parking-slot information.
- Automatic Number Plate Recognition (ANPR).
- Online parking payment integration.
- QR-based parking tickets.
- Improved mobile-responsive interface.
- Parking-related notifications.
- Advanced parking reports and analytics.
- Cloud-based application deployment.
  
## 9. Project Presentation

[View Smart Parking Management System Presentation (PDF)](YOUR-PDF-FILENAME.pdf)

## 10. Project Information

| Attribute | Details |
|---|---|
| Project | Smart Parking Management System |
| Category | Web Application |
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Additional Application | Python-Based Animation |
| Development Environment | XAMPP |

This project was developed as an academic web development project, demonstrating the integration of frontend technologies, PHP-based server-side processing, relational database connectivity, and a separate Python-based animation application.
