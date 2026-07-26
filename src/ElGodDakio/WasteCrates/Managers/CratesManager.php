<?php

namespace ElGodDakio\WasteCrates\Managers;

use ElGodDakio\WasteCrates\Utils\Reward;
use pocketmine\block\Block;
use pocketmine\item\Item;
use pocketmine\utils\SingletonTrait;

class CratesManager
{
    use SingletonTrait;

    /** @var array[] $crates */
    private array $crates = [];

    /**
     * @var Reward[] $rewards
     */
    public function registerCrate(Block $block, Item $key, array $rewards): void
    {
        $this->crates[$block->getName()] = [
            "key" => $key->getVanillaName(),
            "rewards" => $rewards
        ];
    }

    public function isCrate(Block $block): bool
    {
        return in_array($block->getName(), array_keys($this->crates));
    }

    public function isKey(Block $crate, Item $key): bool
    {
        $data = $this->crates[$crate->getName()];
        return $data["key"] === $key->getVanillaName();
    }

    /**
     * @return Reward[]
     */
    public function getRewards(Block $crate): array
    {
        return $this->crates[$crate->getName()]["rewards"];
    }

    public function spin(Block $crate): Reward
    {
        $result = null;
        $rewards = $this->getRewards($crate);

        $total = 0;

        foreach ($rewards as $reward) {
            $total += $reward->getProbability();
        }

        $random = rand(1, $total);

        $current = 0;
        foreach ($rewards as $reward) {
            $current += $reward->getProbability();

            if ($random <= $current) {
                $result = $reward;
                break;
            }
        }

        return $result;
    }
}
