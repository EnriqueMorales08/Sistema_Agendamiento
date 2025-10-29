<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'client_email',
        'client_phone',
        'placa',
        'marca',
        'modelo',
        'clase_servicio',
        'servicio_detallado',
        'primera_visita',
        'mantenimiento_gratuito',
        'kilometraje',
        'observaciones',
        'asesor_preferencia',
        'service_type',
        'taller_code',
        'taller_name',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'notes',
        'color'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    /**
     * Obtener citas por fecha
     */
    public static function getByDate($date)
    {
        return self::whereDate('appointment_date', $date)
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Obtener citas de la semana
     */
    public static function getWeekAppointments($startDate)
    {
        $endDate = Carbon::parse($startDate)->addDays(6);
        
        return self::whereBetween('appointment_date', [$startDate, $endDate])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Verificar disponibilidad
     */
    public static function isAvailable($date, $startTime, $endTime, $excludeId = null)
    {
        $query = self::where('appointment_date', $date)
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($q2) use ($startTime, $endTime) {
                      $q2->where('start_time', '<=', $startTime)
                         ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->count() === 0;
    }
}
