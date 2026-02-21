<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Model\Resolver\Cart;

use Kravchuk\MobileCoupon\Model\Resolver\Cart\IsMobileCouponApplied;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Quote\Api\Data\CartExtensionInterface;
use Magento\Quote\Api\Data\CartInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class IsMobileCouponAppliedTest extends TestCase
{
    private IsMobileCouponApplied $resolver;
    private Field|MockObject $fieldMock;
    private ResolveInfo|MockObject $infoMock;

    protected function setUp(): void
    {
        $this->fieldMock = $this->createMock(Field::class);
        $this->infoMock = $this->createMock(ResolveInfo::class);
        $this->resolver = new IsMobileCouponApplied();
    }

    /**
     * Test returns null if model is missing in value array
     */
    public function testResolveReturnsNullWhenModelIsMissing(): void
    {
        $this->assertNull(
            $this->resolver->resolve($this->fieldMock, null, $this->infoMock, [])
        );
    }

    /**
     * Test returns true when extension attribute is set to true/1
     */
    public function testResolveReturnsTrueWhenCouponApplied(): void
    {
        $quoteMock = $this->createMock(CartInterface::class);

        $extensionAttributesMock = $this->getMockBuilder(CartExtensionInterface::class)
            ->addMethods(['getIsMobileCouponApplied'])
            ->getMockForAbstractClass();

        $quoteMock->expects($this->once())
            ->method('getExtensionAttributes')
            ->willReturn($extensionAttributesMock);

        $extensionAttributesMock->expects($this->once())
            ->method('getIsMobileCouponApplied')
            ->willReturn(true);

        $value = ['model' => $quoteMock];

        $result = $this->resolver->resolve($this->fieldMock, null, $this->infoMock, $value);
        $this->assertTrue($result);
    }

    /**
     * Test returns false when extension attributes are null (safe navigation)
     */
    public function testResolveReturnsFalseWhenExtensionAttributesAreNull(): void
    {
        $quoteMock = $this->createMock(CartInterface::class);
        $quoteMock->expects($this->once())
            ->method('getExtensionAttributes')
            ->willReturn(null);

        $value = ['model' => $quoteMock];

        $result = $this->resolver->resolve($this->fieldMock, null, $this->infoMock, $value);
        $this->assertFalse($result);
    }

    /**
     * Test returns false when attribute specifically returns false
     */
    public function testResolveReturnsFalseWhenAttributeIsFalse(): void
    {
        $quoteMock = $this->createMock(CartInterface::class);
        $extensionAttributesMock = $this->getMockBuilder(CartExtensionInterface::class)
            ->addMethods(['getIsMobileCouponApplied'])
            ->getMockForAbstractClass();

        $quoteMock->method('getExtensionAttributes')->willReturn($extensionAttributesMock);
        $extensionAttributesMock->method('getIsMobileCouponApplied')->willReturn(false);

        $value = ['model' => $quoteMock];

        $result = $this->resolver->resolve($this->fieldMock, null, $this->infoMock, $value);
        $this->assertFalse($result);
    }
}
