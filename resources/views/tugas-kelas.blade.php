<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tugas Kelas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-8">
                
                <section class="mb-10">
                    <div class="flex justify-between items-center border-b border-blue-600 pb-2 mb-6">
                        <h3 class="text-blue-600 text-2xl">Daftar Tugas</h3>
                    </div>
                    
                    <div class="space-y-4">
                        <div onclick="window.location.href='{{ route('dashboard', ['task' => 'Tugas UAS - Pengembangan Mobile']) }}'" 
                             class="flex items-center justify-between p-4 border border-gray-100 rounded-lg hover:bg-blue-50 hover:border-blue-200 transition cursor-pointer group">
                            <div class="flex items-center space-x-4">
                                <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white group-hover:scale-110 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-800 font-bold group-hover:text-blue-700">Tugas UAS - Pengembangan Mobile</p>
                                    <p class="text-gray-500 text-sm">Diposting 10 Apr</p>
                                </div>
                            </div>
                            <span class="text-blue-600 text-sm font-medium opacity-0 group-hover:opacity-100 transition">Kumpulkan &rarr;</span>
                        </div>

                        <div onclick="window.location.href='{{ route('dashboard', ['task' => 'Latihan CRUD Laravel']) }}'" 
                             class="flex items-center justify-between p-4 border border-gray-100 rounded-lg hover:bg-blue-50 hover:border-blue-200 transition cursor-pointer group">
                            <div class="flex items-center space-x-4">
                                <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white group-hover:scale-110 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-800 font-bold group-hover:text-blue-700">Latihan CRUD Laravel</p>
                                    <p class="text-gray-500 text-sm">Diposting 8 Apr</p>
                                </div>
                            </div>
                            <span class="text-blue-600 text-sm font-medium opacity-0 group-hover:opacity-100 transition">Kumpulkan &rarr;</span>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>