<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live PHP Code Runner - Learn PHP</title>
    <meta name="description" content="Practice PHP in real-time with our interactive code editor">
    <link rel="stylesheet" href="css/tailwind.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="font-sans bg-slate-50 text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-72 bg-white border-r border-slate-200 fixed h-screen overflow-y-auto shadow-sm z-50">
            <div class="p-6 border-b border-slate-200">
                <a href="index.php" class="flex items-center gap-3 no-underline">
                    <div class="w-11 h-11 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center font-bold text-white shadow-lg shadow-blue-500/30">
                        PHP
                    </div>
                    <span class="text-xl font-bold text-slate-800">Learn<span class="text-accent">PHP</span></span>
                </a>
            </div>
            
            <nav class="py-4">
                <?php 
                $rows = file("includes/navbar.txt");
                foreach($rows as $row) {
                    $parts = explode("=>", $row);
                    $label = trim($parts[0]);
                    $link = trim($parts[1]);
                    $currentPage = basename($_SERVER['PHP_SELF']);
                    $isActive = (trim($link) === $currentPage);
                    ?>
                    <a href="<?= $link ?>" class="flex items-center gap-3 px-6 py-3 text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition-colors no-underline <?= $isActive ? 'bg-blue-50 text-blue-600 border-r-2 border-blue-600' : '' ?>">
                        <span class="text-sm font-medium"><?= $label ?></span>
                    </a>
                    <?php 
                } 
                ?>
            </nav>
            
            <div class="p-6 border-t border-slate-200 mt-auto">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-slate-500">Course Progress</span>
                    <span class="text-sm font-semibold text-emerald-500 progress-percent">0%</span>
                </div>
                <div class="h-1.5 bg-slate-200 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-emerald-500 rounded-full transition-all duration-500 progress-fill" style="width: 0%"></div>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 ml-72 p-10 max-w-5xl">
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-blue-500/20">
                <h1 class="text-3xl font-bold text-white mb-2">Live PHP Code Runner</h1>
                <p class="text-white/90 max-w-lg relative">Practice PHP in real-time with our interactive code editor. Write, run, and learn!</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <!-- Editor -->
                <div class="lg:col-span-2">
                    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
                        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
                            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Editor</span>
                            <button type="button" onclick="runCode()" class="px-4 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium rounded-md transition-colors">Run Code</button>
                        </div>
                        <form method="post" action="live_coder.php">
                            <textarea name="php_code" id="php_code" rows="12" class="w-full p-4 bg-slate-900 text-slate-200 rounded-lg font-mono text-sm leading-relaxed border border-slate-700 focus:outline-none focus:border-blue-500 transition-colors resize-y" placeholder="// Write your PHP code here..."><?php echo isset($_POST['php_code']) ? htmlspecialchars($_POST['php_code']) : ''; ?></textarea>
                        </form>
                    </div>
                    
                    <!-- Output -->
                    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg mt-4">
                        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
                            <span class="text-xs font-semibold text-blue-400 uppercase tracking-wide">Output</span>
                        </div>
                        <div class="p-4 bg-slate-900 min-h-[200px]">
                            <pre class="font-mono text-sm text-slate-200 leading-relaxed"><code><?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["php_code"])) {
    $code = $_POST["php_code"];
    
    @eval("?>" . $code);
}
?></code></pre>
                        </div>
                    </div>
                </div>

                <!-- Examples -->
                <div>
                    <h2 class="text-xl font-semibold text-slate-800 mb-4">Try These Examples</h2>
                    
                    <div onclick="loadExample('arrays')" class="bg-white border border-slate-200 rounded-xl p-4 cursor-pointer transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 mb-3">
                        <h3 class="font-semibold text-slate-800 mb-1">Arrays</h3>
                        <p class="text-sm text-slate-500">Indexed and associative arrays</p>
                    </div>
                    
                    <div onclick="loadExample('loops')" class="bg-white border border-slate-200 rounded-xl p-4 cursor-pointer transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 mb-3">
                        <h3 class="font-semibold text-slate-800 mb-1">Loops</h3>
                        <p class="text-sm text-slate-500">For, while, foreach</p>
                    </div>
                    
                    <div onclick="loadExample('functions')" class="bg-white border border-slate-200 rounded-xl p-4 cursor-pointer transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 mb-3">
                        <h3 class="font-semibold text-slate-800 mb-1">Functions</h3>
                        <p class="text-sm text-slate-500">Custom functions</p>
                    </div>
                    
                    <div onclick="loadExample('strings')" class="bg-white border border-slate-200 rounded-xl p-4 cursor-pointer transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 mb-4">
                        <h3 class="font-semibold text-slate-800 mb-1">Strings</h3>
                        <p class="text-sm text-slate-500">String manipulation</p>
                    </div>
                    
                    <!-- Quick Reference -->
                    <h2 class="text-xl font-semibold text-slate-800 mb-4">Quick Reference</h2>
                    
                    <div class="bg-white border border-slate-200 rounded-xl p-4 text-sm">
                        <div class="mb-3">
                            <code class="text-blue-600">echo</code> - Output text
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">print_r()</code> - Print array
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">sizeof()</code> - Array count
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">isset()</code> - Check variable
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">empty()</code> - Check if empty
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">strpos()</code> - Find position
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">implode()</code> - Join array
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">explode()</code> - Split string
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">array_map()</code> - Map function
                        </div>
                        <div class="mb-3">
                            <code class="text-blue-600">array_filter()</code> - Filter array
                        </div>
                        <div class="mb-0">
                            <code class="text-blue-600">count()</code> - Count elements
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

<script src="js/script.js"></script>
<script>
const examples = {
    arrays: `// Indexed Array
$colors = ["Red", "Green", "Blue"];
echo "Colors: " . implode(", ", $colors) . "\n";

// Add to array
$colors[] = "Yellow";
echo "After adding: " . implode(", ", $colors) . "\n";

// Associative Array
$user = [
    "name" => "John",
    "email" => "john@example.com",
    "age" => 25
];
echo "User: " . $user["name"] . " (" . $user["age"] . ")\n";

// Array functions
$numbers = [5, 2, 8, 1, 9];
sort($numbers);
echo "Sorted: " . implode(", ", $numbers) . "\n";
echo "Sum: " . array_sum($numbers);`,
    loops: `// For loop
echo "For loop (1-5):\n";
for ($i = 1; $i <= 5; $i++) {
    echo $i . " ";
}
echo "\n\n";

// While loop
echo "While loop (countdown):\n";
$count = 5;
while ($count > 0) {
    echo $count-- . " ";
}
echo "\n\n";

// Foreach with associative array
echo "Foreach (users):\n";
$users = ["Alice" => 28, "Bob" => 34, "Charlie" => 22];
foreach ($users as $name => $age) {
    echo "$name is $age years old\n";
}`,
    functions: `// Custom function
function greet($name) {
    return "Hello, $name!";
}
echo greet("World") . "\n";

// Function with return
function calculateArea($width, $height) {
    return $width * $height;
}
echo "Area (5x10): " . calculateArea(5, 10) . "\n";

// Recursive function (factorial)
function factorial($n) {
    if ($n <= 1) return 1;
    return $n * factorial($n - 1);
}
echo "Factorial of 5: " . factorial(5) . "\n";

// Arrow function (PHP 7.4+)
$double = fn($x) => $x * 2;
$numbers = [1, 2, 3];
$doubled = array_map($double, $numbers);
echo "Doubled: " . implode(", ", $doubled);`,
    strings: `$text = "Hello World";

// Basic operations
echo "Original: $text\n";
echo "Length: " . strlen($text) . "\n";
echo "Uppercase: " . strtoupper($text) . "\n";

// Finding and replacing
echo "Position of 'World': " . strpos($text, "World") . "\n";
echo "Replace: " . str_replace("World", "PHP", $text) . "\n";

// String splitting
$fruits = "apple,banana,orange";
$arr = explode(",", $fruits);
echo "Exploded: " . implode(", ", $arr) . "\n";

// Template strings (PHP 8+)
$name = "John";
echo "Welcome, $name!\n";

// Padding and formatting
$num = 42;
echo "Padded: " . str_pad($num, 5, "0", STR_PAD_LEFT) . "\n";
echo "Currency: $" . number_format(1234.567, 2);`
};

function loadExample(name) {
    const code = "<?php\n" + examples[name] + "\n?>";
    document.getElementById('php_code').value = code;
}

function runCode() {
    document.querySelector('form').submit();
}
</script>

</body>
</html>