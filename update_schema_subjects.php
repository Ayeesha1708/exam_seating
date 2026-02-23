<?php
require 'config/database.php';
$db = new Database();
$conn = $db->getConnection();

echo "<h2>Updating Database Schema...</h2>";

try {
    // 1. Create subjects table
    $sql1 = "CREATE TABLE IF NOT EXISTS subjects (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        code VARCHAR(20) NOT NULL UNIQUE,
        description TEXT
    )";
    $conn->exec($sql1);
    echo "<li>Table 'subjects' created/checked.</li>";

    // 2. Create subject_allocations table (Mapping Subject -> Dept + Year)
    $sql2 = "CREATE TABLE IF NOT EXISTS subject_allocations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        subject_id INT NOT NULL,
        department_id INT NOT NULL,
        year INT NOT NULL, -- 1, 2, 3, 4
        FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
        FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
        UNIQUE KEY unique_allocation (subject_id, department_id, year)
    )";
    $conn->exec($sql2);
    echo "<li>Table 'subject_allocations' created/checked.</li>";

    // 3. Create Sample Data if empty
    $chk = $conn->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
    if ($chk == 0) {
        $conn->exec("INSERT INTO subjects (name, code) VALUES ('Database Management Systems', 'CS8492')");
        $subId = $conn->lastInsertId();
        echo "<li>Sample Subject 'Database Management Systems' created.</li>";

        // Try to link to CSE and ECE if they exist
        // We will assume standard department names or codes exist
        $cse = $conn->query("SELECT id FROM departments WHERE code='UCS' OR name='CSE'")->fetch(PDO::FETCH_ASSOC);
        $ece = $conn->query("SELECT id FROM departments WHERE code='UEC' OR name='ECE'")->fetch(PDO::FETCH_ASSOC);

        if ($cse) {
            $conn->exec("INSERT INTO subject_allocations (subject_id, department_id, year) VALUES ($subId, {$cse['id']}, 2)");
            echo "<li>Allocated to CSE Year 2.</li>";
        }
        if ($ece) {
            $conn->exec("INSERT INTO subject_allocations (subject_id, department_id, year) VALUES ($subId, {$ece['id']}, 2)");
            echo "<li>Allocated to ECE Year 2.</li>";
        }
    } else {
        echo "<li>Subjects table already has data. Skipping sample insertion.</li>";
    }

    echo "<h3>Schema Update Complete!</h3>";

} catch (PDOException $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
