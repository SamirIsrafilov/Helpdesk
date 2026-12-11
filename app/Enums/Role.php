<?php

namespace App\Enums;


enum Role: string{

case Customer='customer';
case Agent='agent';
case Admin= 'admin';


public function label(): string{
    return match($this){
        self::Customer=>'Müştəri',
        self::Agent=>'Agent',
        self::Admin=>'Admin',
    };
}


public static function values(): array{
    return array_column(self::cases(),'value');
}
}