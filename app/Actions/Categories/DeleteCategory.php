<?php

namespace App\Actions\Categories;

use App\Repositories\Contracts\CategoryRepositoryInterface;

class DeleteCategory
{
    public function __construct(private readonly CategoryRepositoryInterface $categories)
    {
    }

    public function handle(int $categoryId): bool
    {
        return $this->categories->delete($categoryId);
    }
}

