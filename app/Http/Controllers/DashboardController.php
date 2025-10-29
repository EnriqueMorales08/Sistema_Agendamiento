<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Appointment;
use App\Models\Taller;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Obtener la fecha seleccionada o usar la fecha actual
        $selectedDate = $request->input('date') 
            ? Carbon::parse($request->input('date'))
            : Carbon::now();
        
        // Obtener talleres seleccionados (por defecto los primeros 6 de Piura)
        $allTalleres = Taller::all();
        $defaultTalleres = ['0101', '0102', '0103', '0104', '0105', '0106'];
        $selectedTallerCodes = $request->input('talleres', $defaultTalleres);
        
        // Si se seleccionó una región, filtrar por ella
        if ($request->has('region')) {
            $region = $request->input('region');
            $selectedTallerCodes = array_column(
                array_filter($allTalleres, function($t) use ($region) {
                    return str_starts_with($t['code'], $region);
                }), 
                'code'
            );
        }
        
        $talleres = array_filter($allTalleres, function($taller) use ($selectedTallerCodes) {
            return in_array($taller['code'], $selectedTallerCodes);
        });
        $talleres = array_values($talleres);
        $selectedTalleres = array_column($talleres, 'code');
        
        // Generar franjas horarias de 8:00 a 20:00
        $timeSlots = [];
        for ($hour = 8; $hour <= 20; $hour++) {
            $timeSlots[] = sprintf('%02d:00', $hour);
        }
        
        // Obtener todas las citas del día seleccionado para los talleres
        $appointments = Appointment::whereDate('appointment_date', $selectedDate)
            ->whereIn('taller_code', $selectedTalleres)
            ->orderBy('start_time')
            ->get();
        
        // Organizar citas por taller y hora
        $appointmentsByTaller = [];
        foreach ($talleres as $taller) {
            $appointmentsByTaller[$taller['code']] = $appointments->filter(function ($apt) use ($taller) {
                return $apt->taller_code === $taller['code'];
            });
        }
        
        return view('dashboard.calendar', [
            'selectedDate' => $selectedDate,
            'timeSlots' => $timeSlots,
            'talleres' => $talleres,
            'allTalleres' => $allTalleres,
            'appointmentsByTaller' => $appointmentsByTaller,
            'appointments' => $appointments
        ]);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_email' => 'nullable|email',
            'client_phone' => 'nullable|string|max:20',
            'placa' => 'nullable|string|max:20',
            'marca' => 'nullable|string|max:100',
            'modelo' => 'nullable|string|max:100',
            'clase_servicio' => 'nullable|string',
            'servicio_detallado' => 'nullable|string',
            'primera_visita' => 'nullable|boolean',
            'mantenimiento_gratuito' => 'nullable|boolean',
            'kilometraje' => 'nullable|string|max:20',
            'observaciones' => 'nullable|string',
            'asesor_preferencia' => 'nullable|string|max:100',
            'service_type' => 'required|string',
            'taller_code' => 'required|string',
            'taller_name' => 'required|string',
            'appointment_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'notes' => 'nullable|string',
            'color' => 'nullable|string'
        ]);
        
        // Establecer status por defecto
        $validated['status'] = 'pending';
        
        // Convertir checkboxes a boolean
        $validated['primera_visita'] = $request->has('primera_visita');
        $validated['mantenimiento_gratuito'] = $request->has('mantenimiento_gratuito');
        
        Appointment::create($validated);
        
        return redirect()->route('dashboard')->with('success', 'Cita creada exitosamente');
    }
    
    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'client_email' => 'nullable|email',
            'client_phone' => 'nullable|string|max:20',
            'service_type' => 'required|string',
            'taller_code' => 'required|string',
            'taller_name' => 'required|string',
            'appointment_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
            'color' => 'nullable|string'
        ]);
        
        // Verificar disponibilidad (excluyendo la cita actual)
        if (!Appointment::isAvailable(
            $validated['appointment_date'],
            $validated['start_time'],
            $validated['end_time'],
            $appointment->id
        )) {
            return back()->with('error', 'El horario seleccionado no está disponible');
        }
        
        $appointment->update($validated);
        
        return back()->with('success', 'Cita actualizada exitosamente');
    }
    
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        
        return back()->with('success', 'Cita eliminada exitosamente');
    }
}
