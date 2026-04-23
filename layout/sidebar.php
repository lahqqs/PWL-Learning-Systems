<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<link rel="stylesheet" href="assets/css/style.css">
<?php
function isActive($currentPage, $menuPage) {
    return $currentPage === $menuPage 
        ? 'bg-indigo-600 text-white shadow-md ring-1 ring-indigo-400/30' 
        : 'text-gray-400 hover:bg-gray-800 hover:text-white';
}
$p = $_GET['page'] ?? 'profile';
?>

<aside id="sidebar" class="bg-gray-900 text-white w-54 pt-6 px-0 fixed inset-y-0 left-0 transform -translate-x-full lg:relative lg:translate-x-0 transition-transform duration-300 ease-in-out z-30 shadow-2xl lg:shadow-none flex flex-col h-full">

    <div class="flex items-center gap-3 px-4 pb-4 border-b border-gray-800">
        <img src="assets/images/logo_unindra.png" class="w-6 h-6" alt="Logo Unindra">

        <span class="text-sm font-bold tracking-tight leading-snug bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-blue-400">
            PWL - Learning Systems
        </span>
    </div>

    <nav class="flex-1 px-4 space-y-6 overflow-y-auto pb-6 mt-4 custom-scrollbar">
        
        <div>
            <h3 class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-2 px-3">Overview</h3>
            <div class="space-y-1 pl-2">
                <a href="?page=profile" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1 <?= isActive($p, 'profile') ?>">
                    <span>About Me</span>
                </a>
            </div>
        </div>

        <div>
            <h3 class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-2 px-3">Basic PHP</h3>
            <div class="space-y-1 pl-2">
                <a href="?page=202343502332_helloWorld" class="<?= isActive($p, '202343502332_helloWorld') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Hello World</a>
                <a href="?page=202343502332_variabel" class="<?= isActive($p, '202343502332_variabel') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Variables</a>
                <a href="?page=202343502332_variabelObject" class="<?= isActive($p, '202343502332_variabelObject') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Variable Object</a>
                <a href="?page=202343502332_konstanta" class="<?= isActive($p, '202343502332_konstanta') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Constants</a>
                <a href="?page=202343502332_operator" class="<?= isActive($p, '202343502332_operator') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Operators</a>
                <a href="?page=202343502332_operatorPerbandingan" class="<?= isActive($p, '202343502332_operatorPerbandingan') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Comparison</a>
                <a href="?page=202343502332_operatorString" class="<?= isActive($p, '202343502332_operatorString') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">String Operator</a>
            </div>
        </div>

        <div>
            <h3 class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-2 px-3">Control Flow</h3>
            <div class="space-y-1 pl-2">
                <a href="?page=202343502332_if_else" class="<?= isActive($p, '202343502332_if_else') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">If Else</a>
                <a href="?page=202343502332_elseif" class="<?= isActive($p, '202343502332_elseif') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Else If</a>
                <a href="?page=202343502332_switch_case" class="<?= isActive($p, '202343502332_switch_case') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Switch Case</a>
            </div>
        </div>

        <div>
            <h3 class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-2 px-3">Looping</h3>
            <div class="space-y-1 pl-2">
                <a href="?page=202343502332_while_loop" class="<?= isActive($p, '202343502332_while_loop') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">While Loop</a>
                <a href="?page=202343502332_do_while_loop" class="<?= isActive($p, '202343502332_do_while_loop') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Do While</a>
                <a href="?page=202343502332_for_loop" class="<?= isActive($p, '202343502332_for_loop') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">For Loop</a>
                <a href="?page=202343502332_foreach_loop" class="<?= isActive($p, '202343502332_foreach_loop') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Foreach</a>
            </div>
        </div>

        <div>
            <h3 class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-2 px-3">Functions</h3>
            <div class="space-y-1 pl-2">
                <a href="?page=function" class="<?= isActive($p, 'function') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Basic Function</a>
                <a href="?page=function_parameter" class="<?= isActive($p, 'function_parameter') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Parameters</a>
                <a href="?page=call_by_value" class="<?= isActive($p, 'call_by_value') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Call by Value</a>
                <a href="?page=call_by_reference" class="<?= isActive($p, 'call_by_reference') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Call by Reference</a>
                <a href="?page=opsional_argument" class="<?= isActive($p, 'opsional_argument') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Optional Argument</a>
            </div>
        </div>

        <div>
            <h3 class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-2 px-3">Exercises</h3>
            <div class="space-y-1 pl-2">
                <a href="?page=latihan1" class="<?= isActive($p, 'latihan1') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Latihan 1</a>
                <a href="?page=latihan2" class="<?= isActive($p, 'latihan2') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Latihan 2</a>
                <a href="?page=latihan3" class="<?= isActive($p, 'latihan3') ?> block px-3 py-2 rounded-lg text-sm transition-all duration-200 hover:translate-x-1">Latihan 3</a>
            </div>
        </div>

    </nav>
</aside>