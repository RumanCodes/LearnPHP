<?php 
include("functions.php");
include("includes/header.php");
?>

<h1 class="text-3xl font-bold text-slate-800 mb-2">Form Handling</h1>
<p class="text-slate-500 mb-8 max-w-xl">Learn to process user input with GET and POST methods, and validate form data.</p>

<div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-blue-500/20">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <h2 class="text-2xl font-bold text-white mb-3 relative">Form Data Processing</h2>
    <p class="text-white/90 max-w-lg relative">Forms are the primary way to collect user input. Learn how to handle form data securely in PHP.</p>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">GET vs POST</h2>
    </div>
    
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <ul class="space-y-3">
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span><strong class="text-slate-700">GET:</strong> Data visible in URL, limited size (~2KB), good for searches</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span><strong class="text-slate-700">POST:</strong> Data hidden in request body, larger data limit, good for forms</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span>Access with <code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">$_GET['name']</code> and <code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">$_POST['name']</code></span>
            </li>
        </ul>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg mt-4">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">HTML Form</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;!-- GET Form (data visible in URL) --&gt;
&lt;form action="search.php" method="GET"&gt;
    &lt;input type="text" name="query" placeholder="Search..."&gt;
    &lt;button type="submit"&gt;Search&lt;/button&gt;
&lt;/form&gt;
&lt;!-- URL becomes: search.php?query=value --&gt;

&lt;!-- POST Form (data hidden) --&gt;
&lt;form action="process.php" method="POST"&gt;
    &lt;input type="text" name="name"&gt;
    &lt;input type="email" name="email"&gt;
    &lt;input type="password" name="password"&gt;
    &lt;button type="submit"&gt;Register&lt;/button&gt;
&lt;/form&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Processing Form Data</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Form Handling</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data safely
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

// Display submitted values
$name_value = $_POST["name"] ?? "";
?&gt;

&lt;form method="POST"&gt;
    &lt;input type="text" name="name" value="&lt;?= htmlspecialchars($name_value) ?&gt;"&gt;
    &lt;input type="email" name="email"&gt;
    &lt;button type="submit"&gt;Submit&lt;/button&gt;
&lt;/form&gt;</pre>
        </div>
    </div>
    
    <div class="bg-amber-50 border-l-4 border-amber-500 rounded-r-lg p-4 mt-4">
        <p class="text-sm text-slate-600"><strong class="text-amber-700">Security Warning:</strong> Always validate and sanitize user input. Never trust form data blindly. Use prepared statements for database queries.</p>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Form Validation</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Validation</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
$errors = [];

// Required field
if (empty($_POST["name"])) {
    $errors[] = "Name is required";
}

// Email validation
if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email";
}

// Number validation
if (!filter_var($_POST["age"], FILTER_VALIDATE_INT)) {
    $errors[] = "Age must be a number";
}

// Length validation
if (strlen($_POST["password"]) < 8) {
    $errors[] = "Password must be at least 8 characters";
}

// Pattern matching
if (!preg_match("/^[a-zA-Z ]*$/", $_POST["name"])) {
    $errors[] = "Only letters and spaces allowed";
}

// Display errors
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "&lt;div class='error'&gt;$error&lt;/div&gt;";
    }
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
        <pre class="font-mono text-sm text-slate-200">Exercise 1: Create a login form with username and password fields
Exercise 2: Add validation for email format and password length
Exercise 3: Sanitize all form inputs before displaying them
Exercise 4: Create a registration form with password confirmation
Exercise 5: Add error messages that appear above the form</pre>
    </div>
</div>

<?php include("includes/footer.php"); ?>