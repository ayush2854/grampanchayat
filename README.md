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
5. Open your browser and navigate to:

   ```
   http://localhost/grampanchayat
   ```

---

## Database Information

> **Note:** The SQL database export file is not included in this repository.

To run the project successfully, the database structure must be recreated manually or obtained separately if available.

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
* Database export (`.sql`) file is not included in the repository.

---

## Future Improvements

Potential enhancements for future development include:

* Password change and reset functionality
* Payment history for users
* Payment monitoring dashboard for administrators
* Integration with real payment gateways
* Improved user interface and user experience
* Enhanced security measures
* Complete database documentation and setup scripts

---

## Project Status

This repository represents the project in its current state as an academic implementation. Development has been paused, but the project may be revisited and improved in the future.

---

## License

This project is shared for educational and learning purposes.
