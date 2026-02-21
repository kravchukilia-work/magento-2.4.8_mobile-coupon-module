<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Model;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Kravchuk\MobileCoupon\Model\MobileRuleRepository;
use Magento\Framework\Api\Search\SearchCriteria;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\SalesRule\Api\Data\RuleExtensionInterface;
use Magento\SalesRule\Api\Data\RuleInterface;
use Magento\SalesRule\Api\RuleRepositoryInterface;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class MobileRuleRepositoryTest extends TestCase
{
    private MobileRuleRepository $model;
    private SearchCriteriaBuilder|MockObject $searchCriteriaBuilderMock;
    private RuleRepositoryInterface|MockObject $ruleRepositoryMock;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->searchCriteriaBuilderMock = $this->createMock(SearchCriteriaBuilder::class);
        $this->ruleRepositoryMock = $this->createMock(RuleRepositoryInterface::class);

        $this->model = new MobileRuleRepository(
            $this->searchCriteriaBuilderMock,
            $this->ruleRepositoryMock
        );
    }

    /**
     * @throws LocalizedException
     * @throws Exception
     */
    public function testGetList(): void
    {
        $searchCriteriaMock = $this->createMock(SearchCriteria::class);
        $searchResultsMock = $this->createMock(SearchResultsInterface::class);
        $ruleMock = $this->createMock(RuleInterface::class);

        $this->searchCriteriaBuilderMock->expects($this->once())
            ->method('addFilter')
            ->with(MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE, 1)
            ->willReturnSelf();

        $this->searchCriteriaBuilderMock->expects($this->once())
            ->method('create')
            ->willReturn($searchCriteriaMock);

        $this->ruleRepositoryMock->expects($this->once())
            ->method('getList')
            ->with($searchCriteriaMock)
            ->willReturn($searchResultsMock);

        $searchResultsMock->expects($this->once())
            ->method('getItems')
            ->willReturn([$ruleMock]);

        $this->assertEquals([$ruleMock], $this->model->getList());
    }

    /**
     * @throws NoSuchEntityException
     * @throws Exception
     * @throws InputException
     * @throws LocalizedException
     */
    public function testAddMobileOnlySuccess(): void
    {
        $ruleId = 42;
        $ruleMock = $this->createMock(RuleInterfaceWithExtension::class);
        $extensionAttributesMock = $this->createMock(RuleExtensionWithMobileInterface::class);

        $ruleMock->expects($this->once())->method('getRuleId')->willReturn($ruleId);
        $this->ruleRepositoryMock->expects($this->once())
            ->method('getById')
            ->with($ruleId)
            ->willReturn($ruleMock);

        $ruleMock->expects($this->once())
            ->method('getExtensionAttributes')
            ->willReturn($extensionAttributesMock);

        $extensionAttributesMock->expects($this->once())
            ->method('setOnMobile')
            ->with(1);

        $ruleMock->expects($this->once())
            ->method('setExtensionAttributes')
            ->with($extensionAttributesMock);

        $this->ruleRepositoryMock->expects($this->once())
            ->method('save')
            ->with($ruleMock)
            ->willReturn($ruleMock);

        $this->assertSame($ruleMock, $this->model->addMobileOnly($ruleId));
    }

    /**
     * @throws LocalizedException
     * @throws InputException
     * @throws Exception
     */
    public function testSetOnMobileThrowsExceptionWhenRuleNotFound(): void
    {
        $ruleId = 999;
        $ruleMock = $this->createMock(RuleInterfaceWithExtension::class);

        $this->ruleRepositoryMock->expects($this->once())
            ->method('getById')
            ->with($ruleId)
            ->willReturn($ruleMock);

        $ruleMock->expects($this->once())
            ->method('getRuleId')
            ->willReturn(null);

        $this->expectException(NoSuchEntityException::class);
        $this->expectExceptionMessage('Rule does not exist.');

        $this->model->removeMobileOnly($ruleId);
    }
}
