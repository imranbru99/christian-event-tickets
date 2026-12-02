<?php

namespace App\Filament\Desk\EventTicketResource\Pages;

use App\Filament\Desk\EventTicketResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = EventTicketResource::class;
}
