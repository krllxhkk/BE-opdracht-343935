
<x-app-layout>
@if (session('error'))
    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

@if (session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
        {{ session('success') }}
    </div>
@endif
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Leverancier Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <table class="min-w-full border border-gray-300">
                    <tbody>
                        <tr>
                            <td class="border px-4 py-3 font-semibold">Naam</td>
                            <td class="border px-4 py-3">{{ $leverancier['Naam'] }}</td>
                        </tr>
                        <tr>
                            <td class="border px-4 py-3 font-semibold">Contactpersoon</td>
                            <td class="border px-4 py-3">{{ $leverancier['ContactPersoon'] }}</td>
                        </tr>
                        <tr>
                            <td class="border px-4 py-3 font-semibold">Leveranciernummer</td>
                            <td class="border px-4 py-3">{{ $leverancier['LeverancierNummer'] }}</td>
                        </tr>
                        <tr>
                            <td class="border px-4 py-3 font-semibold">Mobiel</td>
                            <td class="border px-4 py-3">{{ $leverancier['Mobiel'] }}</td>
                        </tr>
                        <tr>
                            <td class="border px-4 py-3 font-semibold">Straatnaam</td>
                            <td class="border px-4 py-3">{{ $leverancier['Straat'] }}</td>
                        </tr>
                        <tr>
                            <td class="border px-4 py-3 font-semibold">Huisnummer</td>
                            <td class="border px-4 py-3">{{ $leverancier['Huisnummer'] }}</td>
                        </tr>
                        <tr>
                            <td class="border px-4 py-3 font-semibold">Postcode</td>
                            <td class="border px-4 py-3">{{ $leverancier['Postcode'] }}</td>
                        </tr>
                        <tr>
                            <td class="border px-4 py-3 font-semibold">Stad</td>
                            <td class="border px-4 py-3">{{ $leverancier['Stad'] }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="flex items-center mt-6">
    <a href="{{ route('leverancier.edit', $leverancier['Id']) }}"
       class="bg-blue-600 text-white px-5 py-2 rounded">
        Wijzig
    </a>

    <a href="{{ route('leveranciers.index') }}"
       class="bg-gray-200 text-gray-800 px-5 py-2 rounded ml-auto">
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

            </div>
        </div>
    </div>
</x-app-layout>
