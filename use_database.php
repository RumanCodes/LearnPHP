<?php 
include("functions.php");
include("includes/header.php");
?>

<h1 class="text-3xl font-bold text-slate-800 mb-2">Database Operations</h1>
<p class="text-slate-500 mb-8 max-w-xl">Learn to connect to databases and perform CRUD operations with MySQL and PDO.</p>

<div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-blue-500/20">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <h2 class="text-2xl font-bold text-white mb-3 relative">Database Integration</h2>
    <p class="text-white/90 max-w-lg relative">Connect your PHP applications to databases for persistent data storage. Learn MySQLi and PDO approaches.</p>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Database Connection</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">MySQLi (Object-Oriented)</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
$host = "localhost";
$username = "root";
$password = "";
$database = "myapp";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully!";

// Close connection
$conn->close();
?&gt;</pre>
        </div>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg mt-4">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PDO (Recommended)</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=myapp;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    echo "Connected via PDO!";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?&gt;</pre>
        </div>
    </div>
    
    <div class="bg-emerald-50 border-l-4 border-emerald-500 rounded-r-lg p-4 mt-4">
        <p class="text-sm text-slate-600"><strong class="text-emerald-700">Pro Tip:</strong> PDO is recommended because it supports multiple databases and has better security features. Always use prepared statements to prevent SQL injection.</p>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357 2m15.357 0H9"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">CRUD Operations</h2>
    </div>
    
    <h4 class="text-lg font-semibold text-slate-700 mb-3">CREATE - Insert Data</h4>
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">SQL Insert</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Prepared statement (safe from SQL injection)
$sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);

// Hash password before saving!
$hashedPassword = password_hash($_POST["password"], PASSWORD_DEFAULT);

$stmt->execute([
    $_POST["name"],
    $_POST["email"],
    $hashedPassword
]);

echo "User created with ID: " . $pdo->lastInsertId();
?&gt;</pre>
        </div>
    </div>
    
    <h4 class="text-lg font-semibold text-slate-700 mb-3 mt-6">READ - Fetch Data</h4>
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">SQL Select</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Fetch single row
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$user = $stmt->fetch();

// Fetch all rows
$sql = "SELECT * FROM users WHERE status = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute(["active"]);
$users = $stmt->fetchAll();

// Loop through results
foreach ($users as $row) {
    echo $row["name"] . "&lt;br&gt;";
}
?&gt;</pre>
        </div>
    </div>
    
    <h4 class="text-lg font-semibold text-slate-700 mb-3 mt-6">UPDATE - Modify Data</h4>
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">SQL Update</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
$sql = "UPDATE users SET email = ?, updated_at = NOW() WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$newEmail, $userId]);

echo "Rows updated: " . $stmt->rowCount();
?&gt;</pre>
        </div>
    </div>
    
    <h4 class="text-lg font-semibold text-slate-700 mb-3 mt-6">DELETE - Remove Data</h4>
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">SQL Delete</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Delete single record
$sql = "DELETE FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

// Delete with condition
$sql = "DELETE FROM users WHERE status = ? AND created_at < ?";
$stmt = $pdo->prepare($sql);
$stmt->execute(["inactive", $cutoffDate]);
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Working with MySQL Tables</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">SQL Create Table</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create posts table with foreign key
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);</pre>
        </div>
    </div>
</div>

<div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
    <h3 class="text-lg font-semibold text-blue-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm">✎</span>
        Hands-on Exercises
    </h3>
    <div class="bg-slate-800 rounded-lg p-4">
        <pre class="font-mono text-sm text-slate-200">Exercise 1: Connect to a MySQL database using PDO
Exercise 2: Create a "students" table with name, age, and grade columns
Exercise 3: Insert 3 student records using prepared statements
Exercise 4: Display all students in an HTML table
Exercise 5: Add update and delete functionality with confirmation</pre>
    </div>
</div>

<?php include("includes/footer.php"); ?>