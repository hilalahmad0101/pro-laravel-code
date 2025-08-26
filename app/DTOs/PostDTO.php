<?php

namespace App\DTOs;


class PostDTO
{

    public function __construct(
        public string $title,
        public string $description
    ) {}


    // convert from array

    public static function fromArray(array $data): self
    {
        return new self(
            $data['title'],
            $data['description']
        );
    }


    // convert to array

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description
        ];
    }
}
