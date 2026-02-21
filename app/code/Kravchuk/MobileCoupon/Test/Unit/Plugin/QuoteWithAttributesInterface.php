<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Magento\Quote\Api\Data\CartExtensionInterface;
use Magento\Quote\Api\Data\CartInterface;

interface QuoteWithAttributesInterface extends CartInterface
{
    public function getExtensionAttributes();

    public function setExtensionAttributes(CartExtensionInterface $extensionAttributes);
}
