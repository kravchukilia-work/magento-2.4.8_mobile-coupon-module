<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Model;

use Kravchuk\MobileCoupon\Api\MobileRuleRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\SalesRule\Api\Data\RuleInterface;
use Magento\SalesRule\Api\RuleRepositoryInterface;
use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Magento\Framework\Exception\NoSuchEntityException;

class MobileRuleRepository implements MobileRuleRepositoryInterface
{
    public function __construct(
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
        private readonly RuleRepositoryInterface $ruleRepository,
    ) {}

    public function getList(): array
    {
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter(MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE, 1)
            ->create();

        return $this->ruleRepository->getList($searchCriteria)->getItems();
    }

    public function addMobileOnly(int $ruleId): RuleInterface
    {
        $rule = $this->ruleRepository->getById($ruleId);

        if (!$rule->getRuleId()) {
            throw new NoSuchEntityException(__('Rule does not exist.'));
        }

        $extensionAttributes = $rule->getExtensionAttributes();
        $extensionAttributes->setData(MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE, 1);

        $rule->setExtensionAttributes($extensionAttributes);

        return $this->ruleRepository->save($rule);
    }

    public function removeMobileOnly(int $ruleId): RuleInterface
    {
        $rule = $this->ruleRepository->getById($ruleId);

        if (!$rule->getRuleId()) {
            throw new NoSuchEntityException(__('Rule does not exist.'));
        }

        $extensionAttributes = $rule->getExtensionAttributes();
        $extensionAttributes->setData(MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE, 0);

        $rule->setExtensionAttributes($extensionAttributes);

        return $this->ruleRepository->save($rule);
    }
}
