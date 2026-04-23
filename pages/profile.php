<?php if (!defined('DASHBOARD_ACCESS')) die('Direct access not permitted'); ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6 lg:col-span-1 flex flex-col items-center text-center transition-all hover:shadow-xl">
        <img src="assets/images/pass_photo.jpeg" alt="Pemuda Tampan" class="w-32 h-32 rounded-full shadow-md border-4 border-white mb-4">
        <h2 class="text-2xl font-bold text-gray-900">La Hakiki Saralipu</h2>
        <p class="text-indigo-600 font-medium mb-4">Pemuda Tampan</p>
        <p class="text-gray-500 text-sm mb-6 leading-relaxed">
        Saya merupakan mahasiswa Teknik Informatika semester 6 di Universitas Indraprasta PGRI. Project ini merupakan tugas mata kuliah Pemrograman Web Lanjut (PWL), yang dikembangkan menggunakan PHP, Tailwind CSS, dan JavaScript. Untuk menghasilkan antarmuka yang responsif dan fungsional.
        </p>
        <div class="w-full border-t border-gray-100 pt-4 flex justify-center gap-5">
            <a href="https://github.com/lahqqs" target="_blank"
            class="text-gray-400 hover:text-gray-900 transition transform hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                    <path d="M12 0C5.37 0 0 5.37 0 12a12 12 0 008.2 11.38c.6.1.82-.26.82-.58v-2.03c-3.34.73-4.04-1.42-4.04-1.42-.55-1.38-1.34-1.75-1.34-1.75-1.1-.76.08-.75.08-.75 1.22.09 1.86 1.25 1.86 1.25 1.08 1.86 2.84 1.32 3.53 1 .1-.79.42-1.32.76-1.62-2.66-.3-5.46-1.33-5.46-5.93 0-1.31.47-2.38 1.24-3.22-.12-.3-.54-1.5.12-3.12 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 016 0c2.28-1.55 3.29-1.23 3.29-1.23.66 1.62.24 2.82.12 3.12.77.84 1.24 1.91 1.24 3.22 0 4.61-2.8 5.62-5.47 5.92.43.37.82 1.1.82 2.22v3.29c0 .32.22.69.82.58A12 12 0 0024 12c0-6.63-5.37-12-12-12z"/>
                </svg>
            </a>
            <a href="https://www.linkedin.com/in/la-hakiki-saralipu-58b103215/" target="_blank"
            class="text-gray-400 hover:text-indigo-600 transition transform hover:scale-110">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                    <path d="M22.23 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.72V1.72C24 .77 23.21 0 22.23 0zM7.12 20.45H3.56V9h3.56v11.45zM5.34 7.52a2.06 2.06 0 110-4.12 2.06 2.06 0 010 4.12zM20.45 20.45h-3.56v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.15 1.46-2.15 2.97v5.7H9.31V9h3.42v1.56h.05c.48-.9 1.66-1.85 3.42-1.85 3.66 0 4.33 2.41 4.33 5.54v6.2z"/>
                </svg>
            </a>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Academic Information</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">NPM</p>
                    <p class="font-semibold text-gray-900">202343502332</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Major</p>
                    <p class="font-semibold text-gray-900">Computer Science (Informatics Engineering)</p>
                </div>
                  <div>
                    <p class="text-sm text-gray-500">Semester / Class</p>
                    <p class="font-semibold text-gray-900">6 / S6K</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Institution</p>
                    <p class="font-semibold text-gray-900">Universitas Indraprasta PGRI</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Technical Arsenal</h3>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-sm font-medium border border-indigo-100">PHP 8</span>
                <span class="px-3 py-1 bg-cyan-50 text-cyan-600 rounded-full text-sm font-medium border border-cyan-100">Tailwind CSS</span>
                <span class="px-3 py-1 bg-yellow-50 text-yellow-600 rounded-full text-sm font-medium border border-yellow-100">JavaScript</span>
                <span class="px-3 py-1 bg-gray-50 text-gray-600 rounded-full text-sm font-medium border border-gray-200">MySQL</span>
                <span class="px-3 py-1 bg-orange-50 text-orange-600 rounded-full text-sm font-medium border border-orange-100">Git</span>
                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-sm font-medium border border-blue-100">PostgreSQL</span>
                <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-sm font-medium border border-red-100">Java</span>
                <span class="px-3 py-1 bg-gray-800 text-white rounded-full text-sm font-medium border border-gray-700">Linux</span>
                <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-sm font-medium border border-green-100">Networking</span>
            </div>
        </div>

    </div>
</div>