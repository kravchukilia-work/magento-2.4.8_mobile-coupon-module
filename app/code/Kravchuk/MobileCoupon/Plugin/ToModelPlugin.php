<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Magento\SalesRule\Model\Converter\ToModel;
use Magento\SalesRule\Model\Data\Rule;

class ToModelPlugin
{
    /**
     * @param ToModel $subject
     * @param \Magento\SalesRule\Model\Rule $result
     * @param Rule $dataModel
     *
     * @return \Magento\SalesRule\Model\Rule
     */
    public function afterToModel(ToModel $subject, \Magento\SalesRule\Model\Rule $result, Rule $dataModel): \Magento\SalesRule\Model\Rule
    {
        $result->setData(
            MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE,
            $dataModel->getExtensionAttributes()->__toArray()[MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE]
        );

        return $result;
    }
}
