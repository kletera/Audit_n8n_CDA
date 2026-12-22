<?php
// src/API/Action/SearchBooksAction.php
namespace App\API\Action;

use App\DTO\BookEnrichment;
use App\Service\BookEnrichmentService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

#[AsController]
final class SearchBooksAction
{
    public function __construct(
        private BookEnrichmentService $service,
    ) {}

    /** @return BookEnrichment[] */
    public function __invoke(Request $request): array
    {
        $title = $request->query->get('title');
        $author = $request->query->get('author');

        if (!$title && !$author) {
            throw new BadRequestHttpException(
                'Le titre ou l’auteur est obligatoire pour lancer la recherche.'
            );
        }

        return $this->service->search($title, $author);
    }
}