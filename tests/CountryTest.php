<?php
use App\Country;
use PHPUnit\Framework\TestCase;

final class CountryTest extends TestCase
{
    public function test_extracts_country_fields(): void
    {
        $response = [['page' => 1], [[
            'name' => 'Japan', 'capitalCity' => 'Tokyo',
            'region' => ['value' => 'East Asia & Pacific'],
            'incomeLevel' => ['value' => 'High income'], 'id' => 'JPN'
        ]]];
        $this->assertSame([
            'name' => 'Japan', 'capital' => 'Tokyo',
            'region' => 'East Asia & Pacific', 'income' => 'High income'
        ], Country::summarize($response));
    }

    public function test_missing_capital_has_fallback(): void
    {
        $result = Country::summarize([[], [['name' => 'Japan']]]);
        $this->assertSame('Missing', $result['capital']);
    }

    public function test_empty_result_is_rejected(): void
    {
        $this->expectException(UnexpectedValueException::class);
        Country::summarize([[], []]);
    }
}
