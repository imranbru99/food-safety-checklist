<?php

namespace App\Filament\Books;

use App\Filament\Books\FoodSafetyChecklistRecordResource\Pages;
use App\Models\FoodSafetyChecklistRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FoodSafetyChecklistRecordResource extends Resource
{
    protected static ?string $model = FoodSafetyChecklistRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Food Safety Checklist';

    protected static ?string $modelLabel = 'Food Safety Checklist';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('checklist_name')->label('Checklist')->required()->maxLength(180),
                Forms\Components\TextInput::make('site_name')->label('Site')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('checked_at')->label('Checked at'),
                Forms\Components\Textarea::make('hazard_note')->label('Hazard note')->rows(4)->columnSpanFull(),
                Forms\Components\DateTimePicker::make('fired_at')->label('Fired at'),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('checklist_name')->label('Checklist')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('site_name')->label('Site')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_at')->label('Checked at')->date()->sortable(),
                Tables\Columns\TextColumn::make('hazard_note')->label('Hazard note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('fired_at')->label('Fired at')->date()->sortable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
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
