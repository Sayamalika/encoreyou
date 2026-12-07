<?php

if (!function_exists('numberToRupiah')) {
    function numberToRupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}
