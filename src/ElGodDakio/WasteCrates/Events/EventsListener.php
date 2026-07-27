<?php

namespace ElGodDakio\WasteCrates\Events;

use ElGodDakio\WasteCrates\Main;
use ElGodDakio\WasteCrates\Managers\CratesManager;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\player\GameMode;

class EventsListener implements Listener
{
    /** @var int[] $lastUse */
    private array $lastUse = [];

    public function onPlayerInteract(PlayerInteractEvent $event): void
    {
        $player = $event->getPlayer();
        $item = $event->getItem();
        $block = $event->getBlock();

        $tick = Main::getInstance()->getServer()->getTick();

        if (($this->lastUse[$player->getName()] ?? 0) > $tick) {
            return;
        }

        $this->lastUse[$player->getName()] = $tick + 5;

        if (CratesManager::getInstance()->isCrate($block) && CratesManager::getInstance()->isKey($block, $item)) {
            if (!in_array($player->getGamemode(), [GameMode::CREATIVE(), GameMode::SPECTATOR()])) {
                $player->getInventory()->setItemInHand($item->setCount($item->getCount() - 1));
            }

            $reward = CratesManager::getInstance()->spin($block);

            $rewardItem = $reward->getReward();
            $rewardItem->setCount($reward->getCount());

            $player->getInventory()->addItem($rewardItem);

            $player->sendMessage("§aFélicitations ! Tu as gagné §2" . $reward->getCount() . "x " . $rewardItem->getName() . " §a!");
        }
    }
}
