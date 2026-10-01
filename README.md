\# 🚗 Smart Parking Management System



A web-based \*\*Parking Management System\*\* developed using \*\*PHP, HTML, CSS, JavaScript, and MySQL\*\* to simplify parking operations through digital vehicle entry, exit, parking-slot management, user authentication, and reporting.



\## 📌 About the Project



The Smart Parking Management System provides a centralized web interface for managing parking activities.



Instead of maintaining parking records manually, the system allows users/admins to manage vehicle movements and parking information digitally.



\## ✨ Features



\* 🔐 \*\*User Authentication\*\*



&#x20; \* User login

&#x20; \* User registration

&#x20; \* Secure session-based access



\* 🚘 \*\*Vehicle Entry Management\*\*



&#x20; \* Record vehicle entry

&#x20; \* Store vehicle-related information

&#x20; \* Manage parking entry records



\* 🚪 \*\*Vehicle Exit Management\*\*



&#x20; \* Record vehicle exit

&#x20; \* Update parking status

&#x20; \* Manage completed parking transactions



\* 🅿️ \*\*Parking Slot Management\*\*



&#x20; \* View available parking spaces

&#x20; \* Manage parking-slot information

&#x20; \* Track parking occupancy



\* 📊 \*\*Parking Reports\*\*



&#x20; \* View parking records

&#x20; \* Monitor entry and exit information

&#x20; \* Generate useful parking-related reports



\* 🗄️ \*\*Database Integration\*\*



&#x20; \* MySQL database

&#x20; \* PHP-based database connectivity

&#x20; \* Centralized storage of parking information



\## 🛠️ Technology Stack



| Technology | Purpose                       |

| ---------- | ----------------------------- |

| HTML5      | Web page structure            |

| CSS3       | Styling and layout            |

| JavaScript | Client-side interactions      |

| PHP        | Backend/server-side logic     |

| MySQL      | Database management           |

| XAMPP      | Local development environment |



\## 📂 Project Structure



```text

Smart-Parking-Management-System/

│

├── animation/

├── db\_connect.php

├── entry.html

├── entry.php

├── exit.html

├── exit.php

├── index.html

├── Login.html

├── login.php

├── parking-lot.html

├── reports.php

├── sign\_up.php

└── README.md

```



\## ⚙️ Installation \& Setup



\### 1. Install XAMPP



Install \[XAMPP](https://www.apachefriends.org/) and start:



\* Apache

\* MySQL



\### 2. Clone the Repository



Open Command Prompt or Git Bash:



```bash

git clone https://github.com/YOUR\_USERNAME/Smart-Parking-Management-System.git

```



Move into the project:



```bash

cd Smart-Parking-Management-System

```



\### 3. Place the Project in XAMPP



Copy the project folder into:



```text

C:\\xampp\\htdocs\\

```



The final location should be:



```text

C:\\xampp\\htdocs\\Smart-Parking-Management-System

```



\### 4. Configure MySQL



Open:



```text

http://localhost/phpmyadmin

```



Create the required database and import the project's SQL database file if provided.



\### 5. Configure Database Connection



Open:



```text

db\_connect.php

```



Update the database configuration according to your local MySQL setup.



Example:



```php

$servername = "localhost";

$username = "root";

$password = "";

$dbname = "your\_database\_name";

```



\### 6. Run the Project



Open your browser and visit:



```text

http://localhost/Smart-Parking-Management-System/

```



\## 🔄 System Workflow



```text

User

&#x20; │

&#x20; ▼

Login / Sign Up

&#x20; │

&#x20; ▼

Parking Management

&#x20; │

&#x20; ├──► Vehicle Entry

&#x20; │

&#x20; ├──► Parking Slot Management

&#x20; │

&#x20; ├──► Vehicle Exit

&#x20; │

&#x20; └──► Parking Reports

&#x20;         │

&#x20;         ▼

&#x20;      MySQL Database

```



\## 🎯 Project Objectives



\* Digitize parking management operations

\* Reduce dependency on manual parking records

\* Maintain centralized parking information

\* Simplify vehicle entry and exit management

\* Improve visibility of parking-slot availability

\* Provide an organized reporting mechanism



\## 🔮 Future Enhancements



The system can be extended with:



\* 📱 Responsive mobile interface

\* 📷 Automatic number-plate recognition

\* 💳 Online parking payments

\* 📍 Real-time parking availability

\* 🔔 Parking notifications

\* 📈 Advanced analytics and dashboards

\* ☁️ Cloud deployment

\* 🎫 QR-based parking tickets



\## 👨‍💻 Project



\*\*Smart Parking Management System\*\*



Developed as an academic web development project using PHP, MySQL, HTML, CSS, and JavaScript.



\---



⭐ If you find this project useful, consider giving the repository a star!



