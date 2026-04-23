<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<div class="space-y-6">

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 transition-all hover:shadow-xl">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Perulangan For</h2>
        <p class="text-gray-600">
            Perulangan <b>for</b> digunakan untuk menjalankan kode berulang dengan jumlah yang sudah ditentukan.
            Terdiri dari inisialisasi, kondisi, dan increment.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 transition-all hover:shadow-xl">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">
                Output
            </h3>

            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 text-gray-800 font-medium">
                <?php
                    for ($i = 0; $i < 10; $i++) {
                        echo $i . " ";
                    }
                ?>
            </div>
        </div>

        <div class="bg-gray-900 rounded-xl shadow-lg border border-gray-800 p-6 relative overflow-hidden">

            <div class="absolute top-0 left-0 w-full px-4 py-2 bg-gray-800 border-b border-gray-700 flex justify-between items-center">
                <span class="text-xs text-gray-400 font-mono">
                    202343502332_for_loop.php
                </span>

                <div class="flex gap-1.5">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                </div>
            </div>

            <pre class="mt-8 text-sm text-green-400 font-mono overflow-x-auto"><code>&lt;?php

<span class="text-gray-500">// Perulangan dari 0 sampai 9</span>
<span class="text-blue-400">for</span> ($i = 0; $i &lt; 10; $i++) {
    <span class="text-blue-400">echo</span> $i . " ";
}

?&gt;</code></pre>

        </div>

    </div>

</div>
