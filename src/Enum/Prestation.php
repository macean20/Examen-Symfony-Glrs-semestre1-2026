<?php
namespace App\Enum;

enum Prestation: string
{
    case CONSULTATION = 'CONSULTATION';
    case CONTROLE     = 'CONTROLE';
    case URGENCE      = 'URGENCE';

    public function label(): string
    {
        return match($this) {
            self::CONSULTATION => 'Consultation',
            self::CONTROLE => 'Contrôle',
            self::URGENCE => 'Urgence',
        };
    }
}
