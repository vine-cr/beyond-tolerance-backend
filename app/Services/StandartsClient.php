<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use App\DTOs\ItValueDto;
use App\DTOs\DeviationsDto;

class StandartsClient 
{
    protected string $baseUrl;
    protected int $timeout = 5;

    public function __construct(?string $baseUrl = null)
    {
        $this->baseUrl = rtrim($baseUrl ?? config('services.standards.url'), '/');
    }

    protected function get(string $endpoint, array $query = []): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                            ->get($this->baseUrl . $endpoint, $query);

            if ($response->clientError() || $response->serverError()) {
                Log::debug('Api Standart retornou erro (trate como null)', [
                    'endpoint' => $endpoint,
                    'query'    => $query,
                    'status'   => $response->status(),
                    'body'     => $response->body()
                ]);
                return null;
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::warning('Contato com a Api Standaarst falhou (trate como null)', [
                'endpoint' => $endpoint,
                'query'    => $query,
                'exception'=> $e->getMessage()
            ]);
            return null;
        }
    }

    public function getItValue(float $nominal, string $grade): ?ItvalueDto
    {
        $data = $this->get(
            '/it-value',
            [
                'nominal' => $nominal,
                'grade'   => $grade,
            ]);

        return empty($data) ? null : ItValueDto::fromArray($data);
    }

    public function getHoleDeviation(float $nominal, string $letter, ?string $grade = null): ?DeviationsDto
    {
        $query = [
            'nominal' => $nominal,
            'letter'  => $letter,
        ];

        if($grade !== null){
            $query['grade'] = $grade;
        }

        $data = $this->get('/hole-deviation', $query);

        return empty($data) ? null : DeviationsDto::fromArray($data);
    }

    public function getShaftDeviation(float $nominal, string $letter, ?string $grade = null): ?DeviationsDto
    {
        $query = [
            'nominal' => $nominal,
            'letter'  => $letter,
        ];

        if($grade !== null){
            $query['grade'] = $grade;
        }

        $data = $this->get('/shaft-deviation', $query);

        return empty($data) ? null : DeviationsDto::fromArray($data);
    }
}