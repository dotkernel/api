<?php

declare(strict_types=1);

namespace ApiTest\Unit\App\OpenApi;

use OpenApi\Annotations\OpenApi;
use OpenApi\Builder;
use OpenApi\Builder\Mode;
use OpenApi\Utils\SourceFinder;
use PHPUnit\Framework\TestCase;

use function array_map;
use function dirname;
use function is_array;

/**
 * Builds the document the same way as bin/generate-openapi.php.
 *
 * swagger-php 7 builds in hybrid mode by default, where Result::openApi() is null.
 * The script changes the classic OpenApi object, so the build must stay in classic mode.
 */
class OpenApiBuildTest extends TestCase
{
    public function testClassicBuildReturnsADocumentWithPaths(): void
    {
        $result = (new Builder())
            ->setMode(Mode::CLASSIC)
            ->addSource(new SourceFinder([dirname(__DIR__, 4) . '/src']))
            ->build();

        $openApi = $result->openApi();
        $this->assertInstanceOf(OpenApi::class, $openApi);
        $this->assertTrue(is_array($openApi->paths), 'The generated document has no paths.');

        $paths = array_map(static fn (object $pathItem): string => $pathItem->path, $openApi->paths);
        $this->assertContains('/admin', $paths);
        $this->assertContains('/user/account/avatar', $paths);
    }
}
