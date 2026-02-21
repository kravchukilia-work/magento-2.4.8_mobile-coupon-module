<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Api\Data;

use Magento\SalesRule\Api\Data\RuleInterface;

interface MobileRuleInterface extends RuleInterface
{
    public const string MOBILE_APP_REQUEST_HEADER = 'X-Mobile-App';
    public const string MOBILE_APP_COUPON_ATTRIBUTE = 'on_mobile';
    public const string MOBILE_APP_QUOTE_ATTRIBUTE = 'is_mobile_coupon_applied';
}
