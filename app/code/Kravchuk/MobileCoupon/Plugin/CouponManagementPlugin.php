<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Validation\ValidationException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\CouponManagementInterface;
use Magento\Quote\Api\Data\CartInterface;
use Magento\SalesRule\Model\ResourceModel\Rule\Collection;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;

class CouponManagementPlugin
{
    public function __construct(
        private readonly CartRepositoryInterface $cartRepository,
        private readonly CollectionFactory $ruleCollection,
        private readonly RequestInterface $request,
        private readonly StoreManagerInterface $storeManager,
    ) {}

    public function beforeSet(
        CouponManagementInterface $subject,
        $cartId,
        $couponCode
    ): null
    {
        $quote = $this->cartRepository->getActive($cartId);

        $rule = current($this->getRuleByCoupon($quote, $couponCode)->getData());

        if ($rule[MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE]) {
            $isMobileRequest = $this->isMobileRequest();

            if (!$isMobileRequest) {
                throw new ValidationException(
                    __('This coupon can only be applied from the mobile application.')
                );
            }

            $extensionAttributes = $quote->getExtensionAttributes();
            if ($extensionAttributes) {
                $extensionAttributes->setIsMobileCouponApplied(true);
                $quote->setExtensionAttributes($extensionAttributes);
                $this->cartRepository->save($quote);
            }
        }

        return null;
    }

    public function beforeRemove(
        CouponManagementInterface $subject,
        $cartId
    ): void
    {
        $quote = $this->cartRepository->getActive($cartId);

        $extensionAttributes = $quote->getExtensionAttributes();
        if ($extensionAttributes) {
            $extensionAttributes->setIsMobileCouponApplied(false);
            $quote->setExtensionAttributes($extensionAttributes);
            $this->cartRepository->save($quote);
        }
    }

    private function getRuleByCoupon(CartInterface $quote, string $couponCode): Collection
    {
        return $this->ruleCollection->create()
            ->setValidationFilter(
                $this->storeManager->getStore($quote->getStoreId())->getWebsiteId(),
                $quote->getCustomerGroupId(),
                $couponCode,
            )
            ->addFieldToFilter('code', $couponCode)
            ->load();
    }

    private function isMobileRequest(): bool
    {
        return (bool)$this->request->getHeader(MobileRuleInterface::MOBILE_APP_REQUEST_HEADER);
    }
}
