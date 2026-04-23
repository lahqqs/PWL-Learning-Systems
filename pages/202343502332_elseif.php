<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<div class="space-y-6">

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 transition-all hover:shadow-xl">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Percabangan Else If</h2>
        <p class="text-gray-600">
            Modul ini menjelaskan penggunaan struktur <b>if...elseif...else</b> pada PHP.
            Struktur ini digunakan untuk memilih satu kondisi dari beberapa kemungkinan
            berdasarkan nilai yang diberikan.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 transition-all hover:shadow-xl">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">
                Output
            </h3>

            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 text-gray-800 font-medium">
                <?php
                    $hari = 3;

                    if ($hari == 1) {
                        echo "Senin";
                    } elseif ($hari == 2) {
                        echo "Selasa";
                    } elseif ($hari == 3) {
                        echo "Rabu";
                    } elseif ($hari == 4) {
                        echo "Kamis";
                    } elseif ($hari == 5) {
                        echo "Jumat";
                    } elseif ($hari == 6) {
                        echo "Sabtu";
                    } elseif ($hari == 7) {
                        echo "Minggu";
                    } else {
                        echo "Angka yang Anda masukkan melebihi jumlah hari";
                    }
                ?>
            </div>
        </div>

        <div class="bg-gray-900 rounded-xl shadow-lg border border-gray-800 p-6 relative overflow-hidden">

            <div class="absolute top-0 left-0 w-full px-4 py-2 bg-gray-800 border-b border-gray-700 flex justify-between items-center">
                <span class="text-xs text-gray-400 font-mono">
                    202343502332_elseif.php
                </span>

                <div class="flex gap-1.5">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                </div>
            </div>

            <pre class="mt-8 text-sm text-green-400 font-mono overflow-x-auto"><code>&lt;?php

<span class="text-gray-500">// Menentukan nilai hari</span>
$hari = 3;

<span class="text-blue-400">if</span> ($hari == 1) {
    <span class="text-blue-400">echo</span> <span class="text-yellow-300">"Senin"</span>;
} <span class="text-blue-400">elseif</span> ($hari == 2) {
    <span class="text-blue-400">echo</span> <span class="text-yellow-300">"Selasa"</span>;
} <span class="text-blue-400">elseif</span> ($hari == 3) {
    <span class="text-blue-400">echo</span> <span class="text-yellow-300">"Rabu"</span>;
} <span class="text-blue-400">elseif</span> ($hari == 4) {
    <span class="text-blue-400">echo</span> <span class="text-yellow-300">"Kamis"</span>;
} <span class="text-blue-400">elseif</span> ($hari == 5) {
    <span class="text-blue-400">echo</span> <span class="text-yellow-300">"Jumat"</span>;
} <span class="text-blue-400">elseif</span> ($hari == 6) {
    <span class="text-blue-400">echo</span> <span class="text-yellow-300">"Sabtu"</span>;
} <span class="text-blue-400">elseif</span> ($hari == 7) {
    <span class="text-blue-400">echo</span> <span class="text-yellow-300">"Minggu"</span>;
} <span class="text-blue-400">else</span> {
    <span class="text-blue-400">echo</span> <span class="text-yellow-300">"Angka tidak valid"</span>;
}

?&gt;</code></pre>

        </div>

    </div>

</div>
