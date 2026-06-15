# Grampanchayat Management System

## Overview

The **Grampanchayat Management System** is a basic web-based application developed to digitize the management of Gram Panchayat tax records and payments. The system allows administrators to manage tax information for registered users, while users can view their tax details, make demonstration payments, and download payment receipts.

This project was developed as part of the **Community Engagement Project** during undergraduate studies to explore the practical application of web development concepts. The repository represents the project in its current state and may be enhanced with additional features in the future.

---

## Features

### User Features

* User registration
* User login and authentication
* View assigned tax details
* Pay water and house taxes through a demonstration payment process
* Download payment receipts in PDF format
* Update username and email information

### Admin Features

* Admin login
* View registered users
* Update water tax details
* Update house tax details

---

## Technologies Used

* **PHP** – Backend development
* **MySQL** – Database management
* **HTML** – Frontend structure
* **XAMPP** – Local development environment
* **FPDF** – PDF generation for payment receipts

---

## Installation and Setup

### Prerequisites

* XAMPP
* PHP
* MySQL

### Steps to Run the Project

1. Install and start **XAMPP**.

2. Start the **Apache** and **MySQL** services.

3. Clone this repository or download it as a ZIP file.

4. Copy the project folder into the `htdocs` directory of XAMPP.

5. Open **phpMyAdmin** and create a database named:

   ```
   grampanchayat
   ```

6. Import the provided `grampanchayat.sql` file into the database.

7. Open your browser and navigate to:

   ```
   http://localhost/grampanchayat
   ```

---

## Database Information

A sample database export file, **`grampanchayat.sql`**, is included in this repository.

The SQL file contains:

* Database structure required by the application
* Sample user accounts
* Sample tax records for testing purposes

Import this file into phpMyAdmin before running the project.

---

## Sample Login Credentials

### Admin Account

* Email: `admin@example.com`
* Password: `admin123`

### User Account

* Email: `user1@example.com`
* Password: `user123`

> These accounts are provided solely for demonstration and testing purposes.

---

## Payment Disclaimer

This project does **not** integrate any real payment gateway.

The payment functionality is implemented solely for academic and demonstration purposes. No actual financial transactions are processed through this application.

---

## Current Limitations

The project reflects its current academic implementation and has some limitations:

* Users cannot change their passwords.
* Payment history tracking is not implemented.
* Administrators cannot view a consolidated payment history.
* The application is intended for demonstration and learning purposes and is not production-ready.

---

## Future Improvements

Potential enhancements for future development include:

* Password change and reset functionality
* Payment history for users
* Payment monitoring dashboard for administrators
* Integration with real payment gateways
* Improved user interface and user experience
* Enhanced security measures
* Better validation and error handling
* Expanded administrative features

---

## Project Status

This repository represents the project in its current state as an academic implementation. Development has been paused, but the project may be revisited and improved in the future.

---

## License

This project is shared for educational and learning purposes.
