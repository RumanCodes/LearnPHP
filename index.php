<?php 
include("functions.php");
include("includes/header.php");
?>

<h1 class="text-3xl font-bold text-slate-800 mb-2">Welcome to PHP Learning</h1>
<p class="text-slate-500 mb-8 max-w-xl">Master PHP programming with interactive examples, hands-on exercises, and real-world projects.</p>

<!-- Hero Section -->
<div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-blue-500/20">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <div class="absolute bottom-0 left-0 w-40 h-40 bg-emerald-400/20 rounded-full translate-y-1/3 -translate-x-1/4"></div>
    
    <h2 class="text-2xl font-bold text-white mb-3 relative">Learn PHP from Scratch</h2>
    <p class="text-white/90 max-w-lg relative">PHP powers 80% of the web. Start your journey today with our comprehensive, interactive course designed for beginners.</p>
    
    <div class="flex gap-8 mt-6 relative">
        <div class="text-center">
            <div class="text-2xl font-bold text-white">8</div>
            <div class="text-xs text-white/70 uppercase tracking-wide">Lessons</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-white">50+</div>
            <div class="text-xs text-white/70 uppercase tracking-wide">Examples</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-white">30+</div>
            <div class="text-xs text-white/70 uppercase tracking-wide">Exercises</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-white">100%</div>
            <div class="text-xs text-white/70 uppercase tracking-wide">Free</div>
        </div>
    </div>
</div>

<!-- Topics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-12">
    <a href="course_view.php" class="bg-white border border-slate-200 rounded-xl p-6 no-underline transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-shadow">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Course Overview</h3>
        <p class="text-sm text-slate-500 mb-4">Understand the learning path and get started with PHP basics.</p>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Beginner</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Introduction</span>
        </div>
    </a>
    
    <a href="data_types.php" class="bg-white border border-slate-200 rounded-xl p-6 no-underline transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-shadow">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Data Types</h3>
        <p class="text-sm text-slate-500 mb-4">Learn about variables, arrays, math operations and more.</p>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Variables</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Arrays</span>
        </div>
    </a>
    
    <a href="controll_struct.php" class="bg-white border border-slate-200 rounded-xl p-6 no-underline transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-shadow">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Control Structures</h3>
        <p class="text-sm text-slate-500 mb-4">Master if/else, switch statements, and all types of loops.</p>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Conditionals</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Loops</span>
        </div>
    </a>
    
    <a href="custom_function.php" class="bg-white border border-slate-200 rounded-xl p-6 no-underline transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-shadow">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Custom Functions</h3>
        <p class="text-sm text-slate-500 mb-4">Create reusable code blocks with custom functions.</p>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Functions</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Parameters</span>
        </div>
    </a>
    
    <a href="build_function.php" class="bg-white border border-slate-200 rounded-xl p-6 no-underline transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-shadow">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Built-in Functions</h3>
        <p class="text-sm text-slate-500 mb-4">Explore string, array, and date functions that PHP offers.</p>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">String</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Array</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Date</span>
        </div>
    </a>
    
    <a href="use_form_data.php" class="bg-white border border-slate-200 rounded-xl p-6 no-underline transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-shadow">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Form Handling</h3>
        <p class="text-sm text-slate-500 mb-4">Learn to process user input with GET and POST methods.</p>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Forms</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Validation</span>
        </div>
    </a>
    
    <a href="use_database.php" class="bg-white border border-slate-200 rounded-xl p-6 no-underline transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-shadow">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Database</h3>
        <p class="text-sm text-slate-500 mb-4">Connect to databases and perform CRUD operations.</p>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">MySQL</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">PDO</span>
        </div>
    </a>
    
    <a href="live_coder.php" class="bg-white border border-slate-200 rounded-xl p-6 no-underline transition-all duration-300 hover:shadow-lg hover:border-blue-300 hover:-translate-y-1 group">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20 group-hover:shadow-xl group-hover:shadow-blue-500/30 transition-shadow">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-lg font-semibold text-slate-800 mb-2">Live Code Runner</h3>
        <p class="text-sm text-slate-500 mb-4">Practice what you learn with our interactive code editor.</p>
        <div class="flex flex-wrap gap-2">
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Practice</span>
            <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Interactive</span>
        </div>
    </a>
</div>

<!-- What is PHP -->
<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">What is PHP?</h2>
    </div>
    <p class="text-slate-500 mb-4">
        PHP (PHP: Hypertext Preprocessor) is a popular server-side scripting language designed specifically for web development. 
        It's embedded in HTML and runs on the server before sending results to the browser.
    </p>
</div>

<!-- Why Learn PHP -->
<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Why Learn PHP?</h2>
    </div>
    
    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <ul class="space-y-3">
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span><strong class="text-slate-700">Widely Used:</strong> Powers 80% of websites including Facebook, Wikipedia, and WordPress</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span><strong class="text-slate-700">Easy to Learn:</strong> Simple syntax similar to C language, perfect for beginners</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span><strong class="text-slate-700">Great Community:</strong> Extensive documentation and active community support</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span><strong class="text-slate-700">Database Support:</strong> Excellent integration with MySQL, PostgreSQL, and other databases</span>
            </li>
            <li class="flex items-start gap-3 text-slate-500">
                <span class="text-blue-500 mt-1">●</span>
                <span><strong class="text-slate-700">Cross-Platform:</strong> Runs on Windows, Linux, and macOS</span>
            </li>
        </ul>
    </div>
</div>

<!-- Quick Start -->
<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Quick Start</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Your first PHP code
echo "Hello, World!";

// Variables
$name = "Developer";
echo "Welcome, $name";

// Arrays
$colors = ["Red", "Green", "Blue"];
foreach ($colors as $color) {
    echo $color . "&lt;br&gt;";
}
?&gt;</pre>
        </div>
    </div>
    
    <div class="bg-emerald-50 border-l-4 border-emerald-500 rounded-r-lg p-4 mt-4">
        <p class="text-sm text-slate-600"><strong class="text-emerald-700">Pro Tip:</strong> Every PHP code starts with <code class="bg-slate-800 text-emerald-400 px-1 py-0.5 rounded text-xs font-mono">&lt;?php</code> and ends with <code class="bg-slate-800 text-emerald-400 px-1 py-0.5 rounded text-xs font-mono">?&gt;</code>. You can mix PHP with HTML for dynamic web pages.</p>
    </div>
</div>

<?php include("includes/footer.php"); ?>