<?php

namespace App\Services;

use App\Services\StandartsClient;

class CouplingService
{
    protected StandartsClient $client;

    public function __construct(StandartsClient $client)
    {
        $this->client = $client;
    }

    public function Calculate(
        float  $nominal,
        string $holeLetter,
        string $holeGrade,
        string $shaftLetter,
        string $shaftGrade
    ): ?array
    {
        $hole = $this->resolveSide($nominal, $holeLetter, $holeGrade, $isHole = true);
        $shaft = $this->resolveSide($nominal, $shaftLetter, $shaftGrade, $isHole = false);

        if(!$hole || !$shaft){
            return null;
        }

        return [
            'fitType'     => $this->calculateFitType($hole, $shaft),
            'basisSystem' => $this->calculateBasisSystem($holeLetter, $shaftLetter),
            'hole'        => $hole,
            'shaft'       => $shaft,
        ];
    }

    private function resolveSide(float $nominal, string $letter, string $grade, bool $isHole): ?array
    {
        $deviation = $isHole
        ? $this->client->getHoleDeviation($nominal, $letter, $grade)
        : $this->client->getShaftDeviation($nominal, $letter, $grade);

        $itValue = $this->client->getItValue($nominal, $grade);

        if(!$deviation || !$itValue){
            return null;
        }

        [$upper, $lower] = $this->calculateLimits($deviation, $itValue);

        return [
            'designation'          => $letter . $grade,
            'letter'               => $letter,
            'grade'                => $grade,
            'nominal'              => $nominal,
            'fundamentalDeviation' => $deviation->eiUm === null ? $deviation->esUm : $deviation->eiUm,
            'upperDeviation'       => $upper,
            'lowerDeviation'       => $lower,
            'maxLimit'             => $nominal + $upper,
            'minLimit'             => $nominal + $lower,
        ];
    }

    private function calculateLimits($deviation, $itValue)
    {
        if($deviation->eiUm === null){
            $upper = $deviation->esUm;
            $lower = $deviation->esUm - $itValue->valueUm;
        } else {
            $lower = $deviation->eiUm;
            $upper = $deviation->eiUm + $itValue->valueUm;
        }

        return [$upper, $lower];
    }

    private function calculateFitType($hole, $shaft): string
    {
        if($hole['minLimit'] > $shaft['maxLimit']){
            return 'Ajuste com folga';
        } elseif($shaft['minLimit'] > $hole['maxLimit']){
            return 'Ajuste com interferencia';
        } else {
            return 'Ajuste de transição';
        }
    }

    private function calculateBasisSystem($holeLetter, $shaftLetter): string
    {
        if($holeLetter === 'H'){
            return 'Sistema furo base';
        } elseif($shaftLetter === 'h'){
            return 'Sistema eixo base';
        } else {
            return 'Sistema misto';
        }
    }

}
