<?php

namespace SimpleTeleport\manager;

use pocketmine\network\mcpe\protocol\PlaySoundPacket;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\world\Position;

class WarpManager
{
    private PluginBase $plugin;
    private array $warps = [];

    public function __construct(PluginBase $plugin)
    {
        $this->plugin = $plugin;
        $this->loadWarps();
    }

    public function loadWarps(): void
    {
        $config = $this->plugin->getConfig()->get("warps", []);
        foreach ($config as $name => $data) {
            $this->warps[$name] = new Position($data["x"], $data["y"], $data["z"], $this->plugin->getServer()->getWorldManager()->getWorldByName($data["world"]));
        }
    }

    public function getWarp(string $name): ?Position
    {
        return $this->warps[$name];
    }

    public function getAllWarpNames(): array
    {
        return array_keys($this->warps);
    }

    public function teleportPlayer(Player $player, string $warpName): bool
    {
        $pos = $this->getWarp($warpName);
        if ($pos !== null) {
            $player->teleport($pos);
            $config = $this->plugin->getConfig();
            if ($config->get("sound_enabled", true)) {
                $sound = $config->get("warp_sound", "note.pling");

                $packet = new PlaySoundPacket();

                $packet->soundName = $sound;
                $packet->volume = 100;
                $packet->x = $player->getPosition()->getX();
                $packet->y = $player->getPosition()->getY();
                $packet->z = $player->getPosition()->getZ();
                $packet->pitch = $player->getLocation()->getPitch();

                $player->getNetworkSession()->sendDataPacket($packet);
            }
            return true;
        }
        return false;
    }

}
