<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Model;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Kravchuk\MobileCoupon\Model\MobileRuleRepository;
use Magento\Framework\Api\Search\SearchCriteria;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\SalesRule\Api\Data\RuleExtensionInterface;
use Magento\SalesRule\Api\Data\RuleInterface;
use Magento\SalesRule\Api\RuleRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class MobileRuleRepositoryTest extends TestCase
{
    private MobileRuleRepository $model;
    private SearchCriteriaBuilder|MockObject $searchCriteriaBuilderMock;
    private RuleRepositoryInterface|MockObject $ruleRepositoryMock;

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
     * Tests that getList applies the correct filter and returns items.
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
     * Tests the private logic via addMobileOnly public method.
     */
    public function testAddMobileOnlySuccess(): void
    {
        $ruleId = 42;
        $ruleMock = $this->getMockBuilder(RuleInterface::class)
            ->addMethods(['getExtensionAttributes', 'setExtensionAttributes', 'getRuleId'])
            ->getMockForAbstractClass();

        $extensionAttributesMock = $this->getMockBuilder(RuleExtensionInterface::class)
            ->addMethods(['setOnMobile'])
            ->getMockForAbstractClass();

        $ruleMock->expects($this->once())->method('getRuleId')->willReturn($ruleId);
        $this->ruleRepositoryMock->expects($this->once())->method('getById')->with($ruleId)->willReturn($ruleMock);

        $ruleMock->expects($this->once())->method('getExtensionAttributes')->willReturn($extensionAttributesMock);
        $extensionAttributesMock->expects($this->once())->method('setOnMobile')->with(1);
        $ruleMock->expects($this->once())->method('setExtensionAttributes')->with($extensionAttributesMock);

        $this->ruleRepositoryMock->expects($this->once())
            ->method('save')
            ->with($ruleMock)
            ->willReturn($ruleMock);

        $this->assertSame($ruleMock, $this->model->addMobileOnly($ruleId));
    }

    /**
     * Tests that NoSuchEntityException is thrown if the rule doesn't have an ID.
     */
    public function testSetOnMobileThrowsExceptionWhenRuleNotFound(): void
    {
        $ruleId = 999;
        $ruleMock = $this->getMockBuilder(RuleInterface::class)
            ->addMethods(['getRuleId'])
            ->getMockForAbstractClass();

        $this->ruleRepositoryMock->expects($this->once())->method('getById')->with($ruleId)->willReturn($ruleMock);
        $ruleMock->expects($this->once())->method('getRuleId')->willReturn(null);

        $this->expectException(NoSuchEntityException::class);
        $this->expectExceptionMessage('Rule does not exist.');

        $this->model->removeMobileOnly($ruleId);
    }
}
