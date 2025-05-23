<?php
if (!function_exists('convertToThaiDateTime1')) {
    function FullDate($timestamp)
    {
        // ตั้งค่าโซนเวลาไทย
        date_default_timezone_set('Asia/Bangkok');

        // รายการเดือนภาษาไทย
        $months = array(
            1 => "มกราคม",
            2 => "กุมภาพันธ์",
            3 => "มีนาคม",
            4 => "เมษายน",
            5 => "พฤษภาคม",
            6 => "มิถุนายน",
            7 => "กรกฎาคม",
            8 => "สิงหาคม",
            9 => "กันยายน",
            10 => "ตุลาคม",
            11 => "พฤศจิกายน",
            12 => "ธันวาคม"
        );

        // แปลง timestamp เป็นวันที่และเวลาในรูปแบบที่ต้องการ (ปี พ.ศ. เดือนไทย)
        $thaiDate = date('d', strtotime($timestamp)) . ' ' . $months[(int) date('n', strtotime($timestamp))] . '  '
            . (date('Y', strtotime($timestamp)) + 543);

        return $thaiDate;
    }

    function ShortDate($timestamp)
    {
        // ตั้งค่าโซนเวลาไทย
        date_default_timezone_set('Asia/Bangkok');

        // รายการเดือนภาษาไทย
        $months = array(
            1 => "ม.ค.",
            2 => "ก.พ.",
            3 => "มี.ค.",
            4 => "เม.ย.",
            5 => "พ.ค.",
            6 => "มิ.ย.",
            7 => "ก.ค.",
            8 => "ส.ค.",
            9 => "ก.ย.",
            10 => "ต.ค.",
            11 => "พ.ย.",
            12 => "ธ.ค."
        );

        // แปลง timestamp เป็นวันที่และเวลาในรูปแบบที่ต้องการ (ปี พ.ศ. เดือนไทย)
        $thaiDate = date('d', strtotime($timestamp)) . ' ' . $months[(int) date('n', strtotime($timestamp))] . '  '
            . (date('Y', strtotime($timestamp)) + 543);

        return $thaiDate;
    }
}
