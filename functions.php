
<?php

/**
 * Convert a number into Ringgit format
 */
function formatRinggit(float $amount): string
{
    return 'RM ' . number_format($amount, 2);
}

/**
 * Get workshop list
 */
function getWorkshops(): array
{
    return [
        [
            'code' => 'BKL01',
            'title' => 'Asas Git & GitHub',
            'hours' => 3,
            'fee' => 30.00
        ],
        [
            'code' => 'BKL02',
            'title' => 'PHP untuk Pemula',
            'hours' => 6,
            'fee' => 60.00
        ],
        [
            'code' => 'BKL03',
            'title' => 'Bootstrap Responsif',
            'hours' => 4,
            'fee' => 45.50
        ]
    ];
}

/**
 * Calculate total workshop fees
 */
function totalFee(array $workshops): float
{
    $total = 0;

    foreach ($workshops as $workshop) {
        $total += $workshop['fee'];
    }

    return $total;
}

?>
