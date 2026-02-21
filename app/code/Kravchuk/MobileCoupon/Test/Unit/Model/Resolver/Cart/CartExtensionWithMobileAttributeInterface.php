<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Model\Resolver\Cart;

use Magento\Quote\Api\Data\CartExtensionInterface;

interface CartExtensionWithMobileAttributeInterface extends CartExtensionInterface
{
    public function getIsMobileCouponApplied(): bool;
}
