<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Magento\SalesRule\Api\Data\RuleExtensionInterface;

interface RuleExtensionWithMobileGetInterface extends RuleExtensionInterface
{
    public function getOnMobile(): int;
}
