<?php
namespace App\Enums;

enum TicketStatus: string{
    case Open='open';
    case InProgress='in_progress';
    case WaitingCustomer = 'waiting_customer';
    case Resolved='resolved';
    case Closed = 'closed';


    public function label():string{
        return match ($this){
            self::Open=>'Açıq',
            self::InProgress=>'İcradadır',
            self::WaitingCustomer=>'Müştəri cavabı gözlənilir',
            self::Resolved=>'Həll olunub',
            self::Closed=>'Bağlı',
        };
    }


    //Bootstrap badge rengi

    public function color(): string{
        return match($this){
            self::Open=>'primary',
            self::InProgress=>'info',
            self::WaitingCustomer=>'warning',
            self::Resolved=>'success',
            self::Closed=>'secondary',
        };
    }

    public function isClosed(): bool{
        return $this=== self::Closed;
    }


    public static function values(): array{
        return array_column(self::cases(), 'value');
    }


    public function allowedTransitions(): array{
        return match ($this){
            self::Open=>[self::InProgress, self::Resolved],
            self::InProgress=>[self::WaitingCustomer, self::Resolved],
            self::WaitingCustomer=>[self::InProgress, self::Resolved],
            self::Resolved=>[self::InProgress, self::Closed],
            self::Closed=>[],
        };
    }

    public function canTransitionTo(self $to):bool{
        return in_array($to, $this->allowedTransitions(), true);
    }
}