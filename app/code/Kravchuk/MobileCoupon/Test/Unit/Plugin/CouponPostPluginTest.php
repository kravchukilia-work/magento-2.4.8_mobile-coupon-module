<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Kravchuk\MobileCoupon\Plugin\CouponPostPlugin;
use Magento\Checkout\Controller\Cart\CouponPost;
use Magento\Checkout\Model\Session;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Escaper;
use Magento\Framework\Message\ManagerInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\CartExtensionInterface;
use Magento\Quote\Api\Data\CartInterface;
use Magento\SalesRule\Model\ResourceModel\Rule\Collection;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class CouponPostPluginTest extends TestCase
{
    private CouponPostPlugin $plugin;
    private CartRepositoryInterface|MockObject $cartRepositoryMock;
    private CollectionFactory|MockObject $ruleCollectionFactoryMock;
    private RequestInterface|MockObject $requestMock;
    private StoreManagerInterface|MockObject $storeManagerMock;
    private Session|MockObject $checkoutSessionMock;
    private Escaper|MockObject $escaperMock;
    private ManagerInterface|MockObject $messageManagerMock;
    private CouponPost|MockObject $subjectMock;
    private RequestInterface|MockObject $subjectRequestMock;

    protected function setUp(): void
    {
        $this->cartRepositoryMock = $this->createMock(CartRepositoryInterface::class);
        $this->ruleCollectionFactoryMock = $this->createPartialMock(CollectionFactory::class, ['create']);
        $this->requestMock = $this->createMock(RequestInterface::class);
        $this->storeManagerMock = $this->createMock(StoreManagerInterface::class);
        $this->checkoutSessionMock = $this->createMock(Session::class);
        $this->escaperMock = $this->createMock(Escaper::class);
        $this->messageManagerMock = $this->createMock(ManagerInterface::class);

        $this->subjectMock = $this->createMock(CouponPost::class);
        $this->subjectRequestMock = $this->createMock(RequestInterface::class);

        $this->subjectMock->method('getRequest')->willReturn($this->subjectRequestMock);

        $this->plugin = new CouponPostPlugin(
            $this->cartRepositoryMock,
            $this->ruleCollectionFactoryMock,
            $this->requestMock,
            $this->storeManagerMock,
            $this->checkoutSessionMock,
            $this->escaperMock,
            $this->messageManagerMock
        );
    }

    /**
     * Test removing a coupon resets the extension attribute flag
     */
    public function testBeforeExecuteResetsFlagOnRemove(): void
    {
        $this->subjectRequestMock->method('getParam')->willReturnMap([
            ['remove', null, 1]
        ]);

        $quoteMock = $this->getMockBuilder(CartInterface::class)
            ->addMethods(['getExtensionAttributes', 'setExtensionAttributes'])
            ->getMockForAbstractClass();
        $extensionMock = $this->getMockBuilder(CartExtensionInterface::class)
            ->addMethods(['setIsMobileCouponApplied'])
            ->getMockForAbstractClass();

        $this->checkoutSessionMock->method('getQuote')->willReturn($quoteMock);
        $quoteMock->method('getExtensionAttributes')->willReturn($extensionMock);

        $extensionMock->expects($this->once())->method('setIsMobileCouponApplied')->with(false);
        $quoteMock->expects($this->once())->method('setExtensionAttributes')->with($extensionMock);
        $this->cartRepositoryMock->expects($this->once())->method('save')->with($quoteMock);

        $this->plugin->beforeExecute($this->subjectMock);
    }

    /**
     * Test validation failure: Rule is mobile-only, but request is web.
     * Ensure error message is added and coupon_code is cleared.
     */
    public function testBeforeExecuteBlocksMobileCouponOnWeb(): void
    {
        $couponCode = 'MOBILE50';
        $this->subjectRequestMock->method('getParam')->willReturnMap([
            ['remove', null, 0],
            ['coupon_code', '', $couponCode]
        ]);

        $quoteMock = $this->createMock(CartInterface::class);
        $this->checkoutSessionMock->method('getQuote')->willReturn($quoteMock);

        $this->setupCollectionMock($quoteMock, $couponCode, [
            [MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE => 1]
        ]);

        $this->requestMock->method('getHeader')->willReturn(null);

        $this->escaperMock->method('escapeHtml')->willReturn($couponCode);

        $this->messageManagerMock->expects($this->once())->method('addErrorMessage');
        $this->subjectRequestMock->expects($this->once())
            ->method('setParam')
            ->with('coupon_code', '');

        $this->plugin->beforeExecute($this->subjectMock);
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

        $collectionMock->method('setValidationFilter')->willReturnSelf();
        $collectionMock->method('addFieldToFilter')->willReturnSelf();
        $collectionMock->method('load')->willReturnSelf();
        $collectionMock->method('getData')->willReturn($data);
    }
}
