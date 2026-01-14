@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100 animate__animated animate__fadeInUp">
        <div class="bg-gradient-to-r from-purple-600 to-indigo-500 px-8 py-6">
            <h2 class="text-3xl font-extrabold text-white flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Editar Producto
            </h2>
            <p class="text-purple-100 mt-2">Modifica los detalles del producto seleccionado.</p>
        </div>
        
        <div class="px-8 py-8">
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg animate__animated animate__shakeX">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700 font-bold uppercase tracking-wider">Errores detectados:</p>
                            <ul class="mt-1 list-disc list-inside text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('productos.update', $producto->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2 uppercase tracking-wide" for="nombre_producto">
                            Nombre del Producto
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            </span>
                            <input class="pl-10 block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 transition duration-200" id="nombre_producto" type="text" name="nombre_producto" value="{{ old('nombre_producto', $producto->nombre_producto) }}" required>
                        </div>
                    </div>
                    
                    <!-- Categoría -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2 uppercase tracking-wide" for="category_id">
                            Categoría
                        </label>
                        <select class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 transition duration-200" id="category_id" name="category_id">
                            <option value="">-- Seleccionar --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $producto->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Stock -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2 uppercase tracking-wide" for="stock">
                            Cantidad en Stock
                        </label>
                        <input class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 transition duration-200" id="stock" type="number" name="stock" value="{{ old('stock', $producto->stock) }}" min="0" required>
                    </div>

                    <!-- Fecha -->
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2 uppercase tracking-wide" for="fecha_producto">
                            Fecha de Ingreso
                        </label>
                        <input class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 transition duration-200" id="fecha_producto" type="date" name="fecha_producto" value="{{ old('fecha_producto', $producto->fecha_producto->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <!-- Descripción -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2 uppercase tracking-wide" for="descripcion_producto">
                        Descripción Detallada
                    </label>
                    <textarea class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 transition duration-200" id="descripcion_producto" name="descripcion_producto" rows="4">{{ old('descripcion_producto', $producto->descripcion_producto) }}</textarea>
                </div>
                
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
                    <a href="{{ route('productos.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition duration-300">
                        Cancelar
                    </a>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-purple-600 to-indigo-500 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
                        Actualizar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
