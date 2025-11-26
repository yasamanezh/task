<?php

namespace App\Actions\Categories;

use App\Repositories\Contracts\CategoryRepositoryInterface;

class UpdateCategory
{
    public function __construct(private readonly CategoryRepositoryInterface $categories)
    {
    }

    public function handle(int $categoryId, array $data): bool
    {
        return $this->categories->update($categoryId, $data);
    }
}

