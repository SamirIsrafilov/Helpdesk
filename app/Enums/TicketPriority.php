<?php
namespace App\Enums;


enum TicketPriority: string{

case Low='low';
case Medium = 'medium';
case High='high';
case Urgent='urgent';


public function label(): string{

return match ($this){
    self::Low=>'Aşağı',
    self::Medium=>'Orta',
    self::High=>'Yüksək',
    self::Urgent=>'Təcili',
};

}

public function color(): string{
    return match ($this){
        self::Low=>'secondary',
        self::Medium=>'info',
        self::High=>'warning',
        self::Urgent=>'danger',
    };
}

public static function values(): array{
    return array_column(self::cases(),'value');
}
}