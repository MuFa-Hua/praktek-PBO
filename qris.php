<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

class qris extends payment {
    public function pay() {
        return "pembayaran via qris";
    }
}
?>