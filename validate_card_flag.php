<?php

function getCardFlag($cardNumber) {
    $cardNumber = preg_replace('/\D/', '', $cardNumber); // Remove caracteres não numéricos

    $patterns = [
        'Visa' => '/^4[0-9]{12}(?:[0-9]{3})?$/',
        'MasterCard' => '/^5[1-5][0-9]{14}$/',
        'American Express' => '/^3[47][0-9]{13}$/',
        'Diners Club' => '/^3(?:0[0-5]|[68][0-9])[0-9]{11}$/',
        'Discover' => '/^6(?:011|5[0-9]{2})[0-9]{12}$/',
        'JCB' => '/^(?:2131|1800|35\d{3})\d{11}$/',
        'EnRoute' => '/^2(?:014|149)[0-9]{11}$/',
        'Voyager' => '/^8699[0-9]{11}$/',
        'HiperCard' => '/^(606282|3841)[0-9]{10,}$/',
        'Aura' => '/^50[0-9]{14,17}$/'
    ];

    foreach ($patterns as $flag => $pattern) {
        if (preg_match($pattern, $cardNumber)) {
            return $flag;
        }
    }

    return 'Bandeira desconhecida';
}

if ($argc !== 2) {
    echo "Uso: php validate_card_flag.php <número_do_cartão>\n";
    exit(1);
}

$cardNumber = $argv[1];
$flag = getCardFlag($cardNumber);

echo "Bandeira do cartão: $flag\n";
