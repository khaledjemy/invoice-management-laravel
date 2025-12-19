# invoice-management-laravel
Invoice &amp; Client Management System built with Laravel

# Invoice Management System (Laravel)

A simple **Invoice & Client Management System** built with Laravel and Ajax.  
The system supports **user roles (Admin / User)** and allows exporting invoices to **PDF**.

---

## ✨ Features

### 🧾 Invoice Management
- Create new invoices
- Add unlimited invoice items
- Automatic total calculation
- Edit & delete invoices
- Download invoices as PDF
- Ajax pagination without page reload

### 👥 Client Management
- Add new clients
- Edit client information
- Delete clients
- Display clients based on logged-in user

### 🔐 Roles & Permissions
- **Admin**
  - View all clients
  - View all invoices
- **User**
  - View and manage only their own clients
  - View and manage only their own invoices

> Permissions are enforced directly inside Controllers for security.

---

## 🛠️ Tech Stack

- **Laravel**
- **Blade**
- **MySQL**
- **jQuery & Ajax**
- **Bootstrap**
- **Barryvdh/DomPDF** (PDF export)

---

## 📂 Project Structure (Simplified)
