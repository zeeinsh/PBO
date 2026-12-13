<?php

namespace Pbo\Marketplace;

require_once('./propertyConstant.php');
require_once('./payment.php');

use Pbo\Marketplace\Produk;
use Pbo\Marketplace\Payment;

class Jasa {
    use Produk;
    public function payment (Payment $payment) {
        return $payment->pay();
    }
}
?>