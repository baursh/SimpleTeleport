<?php

namespace SimpleTeleport\manager;

use pocketmine\plugin\PluginBase;
use pocketmine\utils\Config;

class LanguageManager
{
    private PluginBase $plugin;
    private array $messages = [];
    private string $currentLanguage;

    public function __construct(PluginBase $plugin)
    {
        $this->plugin = $plugin;
        $this->currentLanguage = $plugin->getConfig()->get("default_language", "en");
        $this->loadLanguage($this->currentLanguage);
    }

    public function loadLanguage(string $lang): void
    {
        $file = $this->plugin->getDataFolder() . "languages/$lang.yml";
        if (!file_exists($file)) return;
        $config = new Config($file);
        $this->messages = $config->getAll();
        $this->currentLanguage = $lang;
    }

    public function get(string $key, array $replace = []): string
    {
        $msg = $this->messages[$key] ?? $key;
        foreach ($replace as $k => $v) {
            $msg = str_replace("{" . $k . "}", $v, $msg);
        }
        return $msg;
    }

    public function getCurrentLanguage(): string
    {
        return $this->currentLanguage;
    }
}
