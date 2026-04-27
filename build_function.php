<?php 
include("functions.php");
include("includes/header.php");
?>

<h1 class="text-3xl font-bold text-slate-800 mb-2">Built-in Functions</h1>
<p class="text-slate-500 mb-8 max-w-xl">Explore powerful built-in functions for strings, arrays, dates, and more.</p>

<div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-blue-500/20">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <h2 class="text-2xl font-bold text-white mb-3 relative">Built-in Functions</h2>
    <p class="text-white/90 max-w-lg relative">PHP comes with thousands of built-in functions. Master the most useful ones to write efficient code.</p>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">String Functions</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Strings</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
$text = "Hello World";

// Length and count
strlen($text);           // 11
str_word_count($text);    // 2

// Case conversion
strtolower($text);       // "hello world"
strtoupper($text);       // "HELLO WORLD"
ucwords($text);          // "Hello World"
ucfirst($text);          // "Hello world"

// Finding
strpos($text, "World");   // 6 (position)
strrpos($text, "o");     // 7 (last position)

// Replace
str_replace("World", "PHP", $text);  // "Hello PHP"
str_contains($text, "Hello");        // true (PHP 8+)

// Split and join
explode(" ", $text);     // ["Hello", "World"]
implode("-", ["a", "b"]); // "a-b"
join(", ", $arr);

// Extract
substr($text, 0, 5);     // "Hello"
substr($text, 6);        // "World"

// Trim whitespace
$trimmed = "  hello  ";
trim($trimmed);           // "hello"

// Format
sprintf("Hello %s", "World");
printf("Value: %.2f", 3.14159);  // Value: 3.14
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Array Functions</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Arrays</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Creating arrays
$numbers = range(1, 10);         // [1,2,3,4,5,6,7,8,9,10]
$filled = array_fill(0, 5, "X");  // ["X","X","X","X","X"]
$combined = array_merge($a, $b);

// Searching
in_array("red", $colors);              // true/false
array_search("red", $colors);          // index or false
array_key_exists("name", $arr);        // true/false

// Filtering and mapping
$numbers = [1, 2, 3, 4, 5];
$evens = array_filter($numbers, fn($n) => $n % 2 == 0);
$squared = array_map(fn($n) => $n ** 2, $numbers);
$sum = array_reduce($numbers, fn($carry, $n) => $carry + $n);

// Sorting
sort($array);      // Sort values ascending
rsort($array);     // Sort values descending
ksort($array);     // Sort by keys ascending
asort($array);     // Sort by values, keep keys

// Transform
array_chunk($arr, 2);    // Split into chunks
array_slice($arr, 2, 3); // Get portion
array_reverse($arr);    // Reverse
array_unique($arr);    // Remove duplicates
array_flip($arr);      // Swap keys/values
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Date & Time Functions</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Dates</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Current time
date("Y-m-d");         // 2026-04-27
date("H:i:s");         // 15:30:45
date("l, F j, Y");     // Monday, April 27, 2026
date("d/m/Y H:i");     // 27/04/2026 15:30

// Timestamp
time();                // Current timestamp
mktime(0, 0, 0, 4, 27, 2026);  // Specific date

// Relative dates
strtotime("+1 week");          // Next week
strtotime("-1 month");         // Last month
strtotime("next Monday");     // Next Monday

// Date comparison
$date1 = strtotime("2026-01-01");
$date2 = strtotime("2026-12-31");
$diff = ($date2 - $date1) / (60*60*24);  // Days between

// DateTime object (more powerful)
$date = new DateTime("2026-04-27");
$date->modify("+1 week");
echo $date->format("Y-m-d");
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Useful Utility Functions</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Utilities</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Type checking
is_string($var); is_int($var);
is_array($var); is_bool($var);
is_null($var); is_numeric($var);

// Type casting
(int) "42";        // 42
(float) "3.14";    // 3.14
(string) 42;       // "42"

// Empty checking
empty($var);       // true if null, "", 0, [], "0"
isset($var);       // true if variable exists

// Output
var_dump($var);    // Detailed debug output
print_r($var);     // Human-readable

// JSON
json_encode($arr);      // Array to JSON string
json_decode($json, true);  // JSON to array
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
        <pre class="font-mono text-sm text-slate-200">Exercise 1: Use strpos() to find "PHP" in "I love PHP programming"
Exercise 2: Create an array and use array_filter() to get values > 10
Exercise 3: Display the current date in format: "Today is Monday, 27th April 2026"
Exercise 4: Use str_replace() to replace all vowels with "*"
Exercise 5: Create a JSON from an array and decode it back</pre>
    </div>
</div>

<?php include("includes/footer.php"); ?>