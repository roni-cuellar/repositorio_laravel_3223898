<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Psy\Completion\Source\SourceInterface;

class OperacionesController extends Controller
{
    public function sumar($num1,$num2){
        $operacion=$num1+$num2;
        return $operacion;
    }

    public function multiplicar($num1,$num2){
        $operacion= $num1*$num2;
        return $operacion;
    }

    public function cuadratica($a,$b,$c){

        $operacion = ($b * $b) - (4 * $a * $c);

        if ($operacion < 0) {
            return [
                'error' => 'No tiene solucion'
            ];
        }

        if ($operacion == 0) {
            $x = -$b / (2 * $a);
            return [
                'x' => $x
            ];
        }

        return [
            'x1' => (-$b + sqrt($operacion)) / (2 * $a),
            'x2' => (-$b - sqrt($operacion)) / (2 * $a)
        ];
    }
}
