<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

class virtualAccount extends payment {
    public function pay() {
        return "pembayaran via va";
    }
}
?>