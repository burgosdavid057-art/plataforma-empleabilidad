<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Gestión de Usuarios</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-6 flex gap-3 flex-wrap">
                <x-text-input name="search" :value="request('search')" placeholder="Buscar por nombre o email..." class="flex-1" />
                <select name="role" class="border-gray-300 rounded-md shadow-sm text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Todos los roles</option>
                    <option value="candidate" {{ request('role') === 'candidate' ? 'selected' : '' }}>Candidatos</option>
                    <option value="company" {{ request('role') === 'company' ? 'selected' : '' }}>Empresas</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administradores</option>
                </select>
                <x-primary-button>Buscar</x-primary-button>
            </form>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rol</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registrado</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr class="{{ ! $user->is_active ? 'bg-gray-50 opacity-60' : '' }}">
                                <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="text-xs px-2 py-0.5 rounded-full
                                        {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' :
                                           ($user->role === 'company' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs px-2 py-0.5 rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                        {{ $user->is_active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-400">{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    @unless($user->isAdmin())
                                        <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                            @csrf
                                            <button type="submit" class="text-xs text-indigo-600 hover:underline">
                                                {{ $user->is_active ? 'Desactivar' : 'Activar' }}
                                            </button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $users->withQueryString()->links() }}</div>
        </div>
    </div>
</x-app-layout>
