<?php
namespace App\Enum;

enum Specialite: string
{
    case GENERALISTE  = 'GENERALISTE';
    case CARDIOLOGIE  = 'CARDIOLOGIE';
    case DERMATOLOGIE = 'DERMATOLOGIE';
    case PEDIATRIE    = 'PEDIATRIE';

    public function label(): string
    {
        return match($this) {
            self::GENERALISTE => 'Généraliste',
            self::CARDIOLOGIE => 'Cardiologie',
            self::DERMATOLOGIE => 'Dermatologie',
            self::PEDIATRIE => 'Pédiatrie',
        };
    }
}
