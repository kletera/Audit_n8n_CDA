<?php
namespace App\Service;

use App\DTO\BookEnrichment;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class BookEnrichmentService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $n8nWebhookUrl,
    ) {}

    /** @return BookEnrichment[] */
    public function search(string $title, ?string $author = null): array
    {
        $response = $this->httpClient->request('POST', $this->n8nWebhookUrl, [
            'json' => [
                'title' => $title,
                'author' => $author,
                'limit' => 10,
            ],
        ]);

        $data = $response->toArray();

        return array_map(
            fn(array $r) => new BookEnrichment(
                title: $r['title'],
                author: $r['author'] ?? null,
                resume: $r['resume'] ?? null,
                publishAt: $this->parseDate($r['publishAt'] ?? null),
                cover: $r['cover'] ?? null,
                ISBN: $r['ISBN'] ?? null,
                key: $r['key'] ?? null,
            ),
            $data['results'] ?? [],
        );
    }

    private function parseDate(?string $date): ?\DateTimeImmutable
    {
        if ($date === null || $date === '') {
            return null;
        }
        if (preg_match('/^\d{4}$/', $date)) {
            $date .= '-01-01';
        }
        return new \DateTimeImmutable($date);
    }
}