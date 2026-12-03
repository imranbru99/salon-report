<?php

namespace App\Filament\Books;

use App\Filament\Books\SalonReportCashResource\Pages;
use App\Models\SalonReportCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalonReportCashResource extends Resource
{
    protected static ?string $model = SalonReportCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Sablefield';

    protected static ?string $modelLabel = 'Money · Sablefield';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('payer_name')->label('Payer')->required()->maxLength(180),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('paid_amount')->label('Paid')->numeric(),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\DatePicker::make('chase_on')->label('Chase on'),
                Forms\Components\Toggle::make('receipt_sent')->label('Receipt sent'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('payer_name')->label('Payer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('paid_amount')->label('Paid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chase_on')->label('Chase on')->date()->sortable(),
                Tables\Columns\IconColumn::make('receipt_sent')->label('Receipt sent')->boolean(),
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
