# Identity Issuing Service (IIS) 🪪

> A comprehensive web-based platform designed to digitize and streamline the application process for National Identity Cards (NIC) and Driving Licenses.

## 📖 Project Overview

The **Identity Issuing Service System** is a dynamic web application built using **Core PHP** and **MySQL**. It serves as a bridge between citizens and administrative officials, removing the hassle of manual paperwork. 

The system features two main portals:
1.  **User Portal:** For applicants to register, submit applications, and track their status.
2.  **Admin Portal:** For officials to manage applications, handle inquiries, and update service packages.

## 🚀 Key Features

### 👤 User Panel
* **Secure Authentication:** User Registration and Login with session management.
* **Dynamic Application Forms:** Apply for NICs or Driving Licenses using interactive forms.
* **Dashboard:** View application status and profile details.
* **Feedback System:** Full CRUD (Create, Read, Update, Delete) capabilities for user feedback.
* **Inquiry Module:** Send messages directly to the administration.

### 🛠 Admin Panel
* **Dashboard Overview:** Quick stats on applications.
* **Application Management:** View and process user applications.
* **Package Management:** Add, edit, or delete service packages.
* **Inquiry Handling:** Read and reply to user messages.

## 💻 Tech Stack

* **Backend:** PHP (Raw/Core)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
* **Server Environment:** Apache (via XAMPP/WAMP)

## 📂 Project Structure

├── admin/ # Admin panel logic and UI ├── content/ # User-facing CSS and assets ├── db/ # Database backup (.sql file) ├── include/ # Backend logic (DB connection, Login/Signup handlers) ├── user/ # User dashboard and application forms ├── js/ # JavaScript files └── index.php # Landing page / Entry point


## ⚙️ Installation & Setup

To run this project locally, follow these steps:

1.  **Clone the Repository**
    ```bash
    git clone [https://github.com/YourUsername/identity-issuing-service.git](https://github.com/YourUsername/identity-issuing-service.git)
    ```

2.  **Setup the Environment**
    * Move the project folder to your local server directory (e.g., `htdocs` in XAMPP or `www` in WAMP).

3.  **Database Configuration**
    * Open `phpMyAdmin`.
    * Create a new database (e.g., `iis_db`).
    * Import the SQL file located at: `db/iis_db_2024.sql`.
    * *Optional:* Update the `include/db_conn.php` file if your database credentials differ from the default (`root`, empty password).

4.  **Run the Project**
    * Open your browser and visit: `http://localhost/identity-issuing-service`
