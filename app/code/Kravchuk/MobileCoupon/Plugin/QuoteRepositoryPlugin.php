<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\CartExtensionFactory;
use Magento\Quote\Api\Data\CartInterface;

class QuoteRepositoryPlugin
{
    public function __construct(
        private readonly CartExtensionFactory $extensionFactory
    ) {}

    public function afterGet(
        CartRepositoryInterface $subject,
        CartInterface $quote
    ): CartInterface
    {
        return $this->loadExtensionAttributes($quote);
    }

    public function afterGetActive(
        CartRepositoryInterface $subject,
        CartInterface $quote
    ): CartInterface
    {
        return $this->loadExtensionAttributes($quote);
    }

    private function loadExtensionAttributes(CartInterface $quote): CartInterface
    {
        $extensionAttributes = $quote->getExtensionAttributes();

        if (!$extensionAttributes) {
            $extensionAttributes = $this->extensionFactory->create();
        }

        $extensionAttributes->setIsMobileCouponApplied(
            (bool)$quote->getData(MobileRuleInterface::MOBILE_APP_QUOTE_ATTRIBUTE)
        );

        $quote->setExtensionAttributes($extensionAttributes);

        return $quote;
    }

    public function beforeSave(
        CartRepositoryInterface $subject,
        CartInterface $quote
    ): array
    {
        $extensionAttributes = $quote->getExtensionAttributes();

        if ($extensionAttributes && $extensionAttributes->getIsMobileCouponApplied() !== null) {
            $quote->setData(
                MobileRuleInterface::MOBILE_APP_QUOTE_ATTRIBUTE,
                $extensionAttributes->getIsMobileCouponApplied()
            );
        }

        return [$quote];
    }
}
