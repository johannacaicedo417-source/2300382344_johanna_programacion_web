@extends('layouts.admin')

@section('content')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
        <script>
            Swal.fire({
                title: '¡Éxito!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#d33',
                timer: 3000
            });
        </script>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Lista de Productos</h1>
        <div class="flex space-x-2">
            <div class="flex">
                <input type="text" id="liveSearch" name="search" placeholder="Buscar producto..." class="border rounded-l px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-600" value="{{ request('search') }}">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-r">
                    Buscar
                </button>
            </div>
            <a href="{{ route('productos.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded ml-2">
                + Nuevo
            </a>
        </div>
    </div>

    <div class="bg-orange-50 shadow-md rounded my-6 overflow-x-auto">
        <table class="min-w-full leading-normal" id="productsTable">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-orange-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <button class="bg-pink-200 hover:bg-pink-300 text-black font-bold py-1 px-3 rounded w-full text-left">Nombre</button>
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-orange-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <button class="bg-pink-200 hover:bg-pink-300 text-black font-bold py-1 px-3 rounded w-full text-left">Categoría</button>
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-orange-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <button class="bg-pink-200 hover:bg-pink-300 text-black font-bold py-1 px-3 rounded w-full text-left">Descripción</button>
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-orange-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <button class="bg-pink-200 hover:bg-pink-300 text-black font-bold py-1 px-3 rounded w-full text-left">Fecha</button>
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-orange-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <button class="bg-pink-200 hover:bg-pink-300 text-black font-bold py-1 px-3 rounded w-full text-left">Stock</button>
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-orange-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <button class="bg-pink-200 hover:bg-pink-300 text-black font-bold py-1 px-3 rounded w-full text-left">Acciones</button>
                    </th>
                </tr>
            </thead>
            <tbody id="productsBody">
                @foreach ($productos as $producto)
                <tr class="product-row">
                    <td class="px-5 py-5 border-b border-gray-200 bg-orange-50 text-sm">
                        <p class="text-gray-900 whitespace-no-wrap font-semibold product-name">{{ $producto->nombre_producto }}</p>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-orange-50 text-sm">
                        <span class="relative inline-block px-3 py-1 font-semibold text-gray-900 leading-tight">
                            <span aria-hidden class="absolute inset-0 bg-yellow-200 opacity-50 rounded-full"></span>
                            <span class="relative">{{ $producto->category ? $producto->category->name : 'Sin Categoría' }}</span>
                        </span>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-orange-50 text-sm">
                        <p class="text-gray-900 whitespace-no-wrap">{{ Str::limit($producto->descripcion_producto, 50) }}</p>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <p class="text-gray-900 whitespace-no-wrap">{{ $producto->fecha_producto->format('d/m/Y') }}</p>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <div class="flex items-center space-x-2">
                            <button onclick="changeStock('{{ $producto->id }}', -1)" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold w-6 h-6 rounded-full flex items-center justify-center transition focus:outline-none">-</button>
                            <span id="stock-{{ $producto->id }}" class="font-bold {{ $producto->stock <= 5 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $producto->stock }}
                            </span>
                            <button onclick="changeStock('{{ $producto->id }}', 1)" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold w-6 h-6 rounded-full flex items-center justify-center transition focus:outline-none">+</button>
                        </div>
                    </td>
                    <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                        <form id="delete-form-{{ $producto->id }}" action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="inline-flex">
                            <a href="{{ route('productos.show', $producto->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded-lg mr-2 transition transform hover:scale-105">Ver</a>
                            <a href="{{ route('productos.edit', $producto->id) }}" class="bg-purple-500 hover:bg-purple-600 text-white font-bold py-1 px-3 rounded-lg mr-2 transition transform hover:scale-105">Editar</a>
                            
                            @csrf
                            @method('DELETE')
                            <button type="button" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded-lg transition transform hover:scale-105" 
                                onclick="confirmDelete('{{ $producto->id }}')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-5 bg-orange-50 border-t flex flex-col xs:flex-row items-center xs:justify-between">
            {{ $productos->links() }}
        </div>
    </div>

    <script>
        document.getElementById('liveSearch').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('.product-row');
            
            rows.forEach(row => {
                let name = row.querySelector('.product-name').textContent.toLowerCase();
                if (name.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        function confirmDelete(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        function changeStock(id, amount) {
            fetch(`/productos/${id}/adjust-stock`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ amount: amount })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const span = document.getElementById('stock-' + id);
                    span.textContent = data.new_stock;
                    span.className = 'font-bold ' + data.color;
                    
                    // Notificación pequeña
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1000,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: 'Stock actualizado'
                    });
                } else {
                    Swal.fire('Error', data.error, 'error');
                }
            });
        }
    </script>
@endsection
