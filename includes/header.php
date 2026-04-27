<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Learning App - Learn PHP Interactively</title>
    <meta name="description" content="Master PHP programming with interactive examples and hands-on exercises">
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
                    <span class="text-xl font-bold text-slate-800">Learn<span class="text-emerald-500">PHP</span></span>
                </a>
            </div>
            
            <nav class="py-4">
                <?php 
                $rows = file("includes/navbar.txt");
                $currentPage = basename($_SERVER['PHP_SELF']);
                foreach($rows as $row) {
                    $parts = explode("=>", $row);
                    $label = trim($parts[0]);
                    $link = trim($parts[1]);
                    $isActive = ($link === $currentPage);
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
        <!-- Content wrapper for flex layout -->
        <div class="content-wrapper">