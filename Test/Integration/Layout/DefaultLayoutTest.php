<?php declare(strict_types=1);

namespace Yireo\ExampleJsComponent\Test\Integration\Layout;

use Magento\Framework\App\ObjectManager;
use Magento\Framework\View\LayoutInterface;
use Magento\Framework\View\Result\PageFactory;
use PHPUnit\Framework\TestCase;
use Yireo\ExampleJsComponent\Block\Example;

/**
 * @magentoAppArea frontend
 */
class DefaultLayoutTest extends TestCase
{
    private const BLOCK_NAME = 'yireo.example-js-component';

    public function testBlockIsAddedToMainContainerWithLumaTemplate()
    {
        $layout = $this->getLayout(['default']);

        $block = $layout->getBlock(self::BLOCK_NAME);
        $this->assertInstanceOf(Example::class, $block, 'Block "' . self::BLOCK_NAME . '" not found');
        $this->assertSame('main', $layout->getParentName(self::BLOCK_NAME));
        $this->assertSame('Yireo_ExampleJsComponent::example.phtml', $block->getTemplate());
    }

    public function testBlockUsesHyvaTemplateWithHyvaHandle()
    {
        $layout = $this->getLayout(['default', 'hyva_default']);

        $block = $layout->getBlock(self::BLOCK_NAME);
        $this->assertInstanceOf(Example::class, $block, 'Block "' . self::BLOCK_NAME . '" not found');
        $this->assertSame('main', $layout->getParentName(self::BLOCK_NAME));
        $this->assertSame('Yireo_ExampleJsComponent::hyva/example.phtml', $block->getTemplate());
    }

    private function getLayout(array $handles): LayoutInterface
    {
        $page = ObjectManager::getInstance()->get(PageFactory::class)->create();
        $page->addHandle($handles);

        return $page->getLayout();
    }
}
