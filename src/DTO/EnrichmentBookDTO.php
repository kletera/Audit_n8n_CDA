<?php
namespace App\DTO;

final class BookEnrichment
{
    public string $title;
    public ?string $author = null;
    public ?string $resume = null;
    public ?\DateTimeImmutable $publishAt = null;
    public ?string $cover = null;
    public ?string $ISBN = null;
    public ?string $key = null;

    public function __construct(
        string $title,
        ?string $author = null,
        ?string $resume = null,
        ?\DateTimeImmutable $publishAt = null,
        ?string $cover = null,
        ?string $ISBN = null,
        ?string $key = null,
    ) {
        $this->title = $title;
        $this->author = $author;
        $this->resume = $resume;
        $this->publishAt = $publishAt;
        $this->cover = $cover;
        $this->ISBN = $ISBN;
        $this->key = $key;
    }
}