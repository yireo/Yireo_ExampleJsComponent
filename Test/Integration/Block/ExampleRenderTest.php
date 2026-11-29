<?php declare(strict_types=1);

namespace Yireo\ExampleJsComponent\Test\Integration\Block;

use Magento\Framework\App\ObjectManager;
use Magento\Framework\View\LayoutInterface;
use PHPUnit\Framework\TestCase;
use Yireo\ExampleJsComponent\Block\Example;
use Yireo\ExampleJsComponent\Test\Integration\Stub\ExampleWithSpecialCharacters;

/**
 * @magentoAppArea frontend
 */
class ExampleRenderTest extends TestCase
{
    private const LUMA_TEMPLATE = 'Yireo_ExampleJsComponent::example.phtml';
    private const HYVA_TEMPLATE = 'Yireo_ExampleJsComponent::hyva/example.phtml';
    private const MESSAGE = 'Yes, the JS component is loaded!';

    public function testLumaTemplateRendersMagentoInitScript()
    {
        $html = $this->render(Example::class, self::LUMA_TEMPLATE);

        $this->assertStringContainsString('<script type="text/x-magento-init">', $html);
        $this->assertSame(
            ['*' => ['Yireo_ExampleJsComponent/js/example' => ['message' => self::MESSAGE]]],
            $this->decodeScript($html)
        );
    }

    public function testLumaTemplateEscapesMessage()
    {
        $html = $this->render(ExampleWithSpecialCharacters::class, self::LUMA_TEMPLATE);

        $this->assertNoRawSpecialCharacters($html);
        $this->assertSame(
            ExampleWithSpecialCharacters::MESSAGE,
            $this->decodeScript($html)['*']['Yireo_ExampleJsComponent/js/example']['message']
        );
    }

    public function testHyvaTemplateRendersInlineConsoleLog()
    {
        $html = $this->render(Example::class, self::HYVA_TEMPLATE);

        $this->assertStringNotContainsString('x-magento-init', $html);
        $this->assertSame(self::MESSAGE, $this->decodeConsoleLog($html));
    }

    public function testHyvaTemplateEscapesMessage()
    {
        $html = $this->render(ExampleWithSpecialCharacters::class, self::HYVA_TEMPLATE);

        $this->assertNoRawSpecialCharacters($html);
        $this->assertSame(ExampleWithSpecialCharacters::MESSAGE, $this->decodeConsoleLog($html));
    }

    private function render(string $blockClass, string $template): string
    {
        $layout = ObjectManager::getInstance()->get(LayoutInterface::class);
        $block = $layout->createBlock($blockClass, '', ['data' => ['template' => $template]]);
        $this->assertInstanceOf(Example::class, $block);

        return (string)$block->toHtml();
    }

    private function assertNoRawSpecialCharacters(string $html): void
    {
        $this->assertSame(1, substr_count($html, '</script>'));
        $this->assertStringNotContainsString('<b>', $html);
        $this->assertStringContainsString('\u003C\/script\u003E\u003Cb\u003E\u0027\u0022\u0026', $html);
    }

    private function decodeScript(string $html): array
    {
        $this->assertSame(1, preg_match('#<script type="text/x-magento-init">(.*)</script>#s', $html, $matches));

        return json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);
    }

    private function decodeConsoleLog(string $html): string
    {
        $this->assertSame(1, preg_match('#console\.log\((.*)\);#s', $html, $matches));

        return json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);
    }
}
