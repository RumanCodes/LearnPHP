<?php 
include("functions.php");
include("includes/header.php");
?>

<h1 class="text-3xl font-bold text-slate-800 mb-2">Control Structures</h1>
<p class="text-slate-500 mb-8 max-w-xl">Master conditionals and loops to control the flow of your PHP programs.</p>

<div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-blue-500/20">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <h2 class="text-2xl font-bold text-white mb-3 relative">Control Flow</h2>
    <p class="text-white/90 max-w-lg relative">Control structures let you make decisions and repeat actions in your code. Essential for building dynamic applications.</p>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">If...Else Statements</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Conditionals</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
$age = 18;

// Basic if-else
if ($age >= 18) {
    echo "You are an adult";
} else {
    echo "You are a minor";
}

// Elseif chain
$score = 85;
if ($score >= 90) {
    echo "Grade: A";
} elseif ($score >= 80) {
    echo "Grade: B";
} elseif ($score >= 70) {
    echo "Grade: C";
} else {
    echo "Grade: F";
}

// Ternary operator (short form)
$result = $age >= 18 ? "Adult" : "Minor";
echo $result;

// Null coalescing
$name = $_GET['name'] ?? "Guest";

// Comparison operators: ==, ===, !=, !==, <, >, <=, >=
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Switch Statement</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Switch</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
$day = "Friday";

switch ($day) {
    case "Monday":
        echo "Start of work week";
        break;
    case "Tuesday":
    case "Wednesday":
    case "Thursday":
        echo "Mid-week work";
        break;
    case "Friday":
        echo "Almost weekend!";
        break;
    case "Saturday":
    case "Sunday":
        echo "Weekend!";
        break;
    default:
        echo "Invalid day";
}

// Switch with match (PHP 8+)
$result = match($day) {
    "Monday" => "Start of week",
    "Friday" => "End of week",
    default => "Regular day"
};
?&gt;</pre>
        </div>
    </div>
    
    <div class="bg-emerald-50 border-l-4 border-emerald-500 rounded-r-lg p-4 mt-4">
        <p class="text-sm text-slate-600"><strong class="text-emerald-700">Pro Tip:</strong> Use <code class="bg-slate-800 text-emerald-400 px-1 py-0.5 rounded text-xs font-mono">switch</code> when comparing one value against multiple conditions. It's cleaner than multiple if-else statements.</p>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357 2m15.357 0H9"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Loops</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Loops</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// For loop - when you know iterations
for ($i = 0; $i < 5; $i++) {
    echo "Number: $i&lt;br&gt;";
}

// While loop - condition checked first
$count = 1;
while ($count <= 5) {
    echo "Count: $count&lt;br&gt;";
    $count++;
}

// Do-While - runs at least once
do {
    echo "Runs once";
} while (false);

// Foreach - iterate over arrays
$colors = ["Red", "Green", "Blue"];
foreach ($colors as $index => $color) {
    echo "$index: $color&lt;br&gt;";
}

// Break and Continue
for ($i = 0; $i < 10; $i++) {
    if ($i == 3) continue;  // Skip 3
    if ($i == 8) break;      // Stop at 8
    echo $i;
}
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Nested Loops</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">Nested Loops</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Multiplication table
echo "&lt;table border='1'&gt;";
for ($row = 1; $row <= 5; $row++) {
    echo "&lt;tr&gt;";
    for ($col = 1; $col <= 5; $col++) {
        echo "&lt;td&gt;" . ($row * $col) . "&lt;/td&gt;";
    }
    echo "&lt;/tr&gt;";
}
echo "&lt;/table&gt;";

// 2D Array iteration
$matrix = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];
foreach ($matrix as $row) {
    foreach ($row as $value) {
        echo $value . " ";
    }
    echo "&lt;br&gt;";
}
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
        <pre class="font-mono text-sm text-slate-200">Exercise 1: Write a if-else to check if a number is even or odd
Exercise 2: Create a switch that outputs the month name for a number (1-12)
Exercise 3: Use a for loop to print the first 10 even numbers
Exercise 4: Create a while loop that counts down from 10 to 1
Exercise 5: Use foreach to print all key-value pairs from an associative array</pre>
    </div>
</div>

<?php include("includes/footer.php"); ?>