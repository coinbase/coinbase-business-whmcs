<?php

// Run with: php tests/invoice_balance_test.php
require_once __DIR__ . '/../modules/gateways/coinbase/invoice_balance.php';

$cases = [
    'unadjusted invoice' => [['total' => '1250.00', 'balance' => '1250.00'], '1250.00'],
    'credit applied' => [['total' => '1250.00', 'credit' => '50.25', 'balance' => '1199.75'], '1199.75'],
    'partial payment' => [['total' => '1250.00', 'credit' => '0.00', 'balance' => 950.5], '950.50'],
    'one cent due' => [['balance' => '0.01'], '0.01'],
    'paid in full' => [['total' => '1250.00', 'balance' => '0.00'], null],
    'overpaid' => [['balance' => '-0.01'], null],
    'rounds to zero' => [['balance' => '0.004'], null],
];

foreach ($cases as $name => [$invoice, $expected]) {
    $actual = coinbase_invoice_checkout_amount($invoice + ['result' => 'success']);
    if ($actual !== $expected) {
        throw new RuntimeException("$name: expected " . var_export($expected, true) . ', got ' . var_export($actual, true));
    }
}

$invalidCases = [
    'lookup failed' => ['result' => 'error', 'balance' => '25.00'],
    'balance missing' => ['result' => 'success', 'total' => '25.00'],
    'balance not numeric' => ['result' => 'success', 'balance' => 'invalid'],
    'balance not finite' => ['result' => 'success', 'balance' => '1e1000'],
];

foreach ($invalidCases as $name => $invoice) {
    try {
        coinbase_invoice_checkout_amount($invoice);
    } catch (RuntimeException $e) {
        continue;
    }
    throw new RuntimeException("$name: expected the balance to be rejected");
}

echo "Invoice balance tests passed.\n";
