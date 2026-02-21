<?php
declare(strict_types=1);

namespace Kravchuk\MobileCoupon\Test\Unit\Plugin;

use Kravchuk\MobileCoupon\Api\Data\MobileRuleInterface;
use Kravchuk\MobileCoupon\Plugin\ToModelPlugin;
use Magento\SalesRule\Api\Data\RuleExtensionInterface;
use Magento\SalesRule\Model\Converter\ToModel;
use Magento\SalesRule\Model\Data\Rule as DataRule;
use Magento\SalesRule\Model\Rule;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ToModelPluginTest extends TestCase
{
    private ToModelPlugin $plugin;
    private ToModel|MockObject $subjectMock;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->subjectMock = $this->createMock(ToModel::class);
        $this->plugin = new ToModelPlugin();
    }

    /**
     * Test that extension attribute "on_mobile" is correctly mapped to model data.
     *
     * @throws Exception
     */
    public function testAfterToModelMapsExtensionAttributeToData(): void
    {
        $onMobileValue = 1;

        $ruleModelMock = $this->createMock(Rule::class);

        $dataModelMock = $this->getMockBuilder(DataRule::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getExtensionAttributes'])
            ->getMock();

        $extensionAttributesMock = $this->createMock(RuleExtensionWithMobileGetInterface::class);

        $dataModelMock->method('getExtensionAttributes')->willReturn($extensionAttributesMock);
        $extensionAttributesMock->method('getOnMobile')->willReturn($onMobileValue);

        $ruleModelMock->expects($this->once())
            ->method('setData')
            ->with(MobileRuleInterface::MOBILE_APP_COUPON_ATTRIBUTE, $onMobileValue)
            ->willReturnSelf();

        $result = $this->plugin->afterToModel(
            $this->subjectMock,
            $ruleModelMock,
            $dataModelMock
        );

        $this->assertSame($ruleModelMock, $result);
    }
}
