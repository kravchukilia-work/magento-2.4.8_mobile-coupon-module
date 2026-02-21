<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Model\Resolver\Cart;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Quote\Api\Data\CartInterface;

class IsMobileCouponApplied implements ResolverInterface
{
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null): ?bool
    {
        if (!isset($value['model'])) {
            return null;
        }

        /** @var CartInterface $quote */
        $quote = $value['model'];

        $extensionAttributes = $quote->getExtensionAttributes();

        return (bool)$extensionAttributes?->getIsMobileCouponApplied();
    }
}
