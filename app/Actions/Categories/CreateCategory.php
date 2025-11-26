<?php

namespace App\Actions\Categories;

use App\Repositories\Contracts\CategoryRepositoryInterface;

class CreateCategory
{
    public function __construct(private readonly CategoryRepositoryInterface $categories)
    {
    }

    public function handle(array $data)
    {
        return $this->categories->create($data);
    }
}

