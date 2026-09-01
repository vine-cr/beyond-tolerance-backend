<?php

namespace App\DTOs;

class ItValueDto
{
    public float $valueUm;
    public string $grade;

    public static function fromArray($data)
    {
        $dto = new self();

        $dto->valueUm = $data['value_um'];
        $dto->grade = $data['grade'];

        return $dto;
    }
}