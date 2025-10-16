<?php

declare(strict_types=1);

namespace TakeHome\TicketGrouping\Domain;

class GroupCollection
{
    private array $groups = [];
    public function __construct(
    )
    { }

    public function getGroups(): array
    {
        return $this->groups;
    }

    public function add($identifier): self
    {
        $this->groups[$identifier] = ($this->groups[$identifier] ?? 0) + 1;

        return $this;
    }

    public function keepOnlyCount(string ...$values): self
    {
        $this->groups = array_filter($this->groups, function ($value) use($values) {
            return in_array($value, $values);
        });

        return $this;
    }

    public function sort(): self
    {
        asort($this->groups);

        return $this;
    }
}