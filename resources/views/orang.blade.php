<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Orang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-8">
                
                <section class="mb-10">
                    <h3 class="text-blue-600 text-2xl border-b border-blue-600 pb-2 mb-6">Pengajar</h3>
                    <div class="flex items-center space-x-4">
                        <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-500">M</div>
                        <span class="text-gray-800 font-medium">Meylani Utari</span>
                    </div>
                </section>

                <section>
                    <div class="flex justify-between items-center border-b border-blue-600 pb-2 mb-6">
                        <h3 class="text-blue-600 text-2xl">Teman Sekelas</h3>
                        <span class="text-gray-500 text-sm">{{ $totalSiswa }} siswa</span>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($users as $user)
                        <div class="flex items-center space-x-4 border-b border-gray-50 pb-3">
                            <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center text-white text-sm font-bold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="text-gray-700">{{ $user->name }}</span>
                        </div>
                        @endforeach
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>