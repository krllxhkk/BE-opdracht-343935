
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Jamin Manager') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">
                        Welkom bij Jamin Manager
                    </h3>

                    <p class="mb-6">
                        Kies hieronder welke informatie je wilt bekijken.
                    </p>

                    <a href="{{ route('allergenen.overzicht') }}"
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-5 rounded-lg">
                        Overzicht Allergenen
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
