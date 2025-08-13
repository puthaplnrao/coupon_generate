<?php
// Get parameters
$count = isset($_GET['count']) ? (int)$_GET['count'] : 50000;
$length = isset($_GET['length']) ? (int)$_GET['length'] : 8;

function generateVoucher($length) {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $voucher = '';
    for ($i = 0; $i < $length; $i++) {
        $voucher .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $voucher;
}

function generateVouchers($count, $length) {
    $vouchers = [];
    while (count($vouchers) < $count) {
        $code = generateVoucher($length);
        if (!in_array($code, $vouchers)) {
            $vouchers[] = $code;
        }
    }
    return $vouchers;
}

$vouchers = generateVouchers($count, $length);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="vouchers.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['S.No', 'Voucher Code']);

foreach ($vouchers as $index => $code) {
    fputcsv($output, [$index + 1, $code]);
}

fclose($output);
exit;
?>

