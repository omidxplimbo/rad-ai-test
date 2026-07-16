<?php

namespace Rad\Test;

class App
{
    private string $name;
    private string $version;

    public function __construct(string $name, string $version = '1.0.0')
    {
        $this->name = $name;
        $this->version = $version;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function greet(string $language = 'en'): string
    {
        return match ($language) {
            'fa' => "سلام! من {$this->name} هستم.",
            'es' => "¡Hola! Soy {$this->name}.",
            default => "Hello! I am {$this->name}.",
        };
    }
}
