<?php

namespace SimpleTeleport\commands;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use SimpleTeleport\forms\WarpForm;
use SimpleTeleport\Main;
use SimpleTeleport\manager\WarpManager;

class WarpCommand extends Command
{

    private WarpManager $warpManager;
    private Main $plugin;

    public function __construct(Main $plugin, WarpManager $warpManager)
    {
        parent::__construct("warp", "Teleport to a warp", "/warp <name>");
        $this->setPermission("warp.command");
        $this->plugin = $plugin;
        $this->warpManager = $warpManager;
    }

    public function execute(CommandSender $sender, string $commandLabel, array $args): bool
    {
        if (!$sender instanceof Player) return false;
        if (empty($args)) {
            $sender->sendForm(new WarpForm($this->plugin, $sender));
            return true;
        }
        $warp = $args[0];
        if ($this->warpManager->teleportPlayer($sender, $warp)) {
            $sender->sendMessage($this->plugin->getLanguageManager()->get("teleport_success", ["warp" => $warp]));
        } else {
            $sender->sendMessage($this->plugin->getLanguageManager()->get("warp_not_found"));
        }
        return true;
    }
}
