<?php

declare(strict_types=1);

namespace NorbertTech\Calendar\Tests\Unit\Content\OutputPathResolver;

use NorbertTech\StaticContentGeneratorBundle\Content\Content;
use NorbertTech\StaticContentGeneratorBundle\Content\OutputPathResolver\IndexHTML;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class IndexHTMLTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function paths(): iterable
    {
        yield 'trailing slash after json extension' => [
            '/api/flow.types.value.json/',
            '/output/api/flow.types.value.json/index.html',
        ];
        yield 'trailing slash after xml extension' => [
            '/api/flow.etl.adapter.xml/',
            '/output/api/flow.etl.adapter.xml/index.html',
        ];
        yield 'xml file' => ['/sitemap.xml', '/output/sitemap.xml'];
        yield 'json file' => ['/feed.json', '/output/feed.json'];
        yield 'folder with trailing slash' => ['/blog/post/', '/output/blog/post/index.html'];
        yield 'folder without trailing slash' => ['/blog/post', '/output/blog/post/index.html'];
        yield 'root' => ['/', '/output/index.html'];
    }

    #[DataProvider('paths')]
    public function test_resolves_output_path(string $path, string $expected): void
    {
        $resolver = new IndexHTML('/output');

        static::assertSame($expected, $resolver->resolve(new Content($path, '')));
    }
}
