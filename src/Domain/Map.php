<?php

declare(strict_types=1);

namespace TakeHome\TicketGrouping\Domain;

class Map
{

    /**
     * @param array[] $maps
     */
    private array $maps = [];
    public function __construct(
    )
    {
    }

    public function init(string $section, string $row, int $seat): self
    {
        $this->maps[$section][$row][$seat] = 0;

        return $this;
    }

    public function markAsOccupied(string $section, string $row, int $seat): self
    {
        $this->maps[$section][$row][$seat] = 1;

        return $this;
    }

    public function sortSeat(): self
    {
        foreach ($this->maps as $section => &$rows) {
            foreach ($rows as $rowIndex => &$seats) {
                ksort($seats);
            }
        }
        unset($rows, $seats);

        return $this;
    }

    public function getRandomSection(): ?string
    {
        $sections = array_keys($this->maps);
        if ($sections === []) {
            return null;
        }

        return (string) $sections[array_rand($sections)];
    }

    public function getRandomRowFromSection(string $section): ?string
    {
        $rows = array_keys($this->maps[$section]);
        if ($rows === []) {
            return null;
        }

        return (string) $rows[array_rand($rows)];
    }

    public function removeSection(string $section): void
    {
        unset($this->maps[$section]);
    }

    public function removeRow(string $section, string $row): void
    {
        unset($this->maps[$section][$row]);
    }


    public function getSeats(string $section, $row): array
    {
        return $this->maps[$section][$row];
    }
}