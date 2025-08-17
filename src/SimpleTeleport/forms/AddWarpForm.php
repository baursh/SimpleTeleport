<?php
namespace SimpleTeleport\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use SimpleTeleport\Main;

class AddWarpForm implements Form {

    private Main $plugin;
    private Player $player;

    public function __construct(Main $plugin, Player $player)
    {
        $this->plugin = $plugin;
        $this->player = $player;
    }

    public function jsonSerialize(): mixed
    {
        return [
            "type" => "custom_form",
            "title" => "Add Warp",
            "content" => [
                ["type" => "input", "text" => "Warp name:", "placeholder" => "EG: My warp"]
            ]
        ];
    }

    public function handleResponse(Player $player, $data): void
    {
        if ($data === null) return;
        $warpName = trim($data[0]);
        $pos = $player->getPosition();
        $config = $this->plugin->getConfig();
        $warps = $config->get("warps", []);
        $warps[$warpName] = [
            "world" => $pos->getWorld()->getFolderName(),
            "x" => $pos->getX(),
            "y" => $pos->getY(),
            "z" => $pos->getZ()
        ];
        $config->set("warps", $warps);
        $config->save();
        $this->plugin->getWarpManager()->loadWarps();
        $player->sendMessage($this->plugin->getLanguageManager()->get("warp_added", ["warp" => $warpName]));
    }
}
