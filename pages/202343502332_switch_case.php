<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<div class="space-y-6">

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 transition-all hover:shadow-xl">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Percabangan Switch Case</h2>
        <p class="text-gray-600">
            Struktur <b>switch</b> digunakan untuk memilih satu kondisi dari banyak pilihan.
            Cocok digunakan sebagai alternatif dari <b>if...elseif</b> yang memiliki banyak kondisi.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 transition-all hover:shadow-xl">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">
                Output
            </h3>

            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 text-gray-800 font-medium">
                <?php
                    $bulan = 2;

                    switch ($bulan)
                    {
                        case 1: echo "Januari"; break;
                        case 2: echo "Februari"; break;
                        case 3: echo "Maret"; break;
                        case 4: echo "April"; break;
                        case 5: echo "Mei"; break;
                        case 6: echo "Juni"; break;
                        case 7: echo "Juli"; break;
                        case 8: echo "Agustus"; break;
                        case 9: echo "September"; break;
                        case 10: echo "Oktober"; break;
                        case 11: echo "November"; break;
                        case 12: echo "Desember"; break;
                        default: echo "Bulan tidak valid";
                    }
                ?>
            </div>
        </div>

        <div class="bg-gray-900 rounded-xl shadow-lg border border-gray-800 p-6 relative overflow-hidden">

            <div class="absolute top-0 left-0 w-full px-4 py-2 bg-gray-800 border-b border-gray-700 flex justify-between items-center">
                <span class="text-xs text-gray-400 font-mono">
                    202343502332_switch_case.php
                </span>

                <div class="flex gap-1.5">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                </div>
            </div>

            <pre class="mt-8 text-sm text-green-400 font-mono overflow-x-auto"><code>&lt;?php

$bulan = 2;

<span class="text-blue-400">switch</span> ($bulan) {
    <span class="text-blue-400">case</span> 1: <span class="text-blue-400">echo</span> "Januari"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 2: <span class="text-blue-400">echo</span> "Februari"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 3: <span class="text-blue-400">echo</span> "Maret"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 4: <span class="text-blue-400">echo</span> "April"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 5: <span class="text-blue-400">echo</span> "Mei"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 6: <span class="text-blue-400">echo</span> "Juni"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 7: <span class="text-blue-400">echo</span> "Juli"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 8: <span class="text-blue-400">echo</span> "Agustus"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 9: <span class="text-blue-400">echo</span> "September"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 10: <span class="text-blue-400">echo</span> "Oktober"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 11: <span class="text-blue-400">echo</span> "November"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">case</span> 12: <span class="text-blue-400">echo</span> "Desember"; <span class="text-blue-400">break</span>;
    <span class="text-blue-400">default</span>: <span class="text-blue-400">echo</span> "Bulan tidak valid";
}

?&gt;</code></pre>

        </div>

    </div>

</div>
