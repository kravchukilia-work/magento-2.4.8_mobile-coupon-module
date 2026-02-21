<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Model\Resolver\Cart;

use Kravchuk\MobileCoupon\Model\Resolver\Cart\IsMobileCouponApplied;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Quote\Api\Data\CartInterface;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class IsMobileCouponAppliedTest extends TestCase
{
    private IsMobileCouponApplied $resolver;
    private Field|MockObject $fieldMock;
    private ResolveInfo|MockObject $infoMock;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->fieldMock = $this->createMock(Field::class);
        $this->infoMock = $this->createMock(ResolveInfo::class);
        $this->resolver = new IsMobileCouponApplied();
    }

    /**
     * @throws Exception
     * @throws \Exception
     */
    public function testResolveReturnsTrueWhenCouponApplied(): void
    {
        $quoteMock = $this->createMock(CartInterface::class);

        $extensionAttributesMock = $this->createMock(
            CartExtensionWithMobileAttributeInterface::class
        );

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
     * @throws Exception
     * @throws \Exception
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
}
