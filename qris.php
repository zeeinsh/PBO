<?php
namespace Pbo\Marketplace;

require_once ('./payment.php');

use Pbo\Marketplace\Payment;

class Qris extends Payment{
    public function pay(){
        return "Bayar via Qris";
    }
}
?>