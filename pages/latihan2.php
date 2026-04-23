<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<div class="space-y-6">

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Konversi Nilai</h2>
        <p class="text-gray-600">
            Masukkan nilai angka (0 - 100) untuk dikonversi menjadi nilai huruf.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <form method="POST" class="space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Nilai Angka
                    </label>
                    <input 
                        type="number" 
                        name="nilai" 
                        min="0" 
                        max="100" 
                        required
                        class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-indigo-200"
                    >
                </div>

                <button 
                    type="submit" 
                    name="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition"
                >
                    Konversi Nilai
                </button>

            </form>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Hasil Konversi</h3>

            <div class="text-gray-700 space-y-2">
                <?php
                if(isset($_POST['submit'])){
                    $nilai = $_POST['nilai'] ?? 0;
                    $huruf = "";

                    if($nilai >= 85 && $nilai <= 100){
                        $huruf = "A";
                    } elseif($nilai >= 70 && $nilai <= 84){
                        $huruf = "B";
                    } elseif($nilai >= 60 && $nilai < 70){
                        $huruf = "C";
                    } elseif($nilai >= 50 && $nilai < 60){
                        $huruf = "D";
                    } elseif($nilai < 50){
                        $huruf = "E";
                    } else {
                        $huruf = "Tidak valid";
                    }

                    echo "<p><b>Nilai Angka:</b> $nilai</p>";
                    echo "<p><b>Nilai Huruf:</b> <span class='text-indigo-600 font-bold text-lg'>$huruf</span></p>";
                } else {
                    echo "<p class='text-gray-400'>Belum ada hasil konversi...</p>";
                }
                ?>
            </div>
        </div>

    </div>

</div>
