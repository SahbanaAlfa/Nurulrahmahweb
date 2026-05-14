<?php
if (!function_exists('formatTanggalIndo')) {
    function formatTanggalIndo($date, $format = 'long')
    {
        if (empty($date)) {
            return '-';
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return $date;
        }

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $hari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        $day = date('d', $timestamp);
        $month = (int)date('m', $timestamp);
        $year = date('Y', $timestamp);
        $dayName = date('l', $timestamp);

        switch ($format) {
            case 'short':
                return $day . ' ' . substr($bulan[$month], 0, 3) . ' ' . $year;
            case 'day':
                return $hari[$dayName] . ', ' . $day . ' ' . $bulan[$month] . ' ' . $year;
            case 'long':
            default:
                return $day . ' ' . $bulan[$month] . ' ' . $year;
        }
    }
}
