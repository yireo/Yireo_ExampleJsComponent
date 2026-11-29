<?php declare(strict_types=1);

namespace Yireo\ExampleJsComponent\Test\Unit\Block;

use Magento\Framework\TestFramework\Unit\Helper\ObjectManager;
use Magento\Framework\View\Element\Template;
use PHPUnit\Framework\TestCase;
use Yireo\ExampleJsComponent\Block\Example;

class ExampleTest extends TestCase
{
    public function testGetMessageReturnsExpectedString(): void
    {
        $this->assertSame('Yes, the JS component is loaded!', $this->createBlock()->getMessage());
    }

    public function testIsTemplateBlock(): void
    {
        $this->assertInstanceOf(Template::class, $this->createBlock());
    }

    private function createBlock(): Example
    {
        return (new ObjectManager($this))->getObject(Example::class);
    }
}
