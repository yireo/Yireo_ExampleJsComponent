<?php declare(strict_types=1);

namespace Yireo\ExampleJsComponent\Test\Integration\Stub;

use Yireo\ExampleJsComponent\Block\Example;

class ExampleWithSpecialCharacters extends Example
{
    public const MESSAGE = '</script><b>\'"&';

    public function getMessage()
    {
        return self::MESSAGE;
    }
}
