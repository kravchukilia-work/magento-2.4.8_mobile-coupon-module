<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Magento\Quote\Api\Data\CartExtensionInterface;

interface CartExtensionWithMobilePersistenceInterface extends CartExtensionInterface
{
    /**
     * @param bool $isApplied
     *
     * @return void
     */
    public function setIsMobileCouponApplied($isApplied): void;

    public function getIsMobileCouponApplied(): ?bool;
}
