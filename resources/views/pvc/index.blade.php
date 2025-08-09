<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Раскрой') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('pvc.bonus') }}" class="mb-4 mr-4 text-white bg-gray-700 hover:bg-gray-800 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-800" type="button">
                Бонусы
            </a>
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Дата</th>
                    <th class="px-6 py-3">Метр</th>
                    <th class="px-6 py-3">Сумма</th>
                    <th class="px-6 py-3">Старая зарплата</th>
                    <th class="px-6 py-3">Новая зарплата</th>
                </tr>
                </thead>
                <tbody>
                @foreach($pvcs as $pvc)
                    <tr>
                        <td class="px-6 py-4">{{ $pvc->created_at->toDateString() }}</td>
                        <td class="px-6 py-4">{{ $pvc->pvc_m }} шт</td>
                        <td class="px-6 py-4">{{ $pvc->salary }} тг</td>
                        <td class="px-6 py-4">{{ $pvc->old_salary }} тг</td>
                        <td class="px-6 py-4">{{ $pvc->new_salary }} тг</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            {{ $pvcs->links() }}
        </div>
    </div>
</x-app-layout>
