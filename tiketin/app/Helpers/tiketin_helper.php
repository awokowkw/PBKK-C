<?php

use CodeIgniter\I18n\Time;

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return 'Rp' . number_format((float) $n, 0, ',', '.');
    }
}

if (! function_exists('tgl_indo')) {
    function tgl_indo(string $date, string $fmt = 'd MMM yyyy'): string
    {
        return Time::parse($date, null, 'id_ID')->toLocalizedString($fmt);
    }
}