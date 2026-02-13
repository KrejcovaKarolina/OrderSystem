# Course Order System (PHP OOP)

A modular, object-oriented order processing system built with raw PHP 8.2+ without frameworks. The application simulates an e-shop checkout process for IT courses, featuring real-time price calculation, robust validation, and dynamic form handling.

## 🚀 Key Features

- **Object-Oriented Design:** codebase structured into strict classes (`Order`, `Customer`, `BillingProfile`).
- **Dynamic Frontend:**
  - Real-time price and VAT calculation based on quantity.
  - Smart toggle between "Personal" and "Company" billing (shows/hides inputs for Company ID/VAT ID).
- **Robust Validation:**
  - **Client-side:** HTML5 patterns and custom JavaScript validation.
  - **Server-side:** PHP strict type checking and sanitization (`htmlspecialchars`).
- **Sticky Forms:** Save user input after a failed validation attempt so users don't have to re-type everything.
- **Composer Integration:** Uses PSR-4 autoloading for class management.

## 🛠 Tech Stack

- **Backend:** PHP 8.2+ (Strict Types)
- **Frontend:** HTML5, CSS3 (Variables, Flexbox), Vanilla JavaScript (ES6+)
- **Tooling:** Composer, Prettier
- **Server:** Apache

## ⚙️ Setup Instructions

To run this project locally, follow these steps:

### 1. Clone the repository

- git clone https://github.com/KrejcovaKarolina/OrderSystem.git

### 2. Install dependencies

- This project uses Composer. Run this command in the root folder to generate the vendor directory:
- composer install

### 3. Run the server

- You can use XAMPP, WAMP, or the built-in PHP server:
- php -S localhost:8000
