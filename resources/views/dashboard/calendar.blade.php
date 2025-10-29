<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Calendario de Citas - Sistema de Agendamiento</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen" x-data="calendarApp()">
        <!-- Sidebar -->
        <aside class="fixed left-0 top-0 h-screen w-56 bg-gradient-to-b from-gray-900 to-gray-800 text-white shadow-2xl z-50">
            <div class="p-5">
                <div class="flex items-center space-x-2 mb-6">
                    <div class="w-8 h-8 bg-cyan-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold">Agendamiento</h1>
                        <p class="text-xs text-gray-400">Talleres</p>
                    </div>
                </div>

                <nav class="space-y-1">
                    <a href="#" class="flex items-center space-x-2 px-3 py-2 rounded-lg bg-cyan-600 text-white text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Calendario</span>
                    </a>
                    <a href="#" class="flex items-center space-x-2 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-700 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Clientes</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="ml-56 p-4">
            <!-- Mensajes de éxito/error -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            <!-- Header -->
            <div class="mb-4">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Calendario</h2>
                        <p class="text-gray-500 text-sm">{{ $selectedDate->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</p>
                    </div>
                    <button @click="showModal = true" class="px-4 py-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-lg text-sm font-medium shadow-lg hover:shadow-xl">
                        + Nueva Cita
                    </button>
                </div>

                <!-- Filtros de Región -->
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-sm font-medium text-gray-700">Región:</span>
                    <a href="?date={{ $selectedDate->format('Y-m-d') }}&region=01" 
                       class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ request('region') == '01' ? 'bg-cyan-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                        Piura (11)
                    </a>
                    <a href="?date={{ $selectedDate->format('Y-m-d') }}&region=02" 
                       class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ request('region') == '02' ? 'bg-cyan-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                        Chiclayo (7)
                    </a>
                    <a href="?date={{ $selectedDate->format('Y-m-d') }}" 
                       class="px-3 py-1.5 text-xs font-medium rounded-lg transition-colors {{ !request('region') ? 'bg-gray-200 text-gray-700' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                        Predeterminado (6)
                    </a>
                    <button @click="showTallerSelector = true" class="ml-auto px-3 py-1.5 text-xs font-medium bg-white text-gray-700 rounded-lg hover:bg-gray-100 border border-gray-300">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                        </svg>
                        Personalizar Talleres
                    </button>
                </div>

                <!-- Date Navigation -->
                <div class="bg-white rounded-lg shadow-sm p-3 flex items-center justify-between">
                    <button onclick="window.location.href='?date={{ $selectedDate->copy()->subDay()->format('Y-m-d') }}'" class="p-2 hover:bg-gray-100 rounded">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    
                    <div class="flex items-center space-x-3">
                        <h3 class="text-lg font-semibold">{{ $selectedDate->locale('es')->isoFormat('MMMM YYYY') }}</h3>
                        <button onclick="window.location.href='?date={{ now()->format('Y-m-d') }}'" class="px-3 py-1 text-sm text-cyan-600 hover:bg-cyan-50 rounded">
                            Hoy
                        </button>
                    </div>

                    <button onclick="window.location.href='?date={{ $selectedDate->copy()->addDay()->format('Y-m-d') }}'" class="p-2 hover:bg-gray-100 rounded">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Calendar Grid -->
            <div class="bg-white rounded-lg shadow-lg overflow-auto" style="max-height: calc(100vh - 350px);">
                <!-- Talleres Header -->
                <div class="grid gap-px bg-gray-200 sticky top-0 z-20" style="grid-template-columns: 60px repeat({{ count($talleres) }}, minmax(120px, 1fr));">
                    <div class="bg-gray-50 p-2 text-center sticky left-0 z-30 bg-gray-50">
                        <span class="text-xs font-medium text-gray-500">Hora</span>
                    </div>
                    @foreach($talleres as $taller)
                        <div class="bg-gray-50 p-2 text-center">
                            <div class="text-xs font-bold text-gray-700">{{ $taller['code'] }}</div>
                            <div class="text-[10px] text-gray-500 truncate">{{ $taller['name'] }}</div>
                        </div>
                    @endforeach
                </div>

                <!-- Time Slots -->
                <div>
                    @foreach($timeSlots as $time)
                        <div class="grid gap-px bg-gray-200 border-t border-gray-200" style="grid-template-columns: 60px repeat({{ count($talleres) }}, minmax(120px, 1fr));">
                            <div class="bg-white p-1.5 text-xs font-medium text-gray-500 text-center flex items-center justify-center sticky left-0 z-10">
                                {{ $time }}
                            </div>
                            @foreach($talleres as $taller)
                                @php
                                    $tallerAppointments = $appointmentsByTaller[$taller['code']] ?? collect();
                                    // Filtrar citas que inician en esta hora (incluyendo :00 y :30)
                                    $slotAppointments = $tallerAppointments->filter(function($apt) use ($time) {
                                        $startHour = $apt->start_time->format('H');
                                        $slotHour = substr($time, 0, 2);
                                        return $startHour === $slotHour;
                                    });
                                @endphp
                                <div class="bg-white p-1 min-h-[70px] relative group cursor-pointer hover:bg-gray-50 flex flex-col gap-1 border-r border-gray-200" 
                                     @click="openNewAppointment('{{ $selectedDate->format('Y-m-d') }}', '{{ $time }}', '{{ $taller['code'] }}', '{{ $taller['name'] }}')">
                                    
                                    @foreach($slotAppointments as $appointment)
                                        <div class="p-1 rounded text-xs shadow-sm hover:shadow-lg transition-all cursor-pointer relative appointment-card"
                                             style="background-color: {{ $appointment->color }}20; border-left: 2px solid {{ $appointment->color }}"
                                             @click.stop="openEditModal({{ $appointment->id }})"
                                             @mouseenter="showTooltip = {{ $appointment->id }}"
                                             @mouseleave="showTooltip = null">
                                            <div class="font-semibold text-gray-800 truncate text-[10px]">{{ $appointment->client_name }}</div>
                                            <div class="text-gray-600 text-[9px]">{{ $appointment->start_time->format('H:i') }} - {{ $appointment->end_time->format('H:i') }}</div>
                                            <div class="text-gray-500 text-[9px] truncate">{{ $appointment->service_type }}</div>
                                            
                                            <!-- Tooltip -->
                                            <div x-show="showTooltip === {{ $appointment->id }}" 
                                                 class="absolute left-full ml-2 top-0 z-50 bg-white rounded-lg shadow-2xl p-3 w-64 border border-gray-200"
                                                 style="pointer-events: none;">
                                                <div class="text-xs space-y-1.5">
                                                    <div class="font-bold text-gray-900 text-sm border-b pb-1">{{ $appointment->client_name }}</div>
                                                    <div><span class="text-gray-500">Taller:</span> <span class="font-medium">{{ $appointment->taller_name }}</span></div>
                                                    <div><span class="text-gray-500">Servicio:</span> <span class="font-medium">{{ $appointment->service_type }}</span></div>
                                                    <div><span class="text-gray-500">Horario:</span> <span class="font-medium">{{ $appointment->start_time->format('H:i') }} - {{ $appointment->end_time->format('H:i') }}</span></div>
                                                    @if($appointment->client_phone)
                                                        <div><span class="text-gray-500">Teléfono:</span> <span class="font-medium">{{ $appointment->client_phone }}</span></div>
                                                    @endif
                                                    @if($appointment->client_email)
                                                        <div><span class="text-gray-500">Email:</span> <span class="font-medium text-[10px]">{{ $appointment->client_email }}</span></div>
                                                    @endif
                                                    <div class="pt-1">
                                                        <span class="inline-block px-2 py-0.5 text-[10px] rounded-full
                                                            @if($appointment->status === 'confirmed') bg-green-100 text-green-700
                                                            @elseif($appointment->status === 'pending') bg-yellow-100 text-yellow-700
                                                            @elseif($appointment->status === 'completed') bg-blue-100 text-blue-700
                                                            @else bg-red-100 text-red-700
                                                            @endif">
                                                            {{ ucfirst($appointment->status) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-4 gap-4 mt-6">
                <div class="bg-white rounded-lg shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Citas Hoy</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $appointments->count() }}</p>
                        </div>
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Confirmadas</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $appointments->where('status', 'confirmed')->count() }}</p>
                        </div>
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Pendientes</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $appointments->where('status', 'pending')->count() }}</p>
                        </div>
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Talleres Activos</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ count($talleres) }}</p>
                        </div>
                        <div class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Modal Nueva Cita -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-black opacity-50" @click="showModal = false"></div>
                
                <div class="relative bg-white rounded-xl shadow-2xl max-w-4xl w-full p-6 max-h-[90vh] overflow-y-auto">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold">Nueva Cita</h3>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div x-data="{ activeTab: 'detalles' }">
                        <!-- Tabs -->
                        <div class="flex border-b mb-4">
                            <button type="button" @click="activeTab = 'detalles'" 
                                    :class="activeTab === 'detalles' ? 'border-cyan-600 text-cyan-600' : 'border-transparent text-gray-500'"
                                    class="px-4 py-2 border-b-2 font-medium text-sm">
                                Detalles
                            </button>
                            <button type="button" @click="activeTab = 'vehiculo'" 
                                    :class="activeTab === 'vehiculo' ? 'border-cyan-600 text-cyan-600' : 'border-transparent text-gray-500'"
                                    class="px-4 py-2 border-b-2 font-medium text-sm">
                                Vehículo
                            </button>
                        </div>

                        <form action="{{ route('appointments.store') }}" method="POST" class="space-y-4">
                            @csrf
                        
                        <!-- Tab Detalles -->
                        <div x-show="activeTab === 'detalles'" class="space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cliente</label>
                                <input type="text" name="client_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                                <input type="text" name="client_phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="client_email" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Servicio</label>
                                <select name="service_type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                                    <option value="">Seleccionar</option>
                                    <option value="Mantenimiento">Mantenimiento</option>
                                    <option value="Reparación">Reparación</option>
                                    <option value="Revisión">Revisión</option>
                                    <option value="Diagnóstico">Diagnóstico</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Taller</label>
                                <select name="taller_code" required x-model="selectedTallerCode" @change="updateTallerName()" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                                    <option value="">Seleccionar</option>
                                    @foreach($allTalleres as $t)
                                        <option value="{{ $t['code'] }}" data-name="{{ $t['name'] }}">{{ $t['code'] }} - {{ $t['name'] }}</option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="taller_name" x-model="selectedTallerName">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
                                <input type="date" name="appointment_date" x-model="selectedDate" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Hora Inicio</label>
                                <input type="time" name="start_time" x-model="selectedTime" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Hora Fin</label>
                                <input type="time" name="end_time" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                            <div class="flex space-x-2">
                                @foreach(['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899'] as $index => $color)
                                    <input type="radio" name="color" value="{{ $color }}" id="color{{ $index }}" class="hidden" {{ $index === 0 ? 'checked' : '' }}>
                                    <label for="color{{ $index }}" class="w-8 h-8 rounded-lg cursor-pointer hover:scale-110 transition-transform" style="background-color: {{ $color }}"></label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notas</label>
                            <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent"></textarea>
                        </div>
                        </div>

                        <!-- Tab Vehículo -->
                        <div x-show="activeTab === 'vehiculo'" class="space-y-4">
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Placa *</label>
                                    <input type="text" name="placa" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
                                    <input type="text" name="marca" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Modelo</label>
                                    <input type="text" name="modelo" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Clase de Servicio</label>
                                    <select name="clase_servicio" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                                        <option value="">Seleccionar</option>
                                        <option value="Express">Express</option>
                                        <option value="Regular">Regular</option>
                                        <option value="Premium">Premium</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kilometraje</label>
                                    <input type="text" name="kilometraje" placeholder="Ej: 50000" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Servicio Detallado</label>
                                <textarea name="servicio_detallado" rows="2" placeholder="Describe el servicio requerido..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent"></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" name="primera_visita" value="1" class="w-4 h-4 text-cyan-600 rounded focus:ring-cyan-500">
                                    <span class="text-sm text-gray-700">Primera visita a taller</span>
                                </label>
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" name="mantenimiento_gratuito" value="1" class="w-4 h-4 text-cyan-600 rounded focus:ring-cyan-500">
                                    <span class="text-sm text-gray-700">Mantenimiento gratuito</span>
                                </label>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Observaciones</label>
                                <textarea name="observaciones" rows="2" placeholder="Observaciones adicionales..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent"></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Asesor de Preferencia</label>
                                <input type="text" name="asesor_preferencia" placeholder="Nombre del asesor" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cyan-500 focus:border-transparent">
                            </div>
                        </div>

                        <div class="flex space-x-3 pt-4 border-t">
                            <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-lg text-sm font-medium shadow-lg hover:shadow-xl">
                                Crear Cita
                            </button>
                            <button type="button" @click="showModal = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300">
                                Cancelar
                            </button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Selector de Talleres -->
        <div x-show="showTallerSelector" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-black opacity-50" @click="showTallerSelector = false"></div>
                
                <div class="relative bg-white rounded-xl shadow-2xl max-w-3xl w-full p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold">Seleccionar Talleres</h3>
                        <button @click="showTallerSelector = false" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form method="GET" action="{{ route('dashboard') }}">
                        <input type="hidden" name="date" value="{{ $selectedDate->format('Y-m-d') }}">
                        
                        <p class="text-sm text-gray-600 mb-4">Selecciona hasta 8 talleres para visualizar en el calendario:</p>
                        
                        <div class="grid grid-cols-2 gap-3 max-h-96 overflow-y-auto mb-4">
                            @foreach($allTalleres as $taller)
                                <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                    <input type="checkbox" name="talleres[]" value="{{ $taller['code'] }}" 
                                           {{ in_array($taller['code'], array_column($talleres, 'code')) ? 'checked' : '' }}
                                           class="w-4 h-4 text-cyan-600 rounded focus:ring-cyan-500">
                                    <div class="ml-3">
                                        <div class="text-sm font-semibold text-gray-900">{{ $taller['code'] }}</div>
                                        <div class="text-xs text-gray-500">{{ $taller['name'] }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <div class="flex space-x-3">
                            <button type="submit" class="flex-1 px-4 py-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white rounded-lg text-sm font-medium">
                                Aplicar Selección
                            </button>
                            <button type="button" @click="showTallerSelector = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function calendarApp() {
            return {
                showModal: false,
                showTallerSelector: false,
                showTooltip: null,
                selectedDate: '',
                selectedTime: '',
                selectedTallerCode: '',
                selectedTallerName: '',
                
                openNewAppointment(date, time, tallerCode, tallerName) {
                    this.selectedDate = date;
                    this.selectedTime = time;
                    this.selectedTallerCode = tallerCode;
                    this.selectedTallerName = tallerName;
                    this.showModal = true;
                },
                
                updateTallerName() {
                    const select = document.querySelector('select[name="taller_code"]');
                    const selectedOption = select.options[select.selectedIndex];
                    this.selectedTallerName = selectedOption.getAttribute('data-name') || '';
                },
                
                openEditModal(appointmentId) {
                    console.log('Edit appointment:', appointmentId);
                }
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>
