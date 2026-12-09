
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Overzicht leverancier gegevens
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-6">
                    Leverancier informatie
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Naam leverancier</th>
                                <th class="px-4 py-3 text-left">Contactpersoon</th>
                                <th class="px-4 py-3 text-left">Mobiel</th>
                                <th class="px-4 py-3 text-left">Stad</th>
                                <th class="px-4 py-3 text-left">Straat</th>
                                <th class="px-4 py-3 text-left">Huisnummer</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr class="border-t">
                                <td class="px-4 py-3">
                                    {{ $leverancier['LeverancierNaam'] }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $leverancier['ContactPersoon'] }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $leverancier['Mobiel'] }}
                                </td>

                                @if ($leverancier['Stad'] === null)
                                    <td colspan="3" class="px-4 py-3 text-center">
                                        Er zijn geen adresgegevens bekend
                                    </td>
                                @else
                                    <td class="px-4 py-3">
                                        {{ $leverancier['Stad'] }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $leverancier['Straat'] }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $leverancier['Huisnummer'] }}
                                    </td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    <a href="{{ route('allergenen.overzicht') }}"
                       class="text-blue-600 hover:underline">
                        Terug naar Overzicht Allergenen
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
