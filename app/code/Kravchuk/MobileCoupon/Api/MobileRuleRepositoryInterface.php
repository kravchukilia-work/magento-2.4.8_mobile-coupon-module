<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Api;

/**
 * Mobile Coupon management interface
 *
 * @api
 */
interface MobileRuleRepositoryInterface
{
    /**
     * Retrieve mobile-only sales rules
     *
     * @return \Magento\SalesRule\Api\Data\RuleInterface[]
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(): array;

    /**
     * Mark rule as mobile-only
     *
     * @param int $ruleId
     * @return \Magento\SalesRule\Api\Data\RuleInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\InputException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function addMobileOnly(int $ruleId): \Magento\SalesRule\Api\Data\RuleInterface;

    /**
     * Remove mobile-only flag
     *
     * @param int $ruleId
     *
     * @return \Magento\SalesRule\Api\Data\RuleInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\InputException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function removeMobileOnly(int $ruleId): \Magento\SalesRule\Api\Data\RuleInterface;
}
