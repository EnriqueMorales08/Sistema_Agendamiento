<?php

namespace App\Models;

class Taller
{
    public static function all()
    {
        return [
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
    }

    public static function find($code)
    {
        $talleres = self::all();
        foreach ($talleres as $taller) {
            if ($taller['code'] === $code) {
                return $taller;
            }
        }
        return null;
    }

    public static function getByRegion($region)
    {
        $talleres = self::all();
        return array_filter($talleres, function($taller) use ($region) {
            return str_starts_with($taller['code'], $region);
        });
    }
}
