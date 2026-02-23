# Exam Seating & Invigilator System

A lightweight PHP MVC web application for managing exam seating arrangements and invigilator assignments.

## 🚀 Features
- **Role-based Access**: Admin, Staff, Student.
- **Excel Import**: Bulk upload Students, Staff, and Halls.
- **Automated Seating**:
  - Semester (2 students/bench, different depts).
  - Internal (3 students/bench, different years).
- **Invigilator Assignment**: Manual and Auto-assign modes.
- **Export**: Seating arrangements to Excel.

## 🛠️ Setup Instructions

### 1. Prerequisites
- XAMPP/WAMP/LAMP Stack (PHP 8+, MySQL).
- Composer (for dependencies).

### 2. Installation
1.  Clone or extract the project to your web server root (e.g., `htdocs/exam-system`).
2.  Install dependencies:
    ```bash
    cd exam-system
    composer install
    ```
    *(If you don't have composer, you must install it or manually include PhpSpreadsheet).*

3.  Import Database:
    - Open PHPMyAdmin.
    - Create a database named `exam_system`.
    - Import `database.sql` from the project root.

4.  Configure Database (if needed):
    - Edit `config/database.php` to match your MySQL credentials.

### 3. Usage
- Access the application: `http://localhost/exam-system`
- **Admin Login**:
  - Username: `admin`
  - Password: `admin123`
- **Student/Staff Login**:
  - Use Register No / Employee ID as username.
  - Default password for imported users: `student123` / `staff123`.

## 📂 Project Structure
```
/exam-system
  /config       # DB Connection
  /controllers  # Logic (Admin, Auth, Staff, Student)
  /models       # Data Interactions
  /services     # Core Logic (Seating, Import, Export)
  /views        # HTML Templates
  /assets       # CSS/JS
  index.php     # Router
```

## 📝 Rules for Seating
- **Semester**: Mixes two departments on a bench.
- **Internal**: Mixes years (2nd, 3rd, 4th) on a bench.
