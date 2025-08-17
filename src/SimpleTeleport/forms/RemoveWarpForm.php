<?php
namespace SimpleTeleport\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use SimpleTeleport\Main;

class RemoveWarpForm implements Form {

    private Main $plugin;
    private Player $player;

    public function __construct(Main $plugin, Player $player)
    {
        $this->plugin = $plugin;
        $this->player = $player;
    }

    public function jsonSerialize(): mixed
    {
        $warps = $this->plugin->getWarpManager()->getAllWarpNames();
        $buttons = [];
        foreach ($warps as $warp) {
            $buttons[] = ["text" => $warp];
        }
        return [
            "type" => "form",
            "title" => "Remove Warp",
            "content" => "Select warp to remove:",
            "buttons" => $buttons
        ];
    }

    public function handleResponse(Player $player, $data): void
    {
        if ($data === null) return;
        $warps = $this->plugin->getWarpManager()->getAllWarpNames();
        $warpName = $warps[$data];
        if ($warpName === null) return;
        $config = $this->plugin->getConfig();
        $cfgWarps = $config->get("warps", []);
        unset($cfgWarps[$warpName]);
        $config->set("warps", $cfgWarps);
        $config->save();
        $this->plugin->getWarpManager()->loadWarps();
        $player->sendMessage($this->plugin->getLanguageManager()->get("warp_removed", ["warp" => $warpName]));
    }
}
