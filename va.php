<?php
namespace Pbo\Marketplace;

require_once ('./payment.php');

use Pbo\Marketplace\Payment;

class VirtualAccount extends payment{
    public function pay(){
        return "Bayar via VA";
    }
}
?>