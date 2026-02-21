<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Kravchuk\MobileCoupon\Plugin\QuoteRepositoryPlugin;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\CartExtensionFactory;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class QuoteRepositoryPluginTest extends TestCase
{
    private QuoteRepositoryPlugin $plugin;
    private CartExtensionFactory|MockObject $extensionFactoryMock;
    private CartRepositoryInterface|MockObject $subjectMock;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->extensionFactoryMock = $this->createPartialMock(CartExtensionFactory::class, ['create']);
        $this->subjectMock = $this->createMock(CartRepositoryInterface::class);

        $this->plugin = new QuoteRepositoryPlugin($this->extensionFactoryMock);
    }

    /**
     * @throws Exception
     */
    public function testAfterGetLoadsExtensionAttributes(): void
    {
        $quoteMock = $this->createMock(QuoteWithPersistenceMethodsInterface::class);
        $extensionMock = $this->createMock(CartExtensionWithMobilePersistenceInterface::class);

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
     * @throws Exception
     */
    public function testAfterGetCreatesExtensionAttributesIfNull(): void
    {
        $quoteMock = $this->createMock(QuoteWithPersistenceMethodsInterface::class);
        $extensionMock = $this->createMock(CartExtensionWithMobilePersistenceInterface::class);

        $quoteMock->method('getExtensionAttributes')->willReturn(null);
        $this->extensionFactoryMock->expects($this->once())
            ->method('create')
            ->willReturn($extensionMock);

        $result = $this->plugin->afterGet($this->subjectMock, $quoteMock);
        $this->assertSame($quoteMock, $result);
    }

    /**
     * @throws Exception
     */
    public function testBeforeSavePersistsDataToQuote(): void
    {
        $quoteMock = $this->createMock(QuoteWithPersistenceMethodsInterface::class);
        $extensionMock = $this->createMock(CartExtensionWithMobilePersistenceInterface::class);

        $quoteMock->method('getExtensionAttributes')->willReturn($extensionMock);
        $extensionMock->method('getIsMobileCouponApplied')->willReturn(true);

        $quoteMock->expects($this->once())
            ->method('setData')
            ->with(MobileRuleInterface::MOBILE_APP_QUOTE_ATTRIBUTE, true);

        $result = $this->plugin->beforeSave($this->subjectMock, $quoteMock);

        $this->assertIsArray($result);
        $this->assertSame($quoteMock, $result[0]);
    }
}
