<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CouplingController extends Controller
{
    public function show(Request $request)
    {
        $nominal = $request->query('nominal');
        $holeLetter = $request->query('holeLetter');
        $holeGrade = $request->query('holeGrade');
        $shaftLetter = $request->query('shaftLetter');
        $shaftGrade = $request->query('shaftGrade');

        if(!$nominal || !$holeLetter || !$holeGrade || !$shaftLetter || !$shaftGrade) {
            return response()->json([
                'error' => "Os parâmetros 'nominal', 'holeLetter', 'holeGrade', 'shaftLetter' e 'shaftGrade' são obrigatórios."
            ], 400);
        }

        if(!is_numeric($nominal) || (float) $nominal < 0) {
            return response()->json([
                'error' => "O parâmetro 'nominal' deve ser um número maior ou igual a zero."
            ], 400);
        }

        if(!preg_match('/^(?:[A-Z]|ZA|ZB|ZC)$/', $holeLetter) || !preg_match('/^(?:[a-z]|za|zb|zc)$/', $shaftLetter)) {
            return response()->json([
                'error' => "Os parâmetros 'holeLetter' devem conter uma ou duas letras maiúsculas, e 'shaftLetter' uma ou duas letras minúsculas."
            ], 400);
        }

        $couplingService = app()->make('App\Services\CouplingService');
        $result = $couplingService->Calculate(
            (float) $nominal,
            $holeLetter,
            $holeGrade,
            $shaftLetter,
            $shaftGrade
        );

        if(!$result) {
            return response()->json([
                'error' => "Não foi possível calcular o acoplamento com os parâmetros fornecidos."
            ], 400);
        }

        return response()->json($result);
    }
}
