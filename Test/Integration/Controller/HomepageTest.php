<?php declare(strict_types=1);

namespace Yireo\ExampleJsComponent\Test\Integration\Controller;

use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Response\Http as HttpResponse;
use Magento\Framework\App\ResponseInterface;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * @magentoAppArea frontend
 * @magentoAppIsolation enabled
 */
class HomepageTest extends TestCase
{
    public function testHomepageContainsJsComponent()
    {
        $objectManager = Bootstrap::getObjectManager();
        $request = $objectManager->get(RequestInterface::class);
        $this->assertInstanceOf(HttpRequest::class, $request);
        $request->setDispatched(false);
        $request->setRequestUri('/');

        Bootstrap::getInstance()->runApp();

        $response = $objectManager->get(ResponseInterface::class);
        $this->assertInstanceOf(HttpResponse::class, $response);
        $this->assertSame(200, $response->getHttpResponseCode());
        $body = (string)$response->getBody();
        $this->assertStringContainsString('"Yireo_ExampleJsComponent\/js\/example"', $body);
        $this->assertStringContainsString('Yes, the JS component is loaded!', $body);
    }
}
