<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Раскрой') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">Дата</th>
                        <th class="px-6 py-3">Сумма раскроя</th>
                        <th class="px-6 py-3">Количество</th>
                        <th class="px-6 py-3">Сумма</th>
                        <th class="px-6 py-3">Старая зарплата</th>
                        <th class="px-6 py-3">Новая зарплата</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($ldsps as $ldsp)
                    <tr>
                        <td class="px-6 py-4">{{ $ldsp->created_at->toDateString() }}</td>
                        <td class="px-6 py-4">{{ $ldsp->ldsp_price }} тг</td>
                        <td class="px-6 py-4">{{ $ldsp->ldsp_qty }} шт</td>
                        <td class="px-6 py-4">{{ $ldsp->salary }} тг</td>
                        <td class="px-6 py-4">{{ $ldsp->old_salary }} тг</td>
                        <td class="px-6 py-4">{{ $ldsp->new_salary }} тг</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            {{ $ldsps->links() }}
        </div>
    </div>
</x-app-layout>
