<?php

namespace App\Filament\Desk;

use App\Filament\Desk\AmalCheckResource\Pages;
use App\Models\AmalCheck;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AmalCheckResource extends Resource
{
    protected static ?string $model = AmalCheck::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    protected static ?string $navigationLabel = 'Amal';

    protected static ?string $modelLabel = 'Islamic Habit Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('amal_name')->label('Amal')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Day'),
                Forms\Components\Toggle::make('kept')->label('Kept'),
                Forms\Components\TextInput::make('streak')->label('Streak')->numeric(),
                Forms\Components\Toggle::make('broke')->label('Streak broke'),
                Forms\Components\Select::make('category')->label('Category')->options(['salah' => 'Salah', 'quran' => 'Quran', 'dhikr' => 'Dhikr', 'charity' => 'Charity', 'character' => 'Character'])->required(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('amal_name')->label('Amal')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Day')->date()->sortable(),
                Tables\Columns\IconColumn::make('kept')->label('Kept')->boolean(),
                Tables\Columns\TextColumn::make('streak')->label('Streak')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('broke')->label('Streak broke')->boolean(),
                Tables\Columns\TextColumn::make('category')->label('Category')->badge()->searchable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
