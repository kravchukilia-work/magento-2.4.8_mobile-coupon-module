<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Kravchuk\MobileCoupon\Plugin\CouponManagementPlugin;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Validation\ValidationException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\CouponManagementInterface;
use Magento\Quote\Api\Data\CartExtensionInterface;
use Magento\Quote\Api\Data\CartInterface;
use Magento\SalesRule\Model\ResourceModel\Rule\Collection;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class CouponManagementPluginTest extends TestCase
{
    private CouponManagementPlugin $plugin;
    private CartRepositoryInterface|MockObject $cartRepositoryMock;
    private CollectionFactory|MockObject $ruleCollectionFactoryMock;
    private RequestInterface|MockObject $requestMock;
    private StoreManagerInterface|MockObject $storeManagerMock;
    private CouponManagementInterface|MockObject $subjectMock;

    protected function setUp(): void
    {
        $this->cartRepositoryMock = $this->createMock(CartRepositoryInterface::class);
        $this->ruleCollectionFactoryMock = $this->getMockBuilder(CollectionFactory::class)
            ->disableOriginalConstructor()
            ->setMethods(['create'])
            ->getMock();
        $this->requestMock = $this->createMock(RequestInterface::class);
        $this->storeManagerMock = $this->createMock(StoreManagerInterface::class);
        $this->subjectMock = $this->createMock(CouponManagementInterface::class);

        $this->plugin = new CouponManagementPlugin(
            $this->cartRepositoryMock,
            $this->ruleCollectionFactoryMock,
            $this->requestMock,
            $this->storeManagerMock
        );
    }

    /**
     * Test beforeSet throws exception when coupon is mobile-only but request is not mobile.
     */
    public function testBeforeSetThrowsExceptionForNonMobileRequest(): void
    {
        $cartId = 123;
        $couponCode = 'MOBILE_SAVE_50';
        $quoteMock = $this->createMock(CartInterface::class);

        $this->cartRepositoryMock->expects($this->once())
            ->method('getActive')
            ->with($cartId)
            ->willReturn($quoteMock);

        $this->setupCollectionMock($quoteMock, $couponCode, [
            [MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE => 1]
        ]);

        $this->requestMock->expects($this->once())
            ->method('getHeader')
            ->with(MobileRuleInterface::MOBILE_APP_REQUEST_HEADER)
            ->willReturn(false);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('This coupon can only be applied from the mobile application.');

        $this->plugin->beforeSet($this->subjectMock, $cartId, $couponCode);
    }

    /**
     * Test beforeSet updates extension attributes on successful mobile request.
     */
    public function testBeforeSetSuccessOnMobileRequest(): void
    {
        $cartId = 123;
        $couponCode = 'MOBILE_SAVE_50';
        $quoteMock = $this->getMockBuilder(CartInterface::class)
            ->addMethods(['getExtensionAttributes', 'setExtensionAttributes'])
            ->getMockForAbstractClass();

        $extensionMock = $this->getMockBuilder(CartExtensionInterface::class)
            ->addMethods(['setIsMobileCouponApplied'])
            ->getMockForAbstractClass();

        $this->cartRepositoryMock->method('getActive')->willReturn($quoteMock);
        $this->setupCollectionMock($quoteMock, $couponCode, [
            [MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE => 1]
        ]);

        $this->requestMock->method('getHeader')->willReturn('true');

        $quoteMock->method('getExtensionAttributes')->willReturn($extensionMock);
        $extensionMock->expects($this->once())->method('setIsMobileCouponApplied')->with(true);
        $quoteMock->expects($this->once())->method('setExtensionAttributes')->with($extensionMock);

        $this->cartRepositoryMock->expects($this->once())->method('save')->with($quoteMock);

        $this->assertNull($this->plugin->beforeSet($this->subjectMock, $cartId, $couponCode));
    }

    /**
     * Helper to mock the fluent interface of the SalesRule Collection.
     */
    private function setupCollectionMock($quoteMock, $couponCode, array $data): void
    {
        $collectionMock = $this->createMock(Collection::class);
        $storeMock = $this->createMock(StoreInterface::class);

        $quoteMock->method('getStoreId')->willReturn(1);
        $quoteMock->method('getCustomerGroupId')->willReturn(1);
        $this->storeManagerMock->method('getStore')->willReturn($storeMock);
        $storeMock->method('getWebsiteId')->willReturn(1);

        $this->ruleCollectionFactoryMock->method('create')->willReturn($collectionMock);

        $collectionMock->expects($this->once())->method('setValidationFilter')->willReturnSelf();
        $collectionMock->expects($this->once())->method('addFieldToFilter')->with('code', $couponCode)->willReturnSelf();
        $collectionMock->expects($this->once())->method('load')->willReturnSelf();
        $collectionMock->expects($this->once())->method('getData')->willReturn($data);
    }

    /**
     * Test beforeRemove resets the mobile coupon flag.
     */
    public function testBeforeRemoveResetsFlag(): void
    {
        $cartId = 123;
        $quoteMock = $this->getMockBuilder(CartInterface::class)
            ->addMethods(['getExtensionAttributes', 'setExtensionAttributes'])
            ->getMockForAbstractClass();

        $extensionMock = $this->getMockBuilder(CartExtensionInterface::class)
            ->addMethods(['setIsMobileCouponApplied'])
            ->getMockForAbstractClass();

        $this->cartRepositoryMock->method('getActive')->with($cartId)->willReturn($quoteMock);
        $quoteMock->method('getExtensionAttributes')->willReturn($extensionMock);

        $extensionMock->expects($this->once())->method('setIsMobileCouponApplied')->with(false);
        $this->cartRepositoryMock->expects($this->once())->method('save')->with($quoteMock);

        $this->plugin->beforeRemove($this->subjectMock, $cartId);
    }
}
