<?php 
include("functions.php");
include("includes/header.php");
?>

<h1 class="text-3xl font-bold text-slate-800 mb-2">Data Types & Variables</h1>
<p class="text-slate-500 mb-8 max-w-xl">Learn about PHP variables, data types, math operations, and arrays.</p>

<div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-blue-500/20">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <h2 class="text-2xl font-bold text-white mb-3 relative">Variables & Data Types</h2>
    <p class="text-white/90 max-w-lg relative">PHP is loosely typed - variables don't need type declarations. Learn how to work with different data types.</p>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Variables</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// String
$name = "PHP Learning";
echo $name;

// Integer
$version = 8.2;

// Float
$price = 19.99;

// Boolean
$isAwesome = true;

// NULL
$empty = null;

// Output
echo "Version: " . $version;  // Version: 8.2
?&gt;</pre>
        </div>
    </div>
    
    <div class="bg-white border border-slate-200 rounded-xl p-5 mt-4 shadow-sm">
        <ul class="space-y-3">
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span>Variables start with <code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">$</code> followed by a letter or underscore</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span>Variable names are <strong class="text-slate-700">case-sensitive</strong> (<code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">$name</code> ≠ <code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">$Name</code>)</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span>PHP is <strong class="text-slate-700">loosely typed</strong> - same variable can hold different types</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span>Use <code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">var_dump()</code> to check variable type and value</span>
            </li>
        </ul>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Math Operations</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Math</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
$a = 10;
$b = 3;

// Basic operators
echo $a + $b;    // 13 (Addition)
echo $a - $b;    // 7  (Subtraction)
echo $a * $b;    // 30 (Multiplication)
echo $a / $b;    // 3.333... (Division)
echo $a % $b;    // 1  (Modulus/Remainder)
echo $a ** $b;   // 1000 (Power/Exponent)

// Increment/Decrement
$a++;            // 11
$a--;            // 10

// Built-in math functions
echo abs(-5);           // 5
echo round(3.7);        // 4
echo sqrt(16);          // 4
echo max(1, 5, 3);      // 5
echo min(1, 5, 3);      // 1
echo rand(1, 100);      // Random 1-100
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Indexed Arrays</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Arrays</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Array creation
$colors = array("Red", "Green", "Blue");
// or (modern syntax)
$colors = ["Red", "Green", "Blue"];

// Access elements (0-indexed)
echo $colors[0];        // Red
echo $colors[1];        // Green

// Add element
$colors[] = "Yellow";   // Appends to end
array_push($colors, "Purple");

// Array functions
count($colors);         // Number of elements
sort($colors);           // Sort ascending
rsort($colors);          // Sort descending
in_array("Red", $colors); // true/false

// Loop through array
foreach ($colors as $index => $color) {
    echo "$index: $color&lt;br&gt;";
}
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Associative Arrays</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Associative Array</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Key-Value pairs
$student = [
    "name" => "John",
    "age" => 25,
    "grade" => "A"
];

// Access by key
echo $student["name"];     // John
echo $student["age"];       // 25

// Add/Update
$student["email"] = "john@email.com";
$student["age"] = 26;

// Loop through
foreach ($student as $key => $value) {
    echo "$key: $value&lt;br&gt;";
}

// Useful functions
array_keys($student);       // Get all keys
array_values($student);     // Get all values
array_key_exists("name", $student);  // true
?&gt;</pre>
        </div>
    </div>
</div>

<div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
    <h3 class="text-lg font-semibold text-blue-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm">✎</span>
        Hands-on Exercises
    </h3>
    <div class="bg-slate-800 rounded-lg p-4">
        <pre class="font-mono text-sm text-slate-200">Exercise 1: Create variables for your name, age, and city
Exercise 2: Calculate the area of a rectangle (width × height)
Exercise 3: Create an array of 5 favorite movies, then loop through and display them
Exercise 4: Create a student associative array with name, major, and GPA
Exercise 5: Use array functions to sort and search an array</pre>
    </div>
</div>

<?php include("includes/footer.php"); ?>