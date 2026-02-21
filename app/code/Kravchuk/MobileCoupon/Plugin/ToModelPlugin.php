<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Magento\SalesRule\Model\Converter\ToModel;
use Magento\SalesRule\Model\Data\Rule as DataRule;
use Magento\SalesRule\Model\Rule;

class ToModelPlugin
{
    public function afterToModel(ToModel $subject, Rule $result, DataRule $dataModel): Rule
    {
        $result->setData(
            MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE,
            $dataModel->getExtensionAttributes()->getOnMobile()
        );

        return $result;
    }
}
