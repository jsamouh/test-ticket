<?php

declare(strict_types=1);

namespace TakeHome\TicketGrouping\Domain;

class Result
{

    /**
     * @param array[] $result
     */
    private array $result = [];
    public function __construct(
    )
    {
    }

    public function add(int $listing, string $group, string $section, string $row, string $seat): self
    {
        $this->result[$listing][$group][$section][$row][] = $seat;

        return $this;
    }

    public function print(): void
    {
        foreach ($this->result as $listing => $groups) {
            echo "\r\n\r\n----------------- Listing Number {$listing} ------------\r\n\r\n";
            foreach ($groups as $group => $sections) {
                foreach ($sections as $section => $rows) {
                    foreach ($rows as $row => $seats) {
                        $seatList = implode(', ', $seats);
                        echo "Group {$group} will have section {$section}, row {$row}, seats {$seatList}\r\n";
                    }
                }
            }
        }
    }
}