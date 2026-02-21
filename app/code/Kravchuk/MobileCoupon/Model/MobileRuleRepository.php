<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Model;

use Kravchuk\MobileCoupon\Api\MobileRuleRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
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

    /**
     * @inheritDoc
     */
    public function getList(): array
    {
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter(MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE, 1)
            ->create();

        return $this->ruleRepository->getList($searchCriteria)->getItems();
    }

    /**
     * @inheritDoc
     */
    public function addMobileOnly(int $ruleId): RuleInterface
    {
        return $this->setOnMobileExtensionAttribute(1, $ruleId);
    }

    /**
     * @inheritDoc
     */
    public function removeMobileOnly(int $ruleId): RuleInterface
    {
        return $this->setOnMobileExtensionAttribute(0, $ruleId);
    }

    /**
     * @throws NoSuchEntityException
     * @throws InputException
     * @throws LocalizedException
     */
    private function setOnMobileExtensionAttribute(int $value, int $ruleId): RuleInterface
    {
        $rule = $this->ruleRepository->getById($ruleId);

        if (!$rule->getRuleId()) {
            throw new NoSuchEntityException(__('Rule does not exist.'));
        }

        $extensionAttributes = $rule->getExtensionAttributes();
        if ($extensionAttributes) {
            $extensionAttributes->setOnMobile($value);

            $rule->setExtensionAttributes($extensionAttributes);
        }

        return $this->ruleRepository->save($rule);
    }
}
