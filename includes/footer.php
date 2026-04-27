<?php
// Get current page info
$currentPage = basename($_SERVER['PHP_SELF']);
$rows = file("includes/navbar.txt");

// Find current lesson index
$lessons = [];
foreach($rows as $row) {
    $parts = explode("=>", $row);
    $lessons[] = ['label' => trim($parts[0]), 'link' => trim($parts[1])];
}

$currentIndex = -1;
foreach($lessons as $i => $lesson) {
    if($lesson['link'] === $currentPage) {
        $currentIndex = $i;
        break;
    }
}

$prevLesson = ($currentIndex > 0) ? $lessons[$currentIndex - 1] : null;
$nextLesson = ($currentIndex >= 0 && $currentIndex < count($lessons) - 1) ? $lessons[$currentIndex + 1] : null;

// Lesson summaries
$summaries = [
    'course_view.php' => 'Learn PHP basics: setting up environment, writing your first script.',
    'data_types.php' => 'Variables store data. Types: strings, integers, floats, booleans, arrays.',
    'controll_struct.php' => 'Control flow with if/else, switch, for, while, foreach.',
    'custom_function.php' => 'Functions are reusable code blocks. Define with function keyword.',
    'build_function.php' => 'PHP has 1000+ built-in functions: echo, print_r, strlen, etc.',
    'use_form_data.php' => 'Forms use $_GET and $_POST. Always validate user input!',
    'use_database.php' => 'Database CRUD operations with mysqli. Use prepared statements.',
];
$summary = isset($summaries[$currentPage]) ? $summaries[$currentPage] : 'Complete this lesson to master PHP.';
?>
</main>

<!-- Right Sidebar -->
<aside class="w-72 p-10 pt-10 ml-auto">
    <!-- Lesson Summary -->
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 mb-4">
        <h3 class="font-semibold text-slate-800 mb-2">Lesson Summary</h3>
        <p class="text-sm text-slate-500"><?= $summary ?></p>
    </div>
    
    <!-- Navigation -->
    <div class="space-y-3">
        <?php if($prevLesson): ?>
        <a href="<?= $prevLesson['link'] ?>" class="flex items-center gap-2 text-sm text-slate-600 hover:text-blue-600 transition-colors no-underline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            <span><?= $prevLesson['label'] ?></span>
        </a>
        <?php endif; ?>
        
        <?php if($nextLesson): ?>
        <a href="<?= $nextLesson['link'] ?>" class="flex items-center gap-2 text-sm text-slate-600 hover:text-blue-600 transition-colors no-underline ml-auto">
            <span><?= $nextLesson['label'] ?></span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        <?php endif; ?>
    </div>
    
    <!-- Quick Reference -->
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 mt-4">
        <h3 class="font-semibold text-slate-800 mb-3">Quick Reference</h3>
        
        <?php if($currentPage === 'data_types.php'): ?>
        <div class="text-sm space-y-2">
            <div><code class="text-blue-600">$var = "text"</code> - String</div>
            <div><code class="text-blue-600">$var = 42</code> - Integer</div>
            <div><code class="text-blue-600">$var = 3.14</code> - Float</div>
            <div><code class="text-blue-600">$var = true</code> - Boolean</div>
            <div><code class="text-blue-600">$arr = []</code> - Array</div>
            <div><code class="text-blue-600">var_dump()</code> - Check type</div>
        </div>
        <?php elseif($currentPage === 'controll_struct.php'): ?>
        <div class="text-sm space-y-2">
            <div><code class="text-blue-600">if/elseif/else</code> - Conditionals</div>
            <div><code class="text-blue-600">switch</code> - Multiple cases</div>
            <div><code class="text-blue-600">for</code> - Loop count</div>
            <div><code class="text-blue-600">while</code> - Loop condition</div>
            <div><code class="text-blue-600">foreach</code> - Loop array</div>
            <div><code class="text-blue-600">break/continue</code> - Control</div>
        </div>
        <?php elseif($currentPage === 'custom_function.php'): ?>
        <div class="text-sm space-y-2">
            <div><code class="text-blue-600">function name()</code> - Define</div>
            <div><code class="text-blue-600">return</code> - Return value</div>
            <div><code class="text-blue-600">$arg</code> - Parameters</div>
            <div><code class="text-blue-600">default arg</code> - Default value</div>
            <div><code class="text-blue-600">fn() =></code> - Arrow func</div>
            <div><code class="text-blue-600">global</code> - Use global</div>
        </div>
        <?php elseif($currentPage === 'build_function.php'): ?>
        <div class="text-sm space-y-2">
            <div><code class="text-blue-600">echo/print</code> - Output</div>
            <div><code class="text-blue-600">strlen()</code> - String length</div>
            <div><code class="text-blue-600">array_map()</code> - Map array</div>
            <div><code class="text-blue-600">array_filter()</code> - Filter</div>
            <div><code class="text-blue-600">in_array()</code> - Search</div>
            <div><code class="text-blue-600">implode()</code> - Join</div>
        </div>
        <?php elseif($currentPage === 'use_form_data.php'): ?>
        <div class="text-sm space-y-2">
            <div><code class="text-blue-600">$_GET</code> - URL param</div>
            <div><code class="text-blue-600">$_POST</code> - Form data</div>
            <div><code class="text-blue-600">$_REQUEST</code> - Both</div>
            <div><code class="text-blue-600">isset()</code> - Check set</div>
            <div><code class="text-blue-600">empty()</code> - Check empty</div>
            <div><code class="text-blue-600">htmlspecialchars()</code> - Escape</div>
        </div>
        <?php elseif($currentPage === 'use_database.php'): ?>
        <div class="text-sm space-y-2">
            <div><code class="text-blue-600">mysqli_connect()</code> - Connect</div>
            <div><code class="text-blue-600">query()</code> - Run SQL</div>
            <div><code class="text-blue-600">prepare()</code> - Prepared</div>
            <div><code class="text-blue-600">bind_param()</code> - Bind params</div>
            <div><code class="text-blue-600">fetch_assoc()</code> - Get row</div>
            <div><code class="text-blue-600">close()</code> - Close DB</div>
        </div>
        <?php else: ?>
        <div class="text-sm text-slate-500">
            Reference for current lesson will appear here.
        </div>
        <?php endif; ?>
    </div>
</aside>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>