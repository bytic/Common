<?php

declare(strict_types=1);

namespace ByTIC\Common\Tests\Fixtures\Users;

/**
 * A users manager without a database. $current is the user that the session keeps.
 */
class MemoryUsers
{
    public ?User $current = null;

    /** @var array<int, User> */
    public array $rows = [];

    public int $queries = 0;

    public function getCurrent(): ?User
    {
        return $this->current;
    }

    public function setCurrent(?User $user): void
    {
        $this->current = $user;
    }

    public function findOne(int $id): ?User
    {
        ++$this->queries;

        return $this->rows[$id] ?? null;
    }
}
