<?php

use Indykoning\Jsonl\Jsonl;
use TakeHome\TicketGrouping\Domain\GroupCollection;
use TakeHome\TicketGrouping\Domain\Map;
use TakeHome\TicketGrouping\Domain\Result;

require_once "vendor/autoload.php";

// Load ENV var
$path = (string) (getenv('FILE_PATH') ?: __DIR__.'/data/tickets.jsonl');
$listing = (int) (getenv('LISTING_NUMBER') ?: 31);
$keepOnlyCount = (string) (getenv("KEEP_ONLY_COUNT") ?: "2,4,8");

// Decode Json line
$data = Jsonl::decodeFromResource(fopen($path, 'r'), true);

// Init global object
$groups = new GroupCollection();
$originalMap = new Map();
foreach($data as $chunk) {
    $groups->add($chunk['group']);
    $originalMap->init($chunk['section'], $chunk['row'], (int)$chunk['seat']);
}
$groups->keepOnlyCount(...explode(",", $keepOnlyCount));
$groups->sort();
$originalMap->sortSeat();


// process the listing
$result = new Result();
while ($listing-- > 0) {
    $map = clone $originalMap;
    foreach ($groups->getGroups() as $group => $number) {
        $found = false;
        while (!$found) {

            $sectionRandom = $map->getRandomSection();
            if ($sectionRandom === null) {
                throw new Exception('No space available');
            }

            $rowRandom = $map->getRandomRowFromSection($sectionRandom);

            if ($rowRandom === null) {
                $map->removeSection($sectionRandom);
                continue;
            }

            $temporaryReserved = 0;
            foreach ($map->getSeats($sectionRandom, $rowRandom) as $seat => $state) {
                if ($state === 1)  {
                    $temporaryReserved = 0;
                    continue;
                }

                $temporaryReserved++;
                if ($temporaryReserved === $number) {
                    $found = true;
                    for (; $temporaryReserved > 0; $temporaryReserved--) {
                        $result->add($listing+1, $group, $sectionRandom, $rowRandom, $seat);
                        $map->markAsOccupied($sectionRandom, $rowRandom, $seat--);
                    }
                    break;
                }
            }
            if (!$found) {
                $map->removeRow($sectionRandom, $rowRandom);
            }
        }
    }
}

$result->print();