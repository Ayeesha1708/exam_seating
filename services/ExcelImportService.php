<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelImportService
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function importStudents($filePath)
    {
        $spreadsheet = IOFactory::load($filePath);
        $data = $spreadsheet->getActiveSheet()->toArray();

        // Skip header row
        array_shift($data);

        $stmtUser = $this->conn->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, 'student')");
        // Default password is 'student123' -> $2y$10$tZ... (hash this properly in production or use a helper)
        $defaultPass = password_hash('student123', PASSWORD_BCRYPT);

        $stmtDept = $this->conn->prepare("INSERT IGNORE INTO departments (name, code) VALUES (?, ?)");
        $stmtStudent = $this->conn->prepare("INSERT IGNORE INTO students (register_no, name, department_id, current_year) VALUES (?, ?, ?, ?)");

        foreach ($data as $row) {
            // Excel: Register No | Name | Department | Year
            $regNo = $row[0];
            $name = $row[1];
            $deptName = $row[2];
            $year = $row[3];

            // 1. Create User
            $stmtUser->execute([$regNo, $defaultPass]);

            // 2. Get/Create Department
            // Simple logic: Code is first 3 chars of name upper
            $deptCode = strtoupper(substr($deptName, 0, 3));
            $stmtDept->execute([$deptName, $deptCode]);

            // Get Dept ID
            $stmtGetDept = $this->conn->prepare("SELECT id FROM departments WHERE name = ?");
            $stmtGetDept->execute([$deptName]);
            $deptId = $stmtGetDept->fetchColumn();

            // 3. Create Student
            $stmtStudent->execute([$regNo, $name, $deptId, $year]);
        }
        return true;
    }

    public function importStaff($filePath)
    {
        $spreadsheet = IOFactory::load($filePath);
        $data = $spreadsheet->getActiveSheet()->toArray();
        array_shift($data);

        $stmtUser = $this->conn->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, 'staff')");
        $defaultPass = password_hash('staff123', PASSWORD_BCRYPT);

        $stmtDept = $this->conn->prepare("INSERT IGNORE INTO departments (name, code) VALUES (?, ?)");
        $stmtStaff = $this->conn->prepare("INSERT IGNORE INTO staff (employee_id, name, department_id) VALUES (?, ?, ?)");

        foreach ($data as $row) {
            // Excel: Employee ID | Name | Department
            $empId = $row[0];
            $name = $row[1];
            $deptName = $row[2];

            $stmtUser->execute([$empId, $defaultPass]);

            $deptCode = strtoupper(substr($deptName, 0, 3));
            $stmtDept->execute([$deptName, $deptCode]);

            $stmtGetDept = $this->conn->prepare("SELECT id FROM departments WHERE name = ?");
            $stmtGetDept->execute([$deptName]);
            $deptId = $stmtGetDept->fetchColumn();

            $stmtStaff->execute([$empId, $name, $deptId]);
        }
        return true;
    }

    public function importHalls($filePath)
    {
        $spreadsheet = IOFactory::load($filePath);
        $data = $spreadsheet->getActiveSheet()->toArray();
        array_shift($data);

        $stmt = $this->conn->prepare("INSERT IGNORE INTO halls (hall_no, capacity, benches) VALUES (?, ?, ?)");

        foreach ($data as $row) {
            // Excel: Hall No | Capacity | Benches
            $hallNo = $row[0];
            $capacity = $row[1];
            $benches = $row[2];

            $stmt->execute([$hallNo, $capacity, $benches]);
        }
        return true;
    }
}
