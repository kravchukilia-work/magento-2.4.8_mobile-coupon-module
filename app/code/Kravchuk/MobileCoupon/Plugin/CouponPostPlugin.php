<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Magento\Checkout\Controller\Cart\CouponPost;
use Magento\Checkout\Model\Session;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Escaper;
use Magento\Framework\Message\ManagerInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\CartInterface;
use Magento\SalesRule\Model\ResourceModel\Rule\Collection;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;

class CouponPostPlugin
{
    public function __construct(
        private readonly CartRepositoryInterface $cartRepository,
        private readonly CollectionFactory $ruleCollection,
        private readonly RequestInterface $request,
        private readonly StoreManagerInterface $storeManager,
        private readonly Session $checkoutSession,
        private readonly Escaper $escaper,
        private readonly ManagerInterface $messageManager,
    ) {}

    /**
     * @param CouponPost $subject
     *
     * @return void
     */
    public function beforeExecute(CouponPost $subject): void
    {
        $isRemove = $subject->getRequest()->getParam('remove') == 1;
        $couponCode = $isRemove ?
            '' :
            trim($subject->getRequest()->getParam('coupon_code', ''));

        $quote = $this->checkoutSession->getQuote();

        if ($isRemove) {
            $extensionAttributes = $quote->getExtensionAttributes();
            if ($extensionAttributes) {
                $extensionAttributes->setIsMobileCouponApplied(false);
                $quote->setExtensionAttributes($extensionAttributes);
                $this->cartRepository->save($quote);
            }
        }

        if (empty($couponCode)) {
            return;
        }

        $rule = current($this->getRuleByCoupon($quote, $couponCode)->getData());
        $isMobileRequest = $this->isMobileRequest();

        if ($rule[MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE] && !$isMobileRequest) {
            $this->messageManager->addErrorMessage(
                __(
                    'The coupon code "%1" can only be applied from the mobile application.',
                    $this->escaper->escapeHtml($couponCode)
                )
            );
            $subject->getRequest()->setParam('coupon_code', '');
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
