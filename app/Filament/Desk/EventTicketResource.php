<?php

namespace App\Filament\Desk;

use App\Filament\Desk\EventTicketResource\Pages;
use App\Models\EventTicket;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EventTicketResource extends Resource
{
    protected static ?string $model = EventTicket::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationLabel = 'Tickets';

    protected static ?string $modelLabel = 'Christian Event Tickets';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('event_name')->label('Event')->required()->maxLength(180),
                Forms\Components\TextInput::make('holder_name')->label('Holder')->required()->maxLength(180),
                Forms\Components\DatePicker::make('event_on')->label('Night'),
                Forms\Components\TextInput::make('price')->label('Price')->numeric(),
                Forms\Components\Toggle::make('scanned')->label('Scanned'),
                Forms\Components\TextInput::make('seat_code')->label('Seat')->required()->maxLength(180),
                Forms\Components\Textarea::make('door_note')->label('Door note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event_name')->label('Event')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('holder_name')->label('Holder')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('event_on')->label('Night')->date()->sortable(),
                Tables\Columns\TextColumn::make('price')->label('Price')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('scanned')->label('Scanned')->boolean(),
                Tables\Columns\TextColumn::make('seat_code')->label('Seat')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('door_note')->label('Door note')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
