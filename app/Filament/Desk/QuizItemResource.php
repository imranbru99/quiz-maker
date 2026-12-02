<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QuizItemResource\Pages;
use App\Models\QuizItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuizItemResource extends Resource
{
    protected static ?string $model = QuizItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'Quiz';

    protected static ?string $modelLabel = 'Quiz Maker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('question')->label('Question')->required()->maxLength(180),
                Forms\Components\TextInput::make('answer')->label('Answer')->required()->maxLength(180),
                Forms\Components\TextInput::make('wrong')->label('A wrong choice')->required()->maxLength(180),
                Forms\Components\TextInput::make('topic')->label('Topic')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question')->label('Question')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('answer')->label('Answer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('wrong')->label('A wrong choice')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('topic')->label('Topic')->searchable()->sortable(),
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
