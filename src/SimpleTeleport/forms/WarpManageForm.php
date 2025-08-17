<?php
namespace SimpleTeleport\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use SimpleTeleport\Main;

class WarpManageForm implements Form {

    private Main $plugin;

    public function __construct(Main $plugin)
    {
        $this->plugin = $plugin;
    }

    public function jsonSerialize(): mixed
    {
        return [
            "type" => "form",
            "title" => $this->plugin->getLanguageManager()->get("warp_menu_title"),
            "content" => $this->plugin->getLanguageManager()->get("warp_menu_content"),
            "buttons" => [
                ["text" => "Add Warp"],
                ["text" => "Remove Warp"],
                ["text" => "List Warps"]
            ]
        ];
    }

    public function handleResponse(Player $player, $data): void
    {
        if ($data === null) return;
        switch ($data) {
            case 0:
                $player->sendForm(new AddWarpForm($this->plugin, $player));
                break;
            case 1:
                $player->sendForm(new RemoveWarpForm($this->plugin, $player));
                break;
            case 2:
                $warps = $this->plugin->getWarpManager()->getAllWarpNames();
                $player->sendMessage($this->plugin->getLanguageManager()->get("available_warps", ["warps" => implode(", ", $warps)]));
                break;
        }
    }
}
