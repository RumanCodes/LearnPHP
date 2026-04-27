<?php 
include("functions.php");
include("includes/header.php");
?>

<h1 class="text-3xl font-bold text-slate-800 mb-2">Course Overview</h1>
<p class="text-slate-500 mb-8 max-w-xl">Your complete learning path to master PHP programming.</p>

<div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 mb-8 relative overflow-hidden shadow-xl shadow-blue-500/20">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/4"></div>
    <h2 class="text-2xl font-bold text-white mb-3 relative">Learning Path</h2>
    <p class="text-white/90 max-w-lg relative">Follow this structured path to become a proficient PHP developer. Each section builds on the previous one.</p>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Getting Started</h2>
    </div>
    
    <ol class="space-y-4 list-none p-0 m-0">
        <li class="flex gap-5 p-5 bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-full flex items-center justify-center font-bold text-white text-sm flex-shrink-0 shadow-lg shadow-blue-500/30">1</div>
            <div>
                <h4 class="font-semibold text-slate-800 mb-2">Setting Up Your Environment</h4>
                <p class="text-sm text-slate-500 mb-3">Install XAMPP for Windows/Linux/Mac or MAMP for Mac. Create your first project in the htdocs folder.</p>
                <div class="flex gap-2">
                    <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">XAMPP</span>
                    <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">MAMP</span>
                </div>
            </div>
        </li>
        <li class="flex gap-5 p-5 bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-full flex items-center justify-center font-bold text-white text-sm flex-shrink-0 shadow-lg shadow-blue-500/30">2</div>
            <div>
                <h4 class="font-semibold text-slate-800 mb-2">Your First PHP File</h4>
                <p class="text-sm text-slate-500">Create a file named <code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">index.php</code> in your project folder. Start with the basic PHP tags: <code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">&lt;?php</code> and <code class="bg-slate-100 px-2 py-0.5 rounded text-xs font-mono">?&gt;</code></p>
            </div>
        </li>
        <li class="flex gap-5 p-5 bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-full flex items-center justify-center font-bold text-white text-sm flex-shrink-0 shadow-lg shadow-blue-500/30">3</div>
            <div>
                <h4 class="font-semibold text-slate-800 mb-2">VS Code Extensions</h4>
                <p class="text-sm text-slate-500 mb-3">Install recommended extensions: PHP IntelliSense, Live Server, Bracket Pair Colorizer, and Code Runner for the best experience.</p>
                <div class="flex gap-2">
                    <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">PHP IntelliSense</span>
                    <span class="text-xs px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">Live Server</span>
                </div>
            </div>
        </li>
    </ol>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Embedding PHP in HTML</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">HTML + PHP</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;My First PHP Page&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;h1&gt;&lt;?php echo "Welcome to PHP"; ?&gt;&lt;/h1&gt;
    &lt;p&gt;Today is &lt;?php echo date("F j, Y"); ?&gt;&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;</pre>
        </div>
    </div>
    
    <div class="bg-blue-50 border-l-4 border-blue-500 rounded-r-lg p-4 mt-4">
        <p class="text-sm text-slate-600"><strong class="text-blue-700">Note:</strong> PHP files must have a <code class="bg-slate-800 text-blue-400 px-1 py-0.5 rounded text-xs font-mono">.php</code> extension. You can embed PHP code anywhere in your HTML using the PHP tags.</p>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Comments in PHP</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Comments</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// This is a single-line comment

# This is also a single-line comment (shell-style)

/*
 * This is a multi-line comment
 * Use this for detailed explanations
 * or temporarily disabling code blocks
 */

// Commenting best practice: explain WHY, not WHAT
// Bad: // increment counter
// Good: // Moving to next user for batch processing
?&gt;</pre>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
        </div>
        <h2 class="text-xl font-semibold text-slate-800">Dynamic Data in PHP</h2>
    </div>
    
    <div class="bg-slate-800 rounded-xl overflow-hidden shadow-lg">
        <div class="flex justify-between items-center px-4 py-3 bg-slate-700/50 border-b border-slate-600">
            <span class="text-xs font-semibold text-emerald-400 uppercase tracking-wide">PHP Variables</span>
            <button onclick="copyCode(this)" class="text-xs px-3 py-1 border border-slate-500 text-slate-400 rounded-md hover:bg-slate-700 hover:text-white transition-colors">Copy</button>
        </div>
        <div class="p-5 overflow-x-auto">
            <pre class="font-mono text-sm text-slate-200 leading-relaxed">&lt;?php
// Output static text
echo "Hello World";

// Store in variable and output
$title = "My Website";
echo "&lt;h1&gt;$title&lt;/h1&gt;";

// Variable interpolation
$name = "John";
echo "Welcome, $name";

// Concatenation
echo "Hello " . $name . "!";
?&gt;</pre>
        </div>
    </div>
</div>

<div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
    <h3 class="text-lg font-semibold text-blue-700 mb-4 flex items-center gap-2">
        <span class="w-6 h-6 bg-blue-500 text-white rounded-full flex items-center justify-center text-sm">✎</span>
        Practice Exercise
    </h3>
    <div class="bg-slate-800 rounded-lg p-4">
        <pre class="font-mono text-sm text-slate-200">Task 1: Create a variable storing your name and display it with a greeting
Task 2: Write a comment explaining what your code does
Task 3: Embed PHP in HTML to show today's date</pre>
    </div>
</div>

<?php include("includes/footer.php"); ?>