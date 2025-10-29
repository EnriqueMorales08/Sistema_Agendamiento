@extends('layouts.app')

@section('title', 'Calendario de Citas')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">Calendario</h1>
        <div class="flex space-x-2">
            <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <i class="fas fa-plus mr-2"></i>Nueva Cita
            </button>
            <button class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <i class="fas fa-filter mr-2"></i>Filtrar
            </button>
            <button class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <i class="fas fa-download mr-2"></i>Exportar
            </button>
        </div>
    </div>

    <!-- Selector de fecha -->
    <div class="mt-4 flex items-center">
        <button class="p-2 rounded-full hover:bg-gray-200">
            <i class="fas fa-chevron-left"></i>
        </button>
        <h2 class="mx-4 text-lg font-semibold">{{ $currentDate->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</h2>
        <button class="p-2 rounded-full hover:bg-gray-200">
            <i class="fas fa-chevron-right"></i>
        </button>
        <button class="ml-4 px-3 py-1 bg-white border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50">
            Hoy
        </button>
    </div>

    <!-- Pestañas de vista -->
    <div class="mt-4 border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
            <a href="#" class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Día
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Semana
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Mes
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Agenda
            </a>
        </nav>
    </div>
</div>

<!-- Calendario -->
<div class="bg-white shadow overflow-hidden rounded-lg">
    <!-- Encabezados de columnas -->
    <div class="grid grid-cols-1 md:grid-cols-{{ count($providers) + 1 }} border-b border-gray-200">
        <div class="py-3 px-4 text-sm font-medium text-gray-500 uppercase tracking-wider">Hora</div>
        @foreach($providers as $provider)
            <div class="py-3 px-4 text-sm font-medium text-gray-500 uppercase tracking-wider border-l border-gray-200">
                {{ $provider }}
            </div>
        @endforeach
    </div>

    <!-- Filas de tiempo -->
    <div class="divide-y divide-gray-200">
        @foreach($timeSlots as $slot)
            <div class="grid grid-cols-1 md:grid-cols-{{ count($providers) + 1 }} min-h-16">
                <!-- Hora -->
                <div class="py-2 px-4 text-sm text-gray-500 border-r border-gray-200 flex items-start">
                    {{ $slot['time'] }}
                </div>

                <!-- Celdas de proveedores -->
                @foreach($providers as $provider)
                    @php
                        $appointment = collect($slot['appointments'])->firstWhere('provider', $provider);
                    @endphp
                    <div class="relative p-1 border-r border-b border-gray-100 min-h-16">
                        @if($appointment)
                            <div class="absolute inset-1 rounded p-2 text-white" 
                                 style="background-color: {{ $appointment['color'] }}; height: calc(100% - 0.5rem);">
                                <div class="font-medium text-sm">{{ $appointment['title'] }}</div>
                                <div class="text-xs opacity-80">{{ $appointment['time'] }} - {{ date('H:i', strtotime($appointment['time']) + ($appointment['duration'] * 60)) }}</div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>

<!-- Botón flotante para nueva cita -->
<button class="fixed bottom-8 right-8 w-14 h-14 bg-blue-600 rounded-full shadow-lg text-white flex items-center justify-center hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
    <i class="fas fa-plus text-xl"></i>
</button>
@endsection
