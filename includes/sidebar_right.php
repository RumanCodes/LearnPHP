<?php
// Get current lesson info for right sidebar
function getLessonInfo($currentPage) {
    $rows = file("includes/navbar.txt");
    $lessons = [];
    foreach($rows as $row) {
        $parts = explode("=>", $row);
        $lessons[] = [
            'label' => trim($parts[0]),
            'link' => trim($parts[1])
        ];
    }
    
    $currentIndex = -1;
    foreach($lessons as $i => $lesson) {
        if(basename($lesson['link']) == $currentPage) {
            $currentIndex = $i;
            break;
        }
    }
    
    $info = [
        'current' => null,
        'prev' => null,
        'next' => null,
        'summary' => ''
    ];
    
    if($currentIndex > 0) {
        $info['prev'] = $lessons[$currentIndex - 1];
    }
    
    if($currentIndex >= 0 && $currentIndex < count($lessons) - 1) {
        $info['current'] = $lessons[$currentIndex];
    }
    
    if($currentIndex < count($lessons) - 1 && $currentIndex >= 0) {
        $info['next'] = $lessons[$currentIndex + 1];
    }
    
    // Generate summary based on current page
    $info['summary'] = getLessonSummary($currentPage);
    
    return $info;
}

function getLessonSummary($page) {
    $summaries = [
        'course_view.php' => 'Learn PHP basics: setting up environment, syntax, variables, and your first script.',
        'data_types.php' => 'Variables store data. Types: strings, integers, floats, booleans, arrays. PHP is loosely typed.',
        'controll_struct.php' => 'Control flow: if/else, switch, for, while, foreach. Make decisions and repeat actions.',
        'custom_function.php' => 'Functions: reusable code blocks. Define with function keyword, call by name with ().',
        'build_function.php' => 'Built-in functions: echo, print_r, strlen, array_map, etc. PHP has 1000+ ready-to-use functions.',
        'use_form_data.php' => 'Forms: $_GET for URL data, $_POST for hidden data. Always validate input!',
        'use_database.php' => 'Database: mysqli_connect, CRUD operations. Use prepared statements for security.',
    ];
    
    $pageKey = basename($page);
    return isset($summaries[$pageKey]) ? $summaries[$pageKey] : 'Complete this lesson to master PHP programming.';
}