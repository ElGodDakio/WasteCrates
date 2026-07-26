<?php

namespace ElGodDakio\WasteCrates\Utils;

use pocketmine\item\Item;

class Reward
{
    public function __construct(
        private Item $reward,
        private int $probability,
        private int $count = 1
    ) {}

    public function getReward(): Item
    {
        return $this->reward;
    }

    public function getProbability(): int
    {
        return $this->probability;
    }

    public function getCount(): int
    {
        return $this->count;
    }
}
