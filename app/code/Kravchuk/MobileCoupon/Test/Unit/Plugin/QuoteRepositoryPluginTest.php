<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Kravchuk\MobileCoupon\Plugin\QuoteRepositoryPlugin;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\CartExtensionFactory;
use Magento\Quote\Api\Data\CartExtensionInterface;
use Magento\Quote\Api\Data\CartInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class QuoteRepositoryPluginTest extends TestCase
{
    private QuoteRepositoryPlugin $plugin;
    private CartExtensionFactory|MockObject $extensionFactoryMock;
    private CartRepositoryInterface|MockObject $subjectMock;

    protected function setUp(): void
    {
        $this->extensionFactoryMock = $this->getMockBuilder(CartExtensionFactory::class)
            ->disableOriginalConstructor()
            ->setMethods(['create'])
            ->getMock();
        $this->subjectMock = $this->createMock(CartRepositoryInterface::class);

        $this->plugin = new QuoteRepositoryPlugin($this->extensionFactoryMock);
    }

    /**
     * Test that extension attributes are loaded from the quote data.
     * Covers afterGet and afterGetActive via the private loadExtensionAttributes method.
     */
    public function testAfterGetLoadsExtensionAttributes(): void
    {
        $quoteMock = $this->getMockBuilder(CartInterface::class)
            ->addMethods(['getExtensionAttributes', 'setExtensionAttributes', 'getData'])
            ->getMockForAbstractClass();

        $extensionMock = $this->getMockBuilder(CartExtensionInterface::class)
            ->addMethods(['setIsMobileCouponApplied'])
            ->getMockForAbstractClass();

        // Simulate existing extension attributes
        $quoteMock->method('getExtensionAttributes')->willReturn($extensionMock);
        $quoteMock->method('getData')
            ->with(MobileRuleInterface::MOBILE_APP_QUOTE_ATTRIBUTE)
            ->willReturn(1);

        $extensionMock->expects($this->once())
            ->method('setIsMobileCouponApplied')
            ->with(true);

        $quoteMock->expects($this->once())
            ->method('setExtensionAttributes')
            ->with($extensionMock);

        $result = $this->plugin->afterGet($this->subjectMock, $quoteMock);
        $this->assertSame($quoteMock, $result);
    }

    /**
     * Test that extension attributes are created if they don't exist.
     */
    public function testAfterGetCreatesExtensionAttributesIfNull(): void
    {
        $quoteMock = $this->getMockBuilder(CartInterface::class)
            ->addMethods(['getExtensionAttributes', 'setExtensionAttributes', 'getData'])
            ->getMockForAbstractClass();

        $extensionMock = $this->getMockBuilder(CartExtensionInterface::class)
            ->addMethods(['setIsMobileCouponApplied'])
            ->getMockForAbstractClass();

        $quoteMock->method('getExtensionAttributes')->willReturn(null);
        $this->extensionFactoryMock->expects($this->once())
            ->method('create')
            ->willReturn($extensionMock);

        $result = $this->plugin->afterGet($this->subjectMock, $quoteMock);
        $this->assertSame($quoteMock, $result);
    }

    /**
     * Test that beforeSave correctly maps extension attribute value back to the quote data.
     */
    public function testBeforeSavePersistsDataToQuote(): void
    {
        $quoteMock = $this->getMockBuilder(CartInterface::class)
            ->addMethods(['getExtensionAttributes', 'setData'])
            ->getMockForAbstractClass();

        $extensionMock = $this->getMockBuilder(CartExtensionInterface::class)
            ->addMethods(['getIsMobileCouponApplied'])
            ->getMockForAbstractClass();

        $quoteMock->method('getExtensionAttributes')->willReturn($extensionMock);
        $extensionMock->method('getIsMobileCouponApplied')->willReturn(true);

        // Ensure data is set on the quote model for DB persistence
        $quoteMock->expects($this->once())
            ->method('setData')
            ->with(MobileRuleInterface::MOBILE_APP_QUOTE_ATTRIBUTE, true);

        $result = $this->plugin->beforeSave($this->subjectMock, $quoteMock);

        $this->assertIsArray($result);
        $this->assertSame($quoteMock, $result[0]);
    }
}
