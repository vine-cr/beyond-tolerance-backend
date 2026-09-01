<?php

namespace App\DTOs;

class DeviationsDto
{
    public ?float $eiUm;
    public ?float $esUm;
    public string $letter;

    public static function fromArray($data)
    {
        $dto = new self();

        $dto->eiUm = $data['ei_um'];
        $dto->esUm = $data['es_um'];
        $dto->letter = $data['letter'];

        return $dto;
    }
}