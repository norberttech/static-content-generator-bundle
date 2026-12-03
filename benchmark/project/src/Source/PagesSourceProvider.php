<?php

declare(strict_types=1);

namespace BenchmarkProject\Source;

use NorbertTech\StaticContentGeneratorBundle\Content\Source;
use NorbertTech\StaticContentGeneratorBundle\Content\SourceProvider;

use function range;
use function sprintf;

final class PagesSourceProvider implements SourceProvider
{
    public function __construct(
        private readonly int $pages,
    ) {}

    public function all(): array
    {
        $sources = [];

        foreach (range(1, $this->pages) as $page) {
            $sources[] = new Source('page', ['slug' => sprintf('page-%04d', $page)]);
        }

        return $sources;
    }
}
