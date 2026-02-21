<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Model;

use Magento\SalesRule\Api\Data\RuleExtensionInterface;
use Magento\SalesRule\Api\Data\RuleInterface;

interface RuleInterfaceWithExtension extends RuleInterface
{
    public function getExtensionAttributes();

    public function setExtensionAttributes(RuleExtensionInterface $extensionAttributes);

    public function getRuleId();
}
