<?php

function coinbase_invoice_checkout_amount(array $invoiceDetails): ?string
{
    // WHMCS computes balance after applying credits and payments.
    $balance = $invoiceDetails['balance'] ?? null;
    if (($invoiceDetails['result'] ?? null) !== 'success' || !is_numeric($balance)) {
        throw new RuntimeException('Unable to determine WHMCS invoice balance');
    }

    $balance = (float) $balance;
    if (!is_finite($balance)) {
        throw new RuntimeException('Invalid WHMCS invoice balance');
    }

    if ($balance <= 0) {
        return null;
    }

    $amount = number_format($balance, 2, '.', '');
    return $amount === '0.00' ? null : $amount;
}
