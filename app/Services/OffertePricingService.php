<?php

namespace App\Services;

use App\Models\Product;
use InvalidArgumentException;

class OffertePricingService
{
    /**
     * @param  array{beans_are_recurring: bool, payment_intervals: array<string, array{label: string, months: int, discount_percentage: int|float}>}  $settings
     */
    public function __construct(private readonly array $settings) {}

    /**
     * Calculate the offerte lines and totals in euros, with one-time and monthly amounts kept apart.
     *
     * @return array{
     *     payment_interval: string,
     *     months: int,
     *     lines: list<array{key: string, label: string, type: string, quantity: int, unit_price: float, amount: float}>,
     *     one_time_total: float,
     *     monthly_total: float,
     *     term_total: float
     * }
     */
    public function calculate(
        Product $machine,
        int $machineQuantity,
        Product $beans,
        int $kilograms,
        string $paymentInterval,
    ): array {
        $interval = $this->settings['payment_intervals'][$paymentInterval]
            ?? throw new InvalidArgumentException("Unknown payment interval [{$paymentInterval}].");

        $machineRate = $this->toCents($machine->price);
        $installationRate = $this->toCents($machine->installation_cost);
        $beansRate = $this->toCents($beans->price);

        $leaseAmount = (int) round($machineRate * $machineQuantity * (100 - $interval['discount_percentage']) / 100);

        $lines = [
            $this->line('lease', 'Lease '.$machine->name, 'monthly', $machineQuantity, $machineRate, $leaseAmount),
            $this->line('installation', 'Eenmalige installatie '.$machine->name, 'one_time', $machineQuantity, $installationRate, $installationRate * $machineQuantity),
            $this->line('beans', 'Koffiebonen '.$beans->name.' (per kg)', $this->settings['beans_are_recurring'] ? 'monthly' : 'one_time', $kilograms, $beansRate, $beansRate * $kilograms),
        ];

        $monthlyCents = $this->sumCents($lines, 'monthly');

        return [
            'payment_interval' => $paymentInterval,
            'months' => $interval['months'],
            'lines' => array_map(fn (array $line): array => [
                ...$line,
                'unit_price' => $line['unit_price'] / 100.0,
                'amount' => $line['amount'] / 100.0,
            ], $lines),
            'one_time_total' => $this->sumCents($lines, 'one_time') / 100.0,
            'monthly_total' => $monthlyCents / 100.0,
            'term_total' => $monthlyCents * $interval['months'] / 100.0,
        ];
    }

    /**
     * @return array{key: string, label: string, type: string, quantity: int, unit_price: int, amount: int}
     */
    private function line(string $key, string $label, string $type, int $quantity, int $unitPriceCents, int $amountCents): array
    {
        return [
            'key' => $key,
            'label' => $label,
            'type' => $type,
            'quantity' => $quantity,
            'unit_price' => $unitPriceCents,
            'amount' => $amountCents,
        ];
    }

    /**
     * @param  list<array{type: string, amount: int}>  $lines
     */
    private function sumCents(array $lines, string $type): int
    {
        return array_sum(array_column(array_filter($lines, fn (array $line): bool => $line['type'] === $type), 'amount'));
    }

    private function toCents(float|int|string|null $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }
}
