@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    @media print {
        .no-print { display: none; }
        .shadow-2xl { shadow: none; }
        body { background: white; }
    }
    .signature-card:hover { transform: translateY(-5px); transition: all 0.3s; }
</style>

<div class="max-w-4xl mx-auto p-8 bg-white shadow-2xl rounded-xl border border-gray-100 my-10 font-sans animate__animated animate__fadeIn">
    <!-- Header/Title -->
    <div class="text-center mb-12 border-b pb-6">
        <h1 class="text-4xl font-extrabold text-blue-900 mb-2">Proyecto: Sistema de Gestión de Productos</h1>
        <p class="text-gray-600 italic">Programación Web - Entrega Final</p>
        <div class="mt-4 no-print">
            <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 00-2 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 00-2 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Imprimir Documento
            </button>
        </div>
    </div>

    <!-- Requirements Section (From Image) -->
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <span class="mr-3 bg-blue-100 p-2 rounded-full text-blue-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            Requerimientos Implementados
        </h2>
        
        <ul class="grid grid-cols-1 gap-4">
            <li class="flex items-center p-4 bg-gray-50 rounded-lg border-l-4 border-green-500 hover:bg-white transition shadow-sm">
                <span class="text-green-500 mr-4 text-xl">✅</span>
                <span class="text-gray-700 font-medium truncate">Registro, edición y eliminación de productos (CRUD).</span>
                <span class="ml-auto bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">OK</span>
            </li>
            <li class="flex items-center p-4 bg-gray-50 rounded-lg border-l-4 border-green-500 hover:bg-white transition shadow-sm">
                <span class="text-green-500 mr-4 text-xl">✅</span>
                <span class="text-gray-700 font-medium">Control de stock (Inventario interactivo).</span>
                <span class="ml-auto bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">OK</span>
            </li>
            <li class="flex items-center p-4 bg-gray-50 rounded-lg border-l-4 border-green-500 hover:bg-white transition shadow-sm">
                <span class="text-green-500 mr-4 text-xl">✅</span>
                <span class="text-gray-700 font-medium">Uso del patrón MVC (Laravel structure).</span>
                <span class="ml-auto bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">OK</span>
            </li>
            <li class="flex items-center p-4 bg-gray-50 rounded-lg border-l-4 border-green-500 hover:bg-white transition shadow-sm">
                <span class="text-green-500 mr-4 text-xl">✅</span>
                <span class="text-gray-700 font-medium">Rutas CRUD (Route::resource).</span>
                <span class="ml-auto bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">OK</span>
            </li>
            <li class="flex items-center p-4 bg-gray-50 rounded-lg border-l-4 border-green-500 hover:bg-white transition shadow-sm">
                <span class="text-green-500 mr-4 text-xl">✅</span>
                <span class="text-gray-700 font-medium">Controlador de gestión (ProductoController).</span>
                <span class="ml-auto bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">OK</span>
            </li>
        </ul>
    </div>

    <!-- Description -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-8 rounded-xl mb-12 border-l-8 border-blue-600 shadow-inner">
        <p class="text-gray-700 leading-relaxed text-lg">
            El proyecto implementa una <strong>arquitectura monolítica</strong> robusta con Laravel 11. Se han aplicado principios de código limpio (Clean Code) y una interfaz de usuario premium basada en Tailwind CSS para garantizar una experiencia de usuario fluida y profesional.
        </p>
    </div>

    <!-- Signatures Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16 pt-10 border-t border-gray-200">
        <!-- Estudiante -->
        <div class="text-center signature-card p-4 rounded-lg bg-gray-50">
            <div class="h-24 flex items-end justify-center mb-4">
                <div class="border-b-2 border-gray-300 w-3/4 pb-1 italic text-gray-400">
                    Johanna Caicedo
                </div>
            </div>
            <div class="w-full font-bold text-gray-800 uppercase text-xs tracking-widest">
                FIRMA ESTUDIANTE
            </div>
        </div>

        <!-- Docente 1 -->
        <div class="text-center signature-card p-4 rounded-lg bg-gray-50">
            <div class="h-24 flex flex-col items-center justify-center mb-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=DOCENTE_VERNAZA" alt="QR" class="w-16 h-16 shadow-md rounded p-1 bg-white">
                <span class="text-[10px] text-gray-500 mt-2">POLK BRANDO VERNAZA Q.</span>
            </div>
            <div class="w-full font-bold text-gray-800 uppercase text-xs tracking-widest">
                FIRMA DOCENTE
            </div>
        </div>

        <!-- Docente 2 -->
        <div class="text-center signature-card p-4 rounded-lg bg-gray-50">
            <div class="h-24 flex flex-col items-center justify-center mb-4">
                 <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=JONATHAN_ARANA" alt="QR" class="w-16 h-16 shadow-md rounded p-1 bg-white">
                <span class="text-[10px] text-gray-500 mt-2">Ing. Jonathan Arana</span>
            </div>
            <div class="w-full font-bold text-gray-800 uppercase text-xs tracking-widest">
                FIRMA DOCENTE
            </div>
        </div>
    </div>
</div>
@endsection
