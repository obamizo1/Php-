<?php
// Create database if not exists
$conn = mysqli_connect('localhost', 'root', '', '', 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE DATABASE IF NOT EXISTS student_system";
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully or already exists<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}

mysqli_close($conn);

// Now create tables
$conn = mysqli_connect('localhost', 'root', '', 'student_system', 3307);

$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_students = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    course VARCHAR(100) NOT NULL,
    reg_number VARCHAR(50) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql_users)) {
    echo "Users table created successfully<br>";
} else {
    echo "Error creating users table: " . mysqli_error($conn) . "<br>";
}

if (mysqli_query($conn, $sql_students)) {
    echo "Students table created successfully<br>";
} else {
    echo "Error creating students table: " . mysqli_error($conn) . "<br>";
}

// Insert default admin user
$check = mysqli_query($conn, "SELECT id FROM users WHERE email = 'admin@student.com'");
if (mysqli_num_rows($check) == 0) {
    $password = password_hash('password', PASSWORD_DEFAULT);
    $sql_admin = "INSERT INTO users (name, email, password, role) VALUES ('Admin User', 'admin@student.com', '$password', 'Admin')";
    if (mysqli_query($conn, $sql_admin)) {
        echo "Admin user created successfully<br>";
        echo "<br><strong>Login Credentials:</strong><br>";
        echo "Email: admin@student.com<br>";
        echo "Password: password<br>";
    }
} else {
    echo "Admin user already exists<br>";
}

mysqli_close($conn);

echo "<br><a href='index.php'>Go to Homepage</a> | <a href='login.php'>Go to Login</a>";
?>
