<?php
namespace SimpleTeleport;

use pocketmine\plugin\PluginBase;
use pocketmine\event\Listener;
use SimpleTeleport\commands\WarpCommand;
use SimpleTeleport\manager\LanguageManager;
use SimpleTeleport\manager\WarpManager;

class Main extends PluginBase implements Listener
{
    private WarpManager $warpManager;
    private LanguageManager $languageManager;

    public function onEnable(): void
    {
        $this->saveDefaultConfig();
        $this->saveResource("languages/en.yml");
        $this->saveResource("languages.yml");
        $this->warpManager = new WarpManager($this);
        $this->languageManager = new LanguageManager($this);
        $this->getServer()->getCommandMap()->register("warp", new WarpCommand($this, $this->warpManager));
    }

    public function getWarpManager(): WarpManager
    {
        return $this->warpManager;
    }

    public function getLanguageManager(): LanguageManager
    {
        return $this->languageManager;
    }
}
