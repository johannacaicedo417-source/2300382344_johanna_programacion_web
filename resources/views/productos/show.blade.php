@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden border border-gray-100 animate__animated animate__zoomIn">
        <div class="bg-gradient-to-r from-blue-600 to-sky-500 px-8 py-6 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-extrabold text-white flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Detalles del Producto
                </h2>
                <p class="text-blue-100 mt-1">ID del Producto: #{{ $producto->id }}</p>
            </div>
            <div class="hidden sm:block">
                <span class="bg-white/20 text-white px-4 py-2 rounded-full text-sm font-bold backdrop-blur-sm">
                    {{ $producto->category ? $producto->category->name : 'General' }}
                </span>
            </div>
        </div>
        
        <div class="px-8 py-8 space-y-6">
            <!-- Main Info -->
            <div class="border-b border-gray-100 pb-6 text-center sm:text-left">
                <h3 class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-1">Nombre Comercial</h3>
                <h1 class="text-4xl font-black text-gray-800">{{ $producto->nombre_producto }}</h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Stock Status Box -->
                <div class="p-6 rounded-2xl {{ $producto->stock <= 5 ? 'bg-red-50 border border-red-100' : 'bg-green-50 border border-green-100' }} flex flex-col items-center justify-center">
                    <span class="text-gray-500 text-xs font-bold uppercase tracking-widest mb-2">Disponibilidad</span>
                    <div class="text-5xl font-black {{ $producto->stock <= 5 ? 'text-red-600' : 'text-green-600' }} animate__animated animate__pulse animate__infinite">
                        {{ $producto->stock }}
                    </div>
                    <span class="text-sm font-bold mt-2 text-gray-700 uppercase">Unidades</span>
                </div>

                <!-- Info Grid -->
                <div class="space-y-4">
                    <div>
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-widest">Categoría</span>
                        <p class="font-bold text-gray-700 text-lg">{{ $producto->category ? $producto->category->name : 'Sin Categoría' }}</p>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-widest">Fecha de Ingreso</span>
                        <p class="text-gray-700 font-medium">📅 {{ $producto->fecha_producto->format('d/M/Y') }}</p>
                    </div>
                    <div>
                        <span class="text-gray-400 text-xs font-bold uppercase tracking-widest">Sistema Administrativo</span>
                        <p class="text-xs text-gray-500 italic">Actualizado por última vez: {{ $producto->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-gray-50 rounded-2xl p-6">
                <span class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-2 block">Descripción del Producto</span>
                <p class="text-gray-700 leading-relaxed italic">
                    "{{ $producto->descripcion_producto ?: 'No hay una descripción disponible para este producto.' }}"
                </p>
            </div>
            
            <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                <a href="{{ route('productos.index') }}" class="group flex items-center text-gray-500 font-bold hover:text-gray-800 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Regresar al listado
                </a>
                
                <div class="flex space-x-3">
                    <a href="{{ route('productos.edit', $producto->id) }}" class="px-6 py-3 bg-purple-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl hover:bg-purple-700 transition duration-300">
                        Editar Información
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
