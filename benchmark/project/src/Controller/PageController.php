<?php

declare(strict_types=1);

namespace BenchmarkProject\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use function crc32;
use function range;
use function sprintf;
use function str_repeat;

final class PageController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('index.html.twig', ['navigation' => $this->navigation()]);
    }

    #[Route('/page/{slug}/', name: 'page')]
    public function page(string $slug): Response
    {
        $weight = crc32($slug) % 100;
        $sections = [];

        foreach (range(1, 5 + ($weight > 94 ? 400 : $weight)) as $section) {
            $sections[] = [
                'title' => sprintf('%s section %d', $slug, $section),
                'paragraphs' => [
                    str_repeat('Lorem ipsum dolor sit amet. ', 20),
                    str_repeat('Consectetur adipiscing. ', 15),
                ],
            ];
        }

        return $this->render('page.html.twig', [
            'slug' => $slug,
            'sections' => $sections,
            'navigation' => $this->navigation(),
        ]);
    }

    /**
     * @return list<string>
     */
    private function navigation(): array
    {
        $navigation = [];

        foreach (range(1, 60) as $page) {
            $navigation[] = sprintf('page-%04d', $page);
        }

        return $navigation;
    }
}
