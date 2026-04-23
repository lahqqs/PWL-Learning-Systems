<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<div class="space-y-6">

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-2">Form Biodata</h2>
        <p class="text-gray-600">
            Silakan isi data diri Anda pada form berikut. Data akan ditampilkan setelah disubmit.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <form method="POST" class="space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="nama" class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-indigo-200">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Umur</label>
                    <input type="text" name="umur" class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-indigo-200">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                    <div class="flex gap-4">
                        <label><input type="radio" name="gender" value="Pria"> Pria</label>
                        <label><input type="radio" name="gender" value="Wanita"> Wanita</label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hobi</label>
                    <div class="flex gap-4">
                        <label><input type="checkbox" name="hobi[]" value="Travelling"> Travelling</label>
                        <label><input type="checkbox" name="hobi[]" value="Shopping"> Shopping</label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Pendidikan</label>
                    <select name="pendidikan" class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-indigo-200">
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="S1">S1</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <textarea name="alamat" rows="3" class="w-full mt-1 p-2 border rounded-lg focus:ring focus:ring-indigo-200"></textarea>
                </div>

                <button type="submit" name="submit"
                    class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                    Simpan Data
                </button>

            </form>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Hasil Biodata</h3>

            <div class="text-gray-700 space-y-2">
                <?php
                if(isset($_POST['submit'])){
                    $nama = $_POST['nama'] ?? '';
                    $umur = $_POST['umur'] ?? '';
                    $gender = $_POST['gender'] ?? '';
                    $pendidikan = $_POST['pendidikan'] ?? '';
                    $alamat = $_POST['alamat'] ?? '';

                    $hobi = "";
                    if(!empty($_POST['hobi'])){
                        $hobi = implode(", ", $_POST['hobi']);
                    }

                    echo "<p><b>Nama:</b> $nama</p>";
                    echo "<p><b>Umur:</b> $umur</p>";
                    echo "<p><b>Gender:</b> $gender</p>";
                    echo "<p><b>Hobi:</b> $hobi</p>";
                    echo "<p><b>Pendidikan:</b> $pendidikan</p>";
                    echo "<p><b>Alamat:</b> $alamat</p>";
                } else {
                    echo "<p class='text-gray-400'>Belum ada data yang ditampilkan...</p>";
                }
                ?>
            </div>
        </div>

    </div>

</div>
