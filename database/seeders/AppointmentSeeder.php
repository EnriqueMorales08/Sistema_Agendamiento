<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use Carbon\Carbon;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#06B6D4'];
        $services = ['Mantenimiento', 'Reparación', 'Revisión', 'Diagnóstico', 'Cambio de Aceite'];
        $statuses = ['pending', 'confirmed', 'completed'];
        
        $talleres = [
            ['code' => '0101', 'name' => 'PIURA LIVIANOS'],
            ['code' => '0102', 'name' => 'PIURA PESADOS'],
            ['code' => '0103', 'name' => 'TALARA'],
            ['code' => '0104', 'name' => 'PIURA P&P'],
            ['code' => '0105', 'name' => 'PIURA ACCESORIOS'],
            ['code' => '0106', 'name' => 'SULLANA'],
            ['code' => '0107', 'name' => 'PIURA MIRAFLORES'],
            ['code' => '0108', 'name' => 'PIURA FORD'],
            ['code' => '0109', 'name' => 'PIURA MOTOS'],
            ['code' => '0110', 'name' => 'TUMBES'],
            ['code' => '0111', 'name' => 'PIURA MULTIMARCAS'],
            ['code' => '0201', 'name' => 'CHICLAYO LIVIANOS'],
            ['code' => '0202', 'name' => 'CHICLAYO PESADOS'],
            ['code' => '0203', 'name' => 'CHICLAYO FORD'],
            ['code' => '0204', 'name' => 'CHICLAYO P&P'],
            ['code' => '0205', 'name' => 'CHICLAYO ACCESORIOS'],
            ['code' => '0206', 'name' => 'JAEN'],
            ['code' => '0207', 'name' => 'CHICLAYO MULTIMARCAS'],
            ['code' => '0208', 'name' => 'TARAPOTO'],
        ];
        
        $clients = [
            ['name' => 'Juan Pérez', 'email' => 'juan.perez@email.com', 'phone' => '555-0101'],
            ['name' => 'María García', 'email' => 'maria.garcia@email.com', 'phone' => '555-0102'],
            ['name' => 'Carlos López', 'email' => 'carlos.lopez@email.com', 'phone' => '555-0103'],
            ['name' => 'Ana Martínez', 'email' => 'ana.martinez@email.com', 'phone' => '555-0104'],
            ['name' => 'Pedro Sánchez', 'email' => 'pedro.sanchez@email.com', 'phone' => '555-0105'],
            ['name' => 'Laura Rodríguez', 'email' => 'laura.rodriguez@email.com', 'phone' => '555-0106'],
            ['name' => 'Miguel Torres', 'email' => 'miguel.torres@email.com', 'phone' => '555-0107'],
            ['name' => 'Sofia Ramírez', 'email' => 'sofia.ramirez@email.com', 'phone' => '555-0108'],
        ];

        // Crear citas para hoy y los próximos días
        $today = Carbon::now();

        for ($day = 0; $day < 7; $day++) {
            $currentDate = $today->copy()->addDays($day);
            
            // Crear citas para cada taller
            foreach ($talleres as $taller) {
                // Crear entre 3 y 6 citas por taller por día
                $appointmentsCount = rand(3, 6);
                
                for ($i = 0; $i < $appointmentsCount; $i++) {
                    $client = $clients[array_rand($clients)];
                    
                    // Hora de inicio (8:00 a 19:00)
                    $startHour = rand(8, 19);
                    // Minutos: 00 o 30 (para citas en punto o media hora)
                    $startMinute = rand(0, 1) * 30;
                    
                    // Duración: 30 minutos o 1 hora (mayormente 30 min)
                    $durationMinutes = (rand(1, 10) <= 7) ? 30 : 60; // 70% de 30 min, 30% de 1 hora
                    
                    $startTime = Carbon::createFromTime($startHour, $startMinute, 0);
                    $endTime = $startTime->copy()->addMinutes($durationMinutes);
                    
                    // Asegurar que no pase de las 20:00
                    if ($endTime->hour >= 20) {
                        continue;
                    }
                    
                    Appointment::create([
                        'client_name' => $client['name'],
                        'client_email' => $client['email'],
                        'client_phone' => $client['phone'],
                        'service_type' => $services[array_rand($services)],
                        'taller_code' => $taller['code'],
                        'taller_name' => $taller['name'],
                        'appointment_date' => $currentDate->format('Y-m-d'),
                        'start_time' => $startTime->format('H:i:s'),
                        'end_time' => $endTime->format('H:i:s'),
                        'status' => $statuses[array_rand($statuses)],
                        'notes' => 'Cita de ejemplo - ' . $taller['name'],
                        'color' => $colors[array_rand($colors)]
                    ]);
                }
            }
        }


        $this->command->info('✅ Se han creado citas de ejemplo para los talleres exitosamente!');
    }
}
