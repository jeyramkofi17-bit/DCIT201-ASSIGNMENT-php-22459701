<?php

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';


// 1. Create one of each payment method
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];


// 2. Set the checkout amount
$amount = 200.00;

echo "<h2>Checkout Results</h2>";

$totalFees = 0;


// 3. Process each payment method
foreach ($payments as $payment) {

    echo "<pre>";

    echo checkout($payment, $amount);

    echo "</pre>";

    $totalFees += $payment->getFee($amount);
}


// 4. Display the total fees
echo "<h2>Total Payment Fees</h2>";

echo "GHS " . number_format($totalFees, 2);


// 5. Test invalid mobile money number
echo "<h2>Invalid Mobile Money Test</h2>";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "1234567890"
    );

} catch (InvalidArgumentException $e) {

    echo "Invalid phone number rejected: " . $e->getMessage();

}

?>