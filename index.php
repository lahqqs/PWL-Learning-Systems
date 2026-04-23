<?php
define('DASHBOARD_ACCESS', true);

$whitelist = [
    'profile',
    '202343502332_helloWorld', '202343502332_variabel', '202343502332_variabelObject',
    '202343502332_konstanta', '202343502332_operator', '202343502332_operatorPerbandingan',
    '202343502332_operatorString', '202343502332_if_else', '202343502332_elseif',
    '202343502332_switch_case', '202343502332_while_loop', '202343502332_do_while_loop',
    '202343502332_for_loop', '202343502332_foreach_loop',
    'function', 'function_parameter', 'call_by_value', 'call_by_reference',
    'opsional_argument', 'latihan1', 'latihan2', 'latihan3'
];

$page = isset($_GET['page']) ? htmlspecialchars(strip_tags($_GET['page'])) : 'profile';

if (!in_array($page, $whitelist)) {
    $page = 'profile';
}

$pageTitle = ucwords(str_replace(['_', '202343502332'], [' ', ''], $page));
if ($page === 'profile') $pageTitle = 'About Me';
?>

<!DOCTYPE html>
<html lang="en">
<?php require_once 'layout/header.php'; ?>

<body class="bg-gray-100 font-sans antialiased text-gray-900 flex h-screen overflow-hidden">
    
    <div id="sidebar-overlay" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-20 hidden opacity-0 transition-opacity duration-300 lg:hidden"></div>

    <?php require_once 'layout/sidebar.php'; ?>

    <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
        
        <header class="bg-white shadow-sm z-10 px-4 py-3 lg:px-6 lg:py-3.5 flex justify-between items-center sticky top-0">
            <div class="flex items-center gap-3 lg:gap-4">
                
                <button id="mobile-menu-btn" class="lg:hidden text-gray-600 hover:text-indigo-600 transition-colors focus:outline-none p-1 -ml-1">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <h1 class="text-xl font-bold text-gray-800 transition-all leading-none"><?= htmlspecialchars($pageTitle) ?></h1>
            </div>

            <a href="?page=profile" class="flex items-center gap-3 cursor-pointer group text-left">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-semibold text-gray-900 leading-tight group-hover:text-indigo-600 transition-colors">La Hakiki Saralipu</p>
                    <p class="text-xs text-gray-500">S6K</p>
                </div>
                <img class="h-9 w-9 rounded-full border-2 border-indigo-500 object-cover group-hover:ring-2 group-hover:ring-indigo-300 group-hover:ring-offset-1 transition-all" src="assets/images/pass_photo.jpeg" alt="Profile">
            </a>
        </header>

        <main class="w-full flex-grow p-4 lg:p-8 transition-all duration-300 bg-gray-50/50">
            <?php 
            $filePath = "pages/{$page}.php";
            if (file_exists($filePath)) {
                include $filePath;
            } else {
                echo "<div class='p-6 bg-white rounded-xl shadow-sm border border-red-100'><p class='text-red-500 font-medium'>Error: Module file missing.</p></div>";
            }
            ?>
        </main>

        <?php require_once 'layout/footer.php'; ?>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>