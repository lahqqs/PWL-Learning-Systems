<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<div class="space-y-6">

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Generator Tabel</h2>
        <p class="text-gray-600">
            Masukkan jumlah baris dan kolom untuk membuat tabel secara otomatis.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <form method="POST" class="space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Jumlah Baris
                    </label>
                    <input 
                        type="number" 
                        name="baris" 
                        required
                        class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-indigo-200"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Jumlah Kolom
                    </label>
                    <input 
                        type="number" 
                        name="kolom" 
                        required
                        class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-indigo-200"
                    >
                </div>

                <button 
                    type="submit" 
                    name="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition"
                >
                    Generate Tabel
                </button>

            </form>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 overflow-auto">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Hasil Tabel</h3>

            <?php
            if(isset($_POST['submit'])){
                $baris = $_POST['baris'] ?? 0;
                $kolom = $_POST['kolom'] ?? 0;

                echo "<div class='overflow-x-auto'>";
                echo "<table class='min-w-full border border-gray-200 text-sm text-center'>";

                for($i = 1; $i <= $baris; $i++){
                    echo "<tr class='border-b'>";
                    
                    for($j = 1; $j <= $kolom; $j++){
                        echo "<td class='px-4 py-2 border border-gray-200 hover:bg-indigo-50 transition'>
                                Baris $i, Kolom $j
                              </td>";
                    }

                    echo "</tr>";
                }

                echo "</table>";
                echo "</div>";
            } else {
                echo "<p class='text-gray-400'>Tabel belum dibuat...</p>";
            }
            ?>
        </div>

    </div>

</div>
