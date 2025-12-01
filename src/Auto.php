<?php

namespace Ntenk\UebungAuto;

class Auto
{
    private string $marke;
    private $anzahlService;

    function __construct($marke, $anzahlService)
    {
        $this->marke = $marke;
        $this->anzahlService = $anzahlService;
    }

    public function getLand(): string{
        $auto = ["Ferrari","Porsche"];
        $land = ["Italien","Deutschland"];

        for ($i = 0; $i < count($auto); $i++) {
            if ($auto[$i]==$this->marke) {
                return $land[$i];
            }
        }
        return 'Das geht leider nicht';
    }

    public function getService(): array
    {
        $services = [];

        for ($i = 0; $i < $this->anzahlService; $i++) {
            $services[] = mktime(
                rand(1, 24),
                rand(1, 60),
                rand(1, 60),
                rand(1, 12),
                rand(1, 28),
                rand(2025, 2026)
            );
        }

        return $services;
    }

}