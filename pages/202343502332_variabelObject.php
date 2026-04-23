<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<div class="space-y-6">

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 transition-all hover:shadow-xl">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Object (Class stdClass)</h2>
        <p class="text-gray-600">
            Object digunakan untuk menyimpan data dalam bentuk properti.
            Pada PHP, object dapat dibuat menggunakan <b>stdClass</b>.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 transition-all hover:shadow-xl">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">
                Output
            </h3>

            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 text-gray-800 font-medium">
                <?php
                    $murid = new \stdClass;
                    $murid->nama = "Upin";
                    $murid->usia = 5;
                    $murid->hobi = array("membaca", "mewarnai");

                    echo "$murid->nama berusia $murid->usia tahun <br/>";
                    echo "Hobinya : ";
                    echo $murid->hobi[0];
                    echo " dan ";
                    echo $murid->hobi[1];
                ?>
            </div>
        </div>

        <div class="bg-gray-900 rounded-xl shadow-lg border border-gray-800 p-6 relative overflow-hidden">

            <div class="absolute top-0 left-0 w-full px-4 py-2 bg-gray-800 border-b border-gray-700 flex justify-between items-center">
                <span class="text-xs text-gray-400 font-mono">
                    202343502332_variabelObject.php
                </span>

                <div class="flex gap-1.5">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                </div>
            </div>

            <pre class="mt-8 text-sm text-green-400 font-mono overflow-x-auto"><code>&lt;?php

$murid = new stdClass;
$murid->nama = "Upin";
$murid->usia = 5;
$murid->hobi = array("membaca", "mewarnai");

echo "$murid->nama berusia $murid->usia tahun";
echo "Hobinya : " . $murid->hobi[0] . " dan " . $murid->hobi[1];

?&gt;</code></pre>

        </div>

    </div>

</div>
