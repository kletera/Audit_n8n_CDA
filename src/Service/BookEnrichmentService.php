<?php
namespace App\Service;

use App\DTO\BookEnrichment;
use App\Entity\Book;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class BookEnrichmentService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private EntityManagerInterface $entityManager,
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

    /** @return array<string, bool> champ => nécessite confirmation */
    public function analyzeConflicts(Book $book, BookEnrichment $proposal): array
    {
        $conflicts = [];
        $fields = ['title', 'author', 'resume', 'publishAt', 'cover', 'ISBN'];

        foreach ($fields as $field) {
            $getter = 'get' . ucfirst($field);
            $current = $book->{$getter}();
            $proposed = $proposal->{$field};

            if ($proposed === null) {
                $conflicts[$field] = false;
                continue;
            }

            if ($current === null || $current === '') {
                $conflicts[$field] = false;
                continue;
            }

            if ($field === 'publishAt') {
                $conflicts[$field] = $current != $proposed;
            } else {
                $conflicts[$field] = $current !== $proposed;
            }
        }

        return $conflicts;
    }

    public function apply(Book $book, BookEnrichment $proposal, bool $force = false): Book
    {
        $conflicts = $this->analyzeConflicts($book, $proposal);
        $fields = ['title', 'author', 'resume', 'publishAt', 'cover', 'ISBN'];

        foreach ($fields as $field) {
            $proposed = $proposal->{$field};

            if ($proposed === null) {
                continue;
            }

            if ($conflicts[$field] && !$force) {
                continue;
            }

            $setter = 'set' . ucfirst($field);
            $book->{$setter}($proposed);
        }

        $this->entityManager->flush();

        return $book;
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