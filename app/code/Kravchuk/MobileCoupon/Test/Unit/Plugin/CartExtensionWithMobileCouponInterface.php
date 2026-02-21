<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Magento\Quote\Api\Data\CartExtensionInterface;

interface CartExtensionWithMobileCouponInterface extends CartExtensionInterface
{
    /**
     * @param bool $isMobileCouponApplied
     *
     * @return void
     */
    public function setIsMobileCouponApplied($isMobileCouponApplied): void;
}
