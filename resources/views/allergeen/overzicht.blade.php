
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Overzicht Allergenen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-6">
                    Producten met allergenen
                </h3>

                <form method="GET" action="{{ route('allergenen.overzicht') }}"
                      class="mb-6 flex items-end gap-4">

                    <div>
                        <label for="allergeen" class="block text-sm font-medium mb-2">
                            Selecteer een allergeen
                        </label>

                        <select name="allergeen" id="allergeen"
                                class="border-gray-300 rounded-md shadow-sm">
                            <option value="">Alle allergenen</option>

                            @foreach ($allergenen as $allergeen)
                                <option value="{{ $allergeen['Id'] }}"
                                    {{ (string) $gekozenAllergeen === (string) $allergeen['Id'] ? 'selected' : '' }}>
                                    {{ $allergeen['Naam'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md">
                        Maak selectie
                    </button>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Naam product</th>
                                <th class="px-4 py-3 text-left">Allergeen</th>
                                <th class="px-4 py-3 text-left">Omschrijving</th>
                                <th class="px-4 py-3 text-left">Aantal aanwezig</th>
                                <th class="px-4 py-3 text-left">Info</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($producten as $product)
                                <tr class="border-t">
                                    <td class="px-4 py-3">
                                        {{ $product['ProductNaam'] }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $product['AllergeenNaam'] }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $product['Omschrijving'] }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $product['AantalAanwezig'] ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('allergenen.leverancier', $product['ProductId']) }}"
                                           class="text-blue-600 hover:underline">
                                            ?
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center">
                                        Geen producten gevonden.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $producten->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
