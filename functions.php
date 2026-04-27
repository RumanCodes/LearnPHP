<?php 

// function Hello(){
//     echo "Hello Function";
// }
// function Sidebar(){
//     $title = "Sidebar";
//     echo $title;
// }
function Navbar(){
    $activePage = basename($_SERVER['PHP_SELF']); // taking the self url
    // echo $activePage; 

    $rows = file("includes/navbar.txt");
    // print_r($rows);

    echo "<ul class='nav'>";

   foreach($rows as $row){
        // print_r($row);
        $nav = explode("=>", $row);
        // print_r($nav);
        $page = trim($nav[0]);
        // print_r($page);
        // echo "<br>";
        $link = trim($nav[1]);
        // print_r($link);

        if($link == $activePage){
            echo "<li class='active_link'><a href='{$link}'>$page </a></li>";
        }else{
            echo "<li><a href='{$link}'>$page </a></li>";
        }

   }

    echo "</ul>";

}


// Get Title

function getTitle(){
    $activePage = basename($_SERVER['PHP_SELF']);
    // echo $activePage;
    $rows = file("includes/navbar.txt");
    // print_r($rows);

    foreach($rows as $row){
        // print_r($row);
        $navItem = explode("=>", $row);
        // echo $navItem[1];
        $page = trim($navItem[0]);
        $link = trim($navItem[1]);
        // echo $link;
        if($link == $activePage){
            echo "<h3>".$page."</h3>";
        }else{
            
        }
    }

}


//Developer Information

function devInfo(){
    // echo "Developer";

    $rows = file("includes/developer_info.txt");

    echo "<ul class='dev_info'>";
    // print_r($rows);
    foreach($rows as $row){
        echo "<li>" . $row."</li>"; 
    }
    echo "</ul>";

}

// Footer COpywrite 

function footerCopy(){
    echo "<p>copywrite@2023 Made with Passion</p>";
}

// Control Structures
function controlStructures(){
    echo "<h3>If...Else Statements ⇒</h3>";
    echo "<pre><code>";
    echo '// Basic If-Else
$age = 18;

if ($age >= 18) {
    echo "You are an adult";
} else {
    echo "You are a minor";
}

// Elseif
$score = 75;
if ($score >= 90) {
    echo "Grade: A";
} elseif ($score >= 80) {
    echo "Grade: B";
} elseif ($score >= 70) {
    echo "Grade: C";
} else {
    echo "Grade: F";
}

// Ternary Operator (short form)
echo $age >= 18 ? "Adult" : "Minor";
';
    echo "</code></pre>";

    echo "<h3>Switch Statement ⇒</h3>";
    echo "<pre><code>";
    echo '// Switch - compare one value to multiple cases
$day = "Monday";

switch ($day) {
    case "Monday":
        echo "Start of work week";
        break;
    case "Friday":
        echo "Almost weekend!";
        break;
    case "Saturday":
    case "Sunday":
        echo "Weekend!";
        break;
    default:
        echo "Regular day";
}
';
    echo "</code></pre>";

    echo "<h3>Loops ⇒</h3>";
    echo "<pre><code>";
    echo '// For Loop
for ($i = 0; $i < 5; $i++) {
    echo "Number: $i &lt;br&gt;";
}

// While Loop
$count = 1;
while ($count <= 5) {
    echo "Count: $count &lt;br&gt;";
    $count++;
}

// Do-While Loop (runs at least once)
do {
    echo "Runs once";
} while (false);

// Foreach Loop (for arrays)
$colors = ["Red", "Green", "Blue"];
foreach ($colors as $index => $color) {
    echo "$index: $color &lt;br&gt;";
}
';
    echo "</code></pre>";
}

function controlTest(){
    echo "<h3 class='text-center'>Test Your Self ⇒ Question in Below</h3>";
    echo "<div class='test_box'>";
    echo "<pre><code>";
    echo '// Exercise 1: Write a if-else to check if a number is even or odd
// Exercise 2: Create a switch for days of the week
// Exercise 3: Use a for loop to print even numbers from 1 to 20
// Exercise 4: Create a while loop that counts down from 10 to 1
// Exercise 5: Use foreach to print all values from an associative array
';
    echo "</code></pre>";
    echo "</div>";
}

// Custom Functions
function customFunctionsIntro(){
    echo "<h3>Creating Functions ⇒</h3>";
    echo "<pre><code>";
    echo '// Basic function
function greet() {
    echo "Hello, World!";
}
greet();  // Call the function

// Function with parameters
function greetUser($name) {
    echo "Hello, $name!";
}
greetUser("John");  // Hello, John!

// Function with return value
function add($a, $b) {
    return $a + $b;
}
$result = add(5, 3);  // 8

// Default parameter value
function welcome($name = "Guest") {
    echo "Welcome, $name";
}
welcome();        // Welcome, Guest
welcome("Anna");  // Welcome, Anna
';
    echo "</code></pre>";
}

function customFunctionsAdvanced(){
    echo "<h3>Advanced Functions ⇒</h3>";
    echo "<pre><code>";
    echo '// Passing by reference
function addFive(&$num) {
    $num += 5;
}
$value = 10;
addFive($value);
echo $value;  // 15

// Returning multiple values
function getStats($numbers) {
    return [
        "sum" => array_sum($numbers),
        "avg" => array_sum($numbers) / count($numbers),
        "min" => min($numbers),
        "max" => max($numbers)
    ];
}
$data = [10, 20, 30];
$stats = getStats($data);

// Variable functions
$func = "strlen";
echo $func("Hello");  // 5

// Anonymous functions
$greet = function($name) {
    return "Hello, $name";
};
';
    echo "</code></pre>";
}

function customFunctionTest(){
    echo "<h3 class='text-center'>Test Your Self ⇒ Question in Below</h3>";
    echo "<div class='test_box'>";
    echo "<pre><code>";
    echo '// Exercise 1: Create a function that checks if a number is prime
// Exercise 2: Create a function that reverses a string
// Exercise 3: Create a function that calculates factorial
// Exercise 4: Create a function that finds the largest of 3 numbers
// Exercise 5: Use anonymous function with array_map()
';
    echo "</code></pre>";
    echo "</div>";
}

// Built-in Functions
function stringFunctions(){
    echo "<h3>String Functions ⇒</h3>";
    echo "<pre><code>";
    echo '// String manipulation
$text = "Hello World";

strlen($text);           // 11
str_word_count($text);    // 2
strrev($text);           // "dlroW olleH"
strtolower($text);       // "hello world"
strtoupper($text);       // "HELLO WORLD"
ucwords($text);          // "Hello World"

// Finding and replacing
strpos($text, "World");   // 6 (position)
str_replace("World", "PHP", $text);  // "Hello PHP"

// String splitting
explode(" ", $text);     // ["Hello", "World"]
substr($text, 0, 5);     // "Hello"
trim($text);             // Remove whitespace
';
    echo "</code></pre>";
}

function arrayFunctions(){
    echo "<h3>Array Functions ⇒</h3>";
    echo "<pre><code>";
    echo '// Creating arrays
$nums = range(1, 10);         // [1,2,3,4,5,6,7,8,9,10]
$filled = array_fill(0, 5, "X");  // ["X","X","X","X","X"]

// Searching
in_array("red", $colors);     // true/false
array_search("red", $colors); // index or false
array_key_exists("name", $arr);  // true/false

// Filtering and mapping
$numbers = [1, 2, 3, 4, 5];
$even = array_filter($numbers, fn($n) => $n % 2 == 0);
$squared = array_map(fn($n) => $n ** 2, $numbers);

// Sorting
sort($array);          // Sort values (ascending)
rsort($array);         // Sort values (descending)
ksort($array);         // Sort by keys
asort($array);         // Sort by values, keep keys
';
    echo "</code></pre>";
}

function dateFunctions(){
    echo "<h3>Date & Time Functions ⇒</h3>";
    echo "<pre><code>";
    echo '// Current date/time
date("Y-m-d");         // 2026-04-27
date("H:i:s");         // 15:30:45
date("l, F j, Y");     // Monday, April 27, 2026

// Creating custom dates
mktime(0, 0, 0, 4, 27, 2026);  // Timestamp
strtotime("+1 week");          // Next week timestamp
strtotime("last Monday");     // Last Monday timestamp

// Formatting
$timestamp = time();
date("d/m/Y H:i", $timestamp);

// Comparing dates
$date1 = strtotime("2026-01-01");
$date2 = strtotime("2026-12-31");
$diff = $date2 - $date1;  // Difference in seconds
';
    echo "</code></pre>";
}

function builtInTest(){
    echo "<h3 class='text-center'>Test Your Self ⇒ Question in Below</h3>";
    echo "<div class='test_box'>";
    echo "<pre><code>";
    echo '// Exercise 1: Use strpos() to find the position of "php" in "I love PHP"
// Exercise 2: Create an array and use array_filter() to get values > 10
// Exercise 3: Use date() to display the current date in format: DD-MM-YYYY
// Exercise 4: Use str_replace() to replace all vowels with "*"
// Exercise 5: Use array_map() to convert ["john", "jane"] to ["JOHN", "JANE"]
';
    echo "</code></pre>";
    echo "</div>";
}

// Form Data
function formBasics(){
    echo "<h3>HTML Form Basics ⇒</h3>";
    echo "<pre><code>";
    echo '&lt;!-- GET method - data visible in URL --&gt;
&lt;form action="process.php" method="GET"&gt;
    &lt;input type="text" name="username"&gt;
    &lt;input type="submit"&gt;
&lt;/form&gt;

// GET data appears in URL: process.php?username=john

// POST method - data hidden in request
&lt;form action="process.php" method="POST"&gt;
    &lt;input type="text" name="username"&gt;
    &lt;input type="password" name="password"&gt;
    &lt;input type="submit"&gt;
&lt;/form&gt;
';
    echo "</code></pre>";
    echo "<p><strong>GET vs POST:</strong></p>";
    echo "<ul>";
    echo "<li><code>GET</code> - Data in URL, limited size, good for searches</li>";
    echo "<li><code>POST</code> - Data hidden, larger data, good for forms</li>";
    echo "</ul>";
}

function formHandling(){
    echo "<h3>Handling Form Data in PHP ⇒</h3>";
    echo "<pre><code>";
    echo '// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    
    // Sanitize input
    $name = htmlspecialchars(trim($name));
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    
    // Validate
    if (empty($name)) {
        echo "Name is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
    } else {
        echo "Welcome, $name!";
    }
}

// Display form data
echo "Name: " . $_POST["name"] ?? "";
echo "Email: " . $_POST["email"] ?? "";
';
    echo "</code></pre>";
}

function formValidation(){
    echo "<h3>Form Validation ⇒</h3>";
    echo "<pre><code>";
    echo '// Required field validation
if (empty($_POST["name"])) {
    $errors[] = "Name is required";
}

// Email validation
if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email";
}

// Number validation
if (!filter_var($_POST["age"], FILTER_VALIDATE_INT)) {
    $errors[] = "Age must be a number";
}

// URL validation
if (!filter_var($_POST["website"], FILTER_VALIDATE_URL)) {
    $errors[] = "Invalid URL";
}

// Length validation
if (strlen($_POST["password"]) < 8) {
    $errors[] = "Password must be at least 8 characters";
}
';
    echo "</code></pre>";
}

function formTest(){
    echo "<h3 class='text-center'>Test Your Self ⇒ Question in Below</h3>";
    echo "<div class='test_box'>";
    echo "<pre><code>";
    echo '// Exercise 1: Create a contact form with name, email, and message
// Exercise 2: Add validation to check if email is valid
// Exercise 3: Sanitize all form inputs before displaying
// Exercise 4: Create a registration form (username, password, confirm password)
// Exercise 5: Display all form errors at the top of the form
';
    echo "</code></pre>";
    echo "</div>";
}

// Database (simulated without actual DB)
function databaseIntro(){
    echo "<h3>Database Connections in PHP ⇒</h3>";
    echo "<pre><code>";
    echo '// MySQLi Connection (Object-Oriented)
$conn = new mysqli("localhost", "username", "password", "database");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully!";

// PDO Connection (Recommended)
try {
    $pdo = new PDO("mysql:host=localhost;dbname=database", "username", "password");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected via PDO!";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
';
    echo "</code></pre>";
}

function databaseCRUD(){
    echo "<h3>CRUD Operations ⇒</h3>";
    echo "<pre><code>";
    echo '// CREATE - Insert data
$sql = "INSERT INTO users (name, email) VALUES (?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute(["John", "john@email.com"]);

// READ - Fetch data
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([1]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// UPDATE - Modify data
$sql = "UPDATE users SET email = ? WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute(["new@email.com", 1]);

// DELETE - Remove data
$sql = "DELETE FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([1]);
';
    echo "</code></pre>";
}

function databaseTest(){
    echo "<h3 class='text-center'>Test Your Self ⇒ Question in Below</h3>";
    echo "<div class='test_box'>";
    echo "<pre><code>";
    echo '// Exercise 1: Connect to a MySQL database using PDO
// Exercise 2: Create a "students" table with name, age, grade columns
// Exercise 3: Insert 3 student records using prepared statements
// Exercise 4: Display all students in an HTML table
// Exercise 5: Add update and delete functionality
';
    echo "</code></pre>";
    echo "</div>";
}

//Learning Path 
function learPath(){
    echo "<h3>Learning Path Overview ⇒ </h3>";
    $rows = file("includes/lear_path.txt");

    echo "<ol class='learn_path'>";

    foreach($rows as $row){
        // echo "<li>" . $row . "</li>";
        $list = explode(":", $row);
        $f_list = trim($list[0]);
        $l_list = trim($list[1]);
        $sub_list = explode("=>", $l_list);
        echo "<li>" . $f_list;
             echo "<ul>";
                    echo "<li>" . $sub_list[0];
                        echo "<ul>";
                            echo "<li>" . $sub_list[1]."</li>";
                        echo "</ul>";
                    echo "</li>"; 
             echo "</ul>";
        echo "</li>";
    }

    echo "</ol>";
}

// Embedding PHP 
function embe_PHP(){
    echo "<h3>Embedding PHP in HTML ⇒ </h3>";

    $rows = file("includes/embe_php.txt");
    // print_r($rows);
    echo "<ol class='mylist'>";

    foreach($rows as $row){
        echo "<li>" . $row ."</li>";
    }
    echo "</ol>";
}
//Dynamic Data in PHP 
function dynamicData(){
    echo "<h3>Dynamic Data in PHP ⇒ </h3>";

    $rows = file("includes/dynamic_data.txt");

    foreach($rows as $row){
        echo "<pre> <code>";
        echo "<p>" . $row . "</p>";
        echo "</code> </pre>";
    }
}
// PHP Comments
function insertComment(){

    echo "<h3>Inserting Comments in PHP ⇒ </h3>";
    $rows = file("includes/insert_comment.txt");
    // print_r($rows);
    echo "<table class='table table-bordered'>";

    foreach($rows as $row){

        $table = explode("=>", $row);
        echo "<tbody>";
            echo "<tr>";
                echo "<td class='col'>".$table[0]."</td>";
                echo "<td class='col'>".$table[1]."</td>";
            echo "</>";   
        echo "</tbody>";
    }

    echo "</table>";
}

// Practics Section 01 

function test1(){
    echo "<div class='test_box'>";
        
        echo "<h3 class='text-center'>Test Your Self ⇒ Question in Below</h3>";
        $rows = file("includes/test_1.txt");
        echo "<pre> <code>";
         foreach($rows as $row){
            echo "<p>".$row."</p>";
         }
        echo "</code> </pre>";
        
        echo "<div class='answer_box'>";

        echo "</div>";

    echo "</div>";
}


// Data Types Part 
function variablePHP(){
    echo "<h3>Variables in PHP ⇒</h3>";
    echo "<pre><code>";
    echo '// Declaring variables
$name = "PHP Learning";
$version = 8.2;
$isAwesome = true;

// Output
echo $name;           // PHP Learning
echo $version;        // 8.2
echo $isAwesome;      // 1 (true)
';
    echo "</code></pre>";
    echo "<p><strong>Key Points:</strong></p>";
    echo "<ul>";
    echo "<li>Variables start with <code>$</code> sign</li>";
    echo "<li>No need to declare type - PHP is loosely typed</li>";
    echo "<li>Variable names are case-sensitive</li>";
    echo "</ul>";
}
function mathPHP(){
    echo "<h3>Math Operations in PHP ⇒</h3>";
    echo "<pre><code>";
    echo '// Basic Math
$a = 10;
$b = 3;

echo $a + $b;    // 13 (Addition)
echo $a - $b;    // 7  (Subtraction)
echo $a * $b;    // 30 (Multiplication)
echo $a / $b;    // 3.333... (Division)
echo $a % $b;    // 1  (Modulus)
echo $a ** $b;   // 1000 (Power)

// Increment/Decrement
echo ++$a;       // 11
echo --$a;       // 10
';
    echo "</code></pre>";
    echo "<p><strong>Built-in Math Functions:</strong></p>";
    echo "<ul>";
    echo "<li><code>abs()</code> - Absolute value</li>";
    echo "<li><code>round()</code> - Round a number</li>";
    echo "<li><code>sqrt()</code> - Square root</li>";
    echo "<li><code>max()</code> / <code>min()</code> - Find highest/lowest</li>";
    echo "<li><code>rand()</code> - Generate random number</li>";
    echo "</ul>";
}
function arrayPHP(){
    echo "<h3>Arrays in PHP ⇒</h3>";
    echo "<pre><code>";
    echo '// Indexed Array
$colors = array("Red", "Green", "Blue");
// or
$colors = ["Red", "Green", "Blue"];
echo $colors[0];        // Red

// Array Functions
count($colors);         // 3
array_push($colors, "Yellow");
sort($colors);          // Sort alphabetically

// Loop through array
foreach ($colors as $color) {
    echo $color . "&lt;br&gt;";
}
';
    echo "</code></pre>";
}
function assosArray(){
    echo "<h3>Associative Arrays in PHP ⇒</h3>";
    echo "<pre><code>";
    echo '// Key-Value pairs
$student = [
    "name" => "John",
    "age" => 25,
    "grade" => "A"
];

// Access values
echo $student["name"];     // John
echo $student["age"];       // 25

// Loop through associative array
foreach ($student as $key => $value) {
    echo "$key: $value&lt;br&gt;";
}

// Useful functions
array_keys($student);       // Get all keys
array_values($student);     // Get all values
array_key_exists("name", $student);  // Check if key exists
';
    echo "</code></pre>";
}
function test2(){
    echo "<h3 class='text-center'>Test Your Self ⇒ Question in Below</h3>";
    echo "<div class='test_box'>";
    echo "<pre><code>";
    echo '// Exercise 1: Create a variable and print it
// Exercise 2: Calculate 15 + 25 using variables
// Exercise 3: Create an array of 5 numbers and find the sum
// Exercise 4: Create an associative array for a book (title, author, year)
// Exercise 5: Use a for loop to print numbers 1 to 10
';
    echo "</code></pre>";
    echo "</div>";
}


?>