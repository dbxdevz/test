<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Зарплата') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 text-gray-900 dark:text-gray-100 mb-8">
                <h3 class="h-3 text-3xl text-center">Зарплата: {{auth()->user()->salary->total_salary ?? 0}} тг.</h3>
            </div>
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th class="px-6 py-3">Дата</th>
                    <th class="px-6 py-3">Полученные деньги</th>
                    <th class="px-6 py-3">Пополнение деньги</th>
                    <th class="px-6 py-3">Старая зарплата</th>
                    <th class="px-6 py-3">Новая зарплата</th>
                </tr>
                </thead>
                <tbody>
                @foreach($getSalaries as $money)
                    @if($money->type)
                        <tr>
                            <td class="px-6 py-4">{{ $money->created_at->toDateString() }}</td>
                            <td class="px-6 py-4"></td>
                            <td class="px-6 py-4">{{ $money->sum }} тг</td>
                            <td class="px-6 py-4">{{ $money->old_salary }} тг</td>
                            <td class="px-6 py-4">{{ $money->new_salary }} тг</td>
                        </tr>
                    @else
                        <tr>
                            <td class="px-6 py-4">{{ $money->created_at->toDateString() }}</td>
                            <td class="px-6 py-4">{{ $money->sum }} тг</td>
                            <td class="px-6 py-4"></td>
                            <td class="px-6 py-4">{{ $money->old_salary }} тг</td>
                            <td class="px-6 py-4">{{ $money->new_salary }} тг</td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
            {{ $getSalaries->links() }}
        </div>
    </div>
</x-app-layout>
