
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Overzicht Leveranciers
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-300">

                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-4 py-3 text-left">
                                        Naam
                                    </th>
                                    <th class="border px-4 py-3 text-left">
                                        Contactpersoon
                                    </th>
                                    <th class="border px-4 py-3 text-left">
                                        Leveranciernummer
                                    </th>
                                    <th class="border px-4 py-3 text-left">
                                        Mobiel
                                    </th>
                                    <th class="border px-4 py-3 text-center">
                                        Leverancier Details
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($leveranciers as $leverancier)
                                    <tr>
                                        <td class="border px-4 py-2">
                                            {{ $leverancier['Naam'] }}
                                        </td>

                                        <td class="border px-4 py-2">
                                            {{ $leverancier['ContactPersoon'] }}
                                        </td>

                                        <td class="border px-4 py-2">
                                            {{ $leverancier['LeverancierNummer'] }}
                                        </td>

                                        <td class="border px-4 py-2">
                                            {{ $leverancier['Mobiel'] }}
                                        </td>

                                        <td class="border px-4 py-2 text-center">
                                            <a href="{{ route('leverancier.details', $leverancier['Id']) }}"
                                            class="inline-flex items-center justify-center text-gray-700 hover:text-blue-600"
                                            title="Leverancier details">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    width="22"
                                                    height="22"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round">

                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L9 17l-4 1 1-4Z"/>
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <!-- Paginering + Home -->
<div class="flex justify-center items-center gap-4 mt-6">

    @if ($pagina > 1)
        <a href="{{ route('leveranciers.index', ['page' => $pagina - 1]) }}"
           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
            Vorige
        </a>
    @endif

    <span class="font-semibold">
        Pagina {{ $pagina }} van {{ $totaalPaginas }}
    </span>

    @if ($pagina < $totaalPaginas)
        <a href="{{ route('leveranciers.index', ['page' => $pagina + 1]) }}"
           class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
            Volgende
        </a>
    @endif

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
    </div>
</x-app-layout>
