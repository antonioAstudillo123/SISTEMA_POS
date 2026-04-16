<?php

declare(strict_types=1);

if (! function_exists('format_money')) {
    function format_money(float|int|string|null $amount): string
    {
        return number_format((float) ($amount ?? 0), 2, '.', ',');
    }
}
