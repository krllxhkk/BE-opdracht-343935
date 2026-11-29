<x-app-layout>
@if (session('error') || session('success'))
    <div class="max-w-4xl mx-auto px-6 pt-5">
        @if (session('success'))
            <div class="flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-5 py-4 shadow-sm">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100 text-xl text-green-700">
                    ✓
                </span>

                <div>
                    <p class="font-semibold text-green-800">
                        Wijziging geslaagd
                    </p>
                    <p class="text-sm text-green-700">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        @else
            <div class="flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-5 py-4 shadow-sm">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-red-100 text-xl text-red-700">
                    !
                </span>

                <div>
                    <p class="font-semibold text-red-800">
                        Technische storing
                    </p>
                    <p class="text-sm text-red-700">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        @endif
    </div>

    <script>
        setTimeout(() => {
            window.location.replace(
                @json(route('leverancier.details', $leverancier['Id']))
            );
        }, 3000);
    </script>
@endif
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Wijzig Leveranciersgegevens
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form method="POST"
                    action="{{ route('leverancier.update', $leverancier['Id']) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">

                        @php
                            $velden = [
                                'Naam' => 'Naam',
                                'ContactPersoon' => 'Contactpersoon',
                                'LeverancierNummer' => 'Leveranciernummer',
                                'Mobiel' => 'Mobiel',
                                'Straat' => 'Straatnaam',
                                'Huisnummer' => 'Huisnummer',
                                'Postcode' => 'Postcode',
                                'Stad' => 'Stad',
                            ];
                        @endphp

                        @foreach ($velden as $veld => $label)
                            <div class="grid grid-cols-2 items-center gap-4">
                                <label for="{{ $veld }}" class="font-semibold">
                                    {{ $label }}:
                                </label>

                                <input
                                    type="text"
                                    id="{{ $veld }}"
                                    name="{{ $veld }}"
                                    value="{{ old($veld, $leverancier[$veld]) }}"
                                    class="border-gray-300 rounded-md shadow-sm w-full"
                                >
                            </div>
                        @endforeach

                    </div>

                    <div class="flex justify-between mt-6">

    <button type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
        Sla Op
    </button>

    <div class="flex gap-3">
        <a href="{{ route('leverancier.details', $leverancier['Id']) }}"
           class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded">
            Terug
        </a>

        <a href="/magazijnmedewerker"
   style="display: inline-block !important;
          background: #374151 !important;
          color: #ffffff !important;
          padding: 10px 25px !important;
          border: 2px solid #374151 !important;
          border-radius: 6px !important;
          visibility: visible !important;
          opacity: 1 !important;">
    Home
</a>
    </div>

</div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
