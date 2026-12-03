<?php

declare(strict_types=1);

namespace NorbertTech\StaticContentGeneratorBundle\Content\Transformer;

use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpKernel\HttpKernelBrowser;

final class ResponseOnlyKernelBrowser extends HttpKernelBrowser
{
    protected function createCrawlerFromContent(string $uri, string $content, string $type): Crawler
    {
        return new Crawler(null, $uri);
    }
}
