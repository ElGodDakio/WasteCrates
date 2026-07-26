<?php

namespace ElGodDakio\WasteCrates;

use ElGodDakio\WasteCrates\Events\EventsListener;
use ElGodDakio\WasteCrates\Managers\CratesManager;
use ElGodDakio\WasteCrates\Utils\Reward;
use pocketmine\block\VanillaBlocks;
use pocketmine\item\VanillaItems;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\SingletonTrait;

class Main extends PluginBase
{
    use SingletonTrait;

    protected function onLoad(): void
    {
        self::setInstance($this);
    }

    protected function onEnable(): void
    {
        CratesManager::getInstance()->registerCrate(VanillaBlocks::OAK_PLANKS(), VanillaItems::FEATHER(), [
            new Reward(VanillaBlocks::DIRT()->asItem(), 50, 128),
            new Reward(VanillaItems::IRON_INGOT(), 25, 1)
        ]);

        CratesManager::getInstance()->registerCrate(VanillaBlocks::SPRUCE_PLANKS(), VanillaItems::GHAST_TEAR(), [
            new Reward(VanillaBlocks::COAL()->asItem(), 50, 64),
            new Reward(VanillaItems::GOLD_INGOT(), 25, 1)
        ]);

        CratesManager::getInstance()->registerCrate(VanillaBlocks::BIRCH_PLANKS(), VanillaItems::AMETHYST_SHARD(), [
            new Reward(VanillaBlocks::COPPER()->asItem(), 50, 64),
            new Reward(VanillaItems::EMERALD(), 25, 1)
        ]);

        $this->getServer()->getPluginManager()->registerEvents(new EventsListener(), $this);

        $this->getLogger()->info("Plugin Enabled!");
    }

    protected function onDisable(): void
    {
        $this->getLogger()->info("Plugin Disabled!");
    }
}
