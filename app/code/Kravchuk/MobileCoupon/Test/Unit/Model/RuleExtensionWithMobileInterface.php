<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Model;

use Magento\SalesRule\Api\Data\RuleExtensionInterface;

interface RuleExtensionWithMobileInterface extends RuleExtensionInterface
{
    public function setOnMobile(int $value);
}
