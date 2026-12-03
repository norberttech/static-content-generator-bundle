<?php

declare(strict_types=1);

namespace NorbertTech\Calendar\Tests\Functional\Content;

use FixtureProject\Kernel;
use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use NorbertTech\StaticContentGeneratorBundle\Content\Transformer\HttpKernelTransformer;
use NorbertTech\StaticContentGeneratorBundle\Content\Transformer\ResponseOnlyKernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Routing\RouterInterface;

final class HttpKernelTransformerTest extends KernelTestCase
{
    public function test_rendering_many_sources_in_one_kernel_gives_the_same_content_as_rendering_alone(): void
    {
        $transformer = self::transformer();

        $alone = $transformer->transform(new Source('index_html'))->content();

        $transformer->transform(new Source('api'));
        $transformer->transform(new Source('parametrized_route', ['param1' => 'a', 'param2' => 'b']));

        static::assertSame($alone, $transformer->transform(new Source('index_html'))->content());
    }

    public function test_rendering_with_scheme_and_host_of_router_request_context(): void
    {
        static::assertStringContainsString(
            'href="https://static-content-generator.wip/"',
            self::transformer()->transform(new Source('index_html'))->content(),
        );
    }

    public function test_browser_returns_response_without_building_crawler(): void
    {
        $browser = new ResponseOnlyKernelBrowser(self::bootKernel());

        $crawler = $browser->request('GET', '/index.html');

        static::assertCount(0, $crawler);
        static::assertSame(200, $browser->getResponse()->getStatusCode());
        static::assertStringContainsString('<html', (string) $browser->getResponse()->getContent());
    }

    protected static function getKernelClass(): string
    {
        return Kernel::class;
    }

    private static function transformer(): HttpKernelTransformer
    {
        $kernel = self::bootKernel();
        $router = self::getContainer()->get('router');

        static::assertInstanceOf(RouterInterface::class, $router);

        return new HttpKernelTransformer($kernel, $router);
    }
}
