<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Magento\Quote\Api\Data\CartExtensionInterface;
use Magento\Quote\Api\Data\CartInterface;

interface QuoteWithPersistenceMethodsInterface extends CartInterface
{
    public function getExtensionAttributes();

    public function setExtensionAttributes(CartExtensionInterface $extensionAttributes);

    public function getData($key = '', $index = null);

    public function setData($key, $value = null);
}
