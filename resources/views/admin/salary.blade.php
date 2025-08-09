<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Зарплаты сотрудников') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th class="px-6 py-3">Сотрудник</th>
                        <th class="px-6 py-3">Зарплата</th>
                        @if(auth()->user()->role_id == 1)
                            <th class="px-6 py-3">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td class="px-6 py-3">{{ $user->name }}</td>
                        <td class="px-6 py-3">{{ $user->salary->total_salary ?? 0 }} тг</td>
                        @if(auth()->user()->role_id == 1)
                            <td class="px-6 py-3">
                                <form action="{{ route('super-admin.salary.destroy.user', $user->id) }}" method="POST">
                                    @csrf
                                    <x-primary-button>
                                        {{ $user->show == 1 ? "Активный" : "Не активный" }}
                                    </x-primary-button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
