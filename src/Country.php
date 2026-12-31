<?php
namespace App;

final class Country
{
    public static function summarize(array $response): array
    {
        $row = $response[1][0] ?? null;
        if (empty($row['name'])) {
            throw new \UnexpectedValueException('Missing country');
        }
        return [
            'name' => $row['name'],
            'capital' => ($row['capitalCity'] ?? '') ?: 'Unknown',
            'region' => $row['region']['value'] ?? 'Unknown',
            'income' => $row['incomeLevel']['value'] ?? 'Unknown',
        ];
    }
}
