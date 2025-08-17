<?php
namespace SimpleTeleport\forms;

use pocketmine\form\Form;
use pocketmine\player\Player;
use SimpleTeleport\Main;

class WarpForm implements Form {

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
        if ($this->player->hasPermission("warp.manage")){
            $buttons[] = ["text" => $this->plugin->getLanguageManager()->get("warp_management_button")];
        }
        foreach ($warps as $warp) {
            $buttons[] = ["text" => $warp];
        }

        return [
            "type" => "form",
            "title" => $this->plugin->getLanguageManager()->get("warp_menu_title"),
            "content" => $this->plugin->getLanguageManager()->get("warp_menu_content"),
            "buttons" => $buttons
        ];
    }

    public function handleResponse(Player $player, $data): void
    {
        if ($data === null) return;
        if ($data === 0) {
            $player->sendForm(new WarpManageForm($this->plugin));
            return;
        }
        $warps = $this->plugin->getWarpManager()->getAllWarpNames();
        $warpName = $warps[$data - 1];
        if ($warpName === null) return;
        $this->plugin->getWarpManager()->teleportPlayer($player, $warpName);
        $player->sendMessage($this->plugin->getLanguageManager()->get("teleport_success", ["warp" => $warpName]));
    }
}
