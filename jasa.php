<?php

namespace Pbo\Marketplace;

require_once('./propertyConstant.php');
require_once('./payment.php');

use Pbo\Marketplace\produk;
use Pbo\Marketplace\payment;

class jasa {

    use produk; 

       public function payment (payment $payment) {
         return $payment->pay();


    }
}
?>