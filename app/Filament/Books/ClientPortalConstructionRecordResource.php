<?php

namespace App\Filament\Books;

use App\Filament\Books\ClientPortalConstructionRecordResource\Pages;
use App\Models\ClientPortalConstructionRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClientPortalConstructionRecordResource extends Resource
{
    protected static ?string $model = ClientPortalConstructionRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Client Portal Construction';

    protected static ?string $modelLabel = 'Client Portal Construction';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job_code')->label('Job code')->required()->maxLength(180),
                Forms\Components\TextInput::make('site_name')->label('Site')->required()->maxLength(180),
                Forms\Components\TextInput::make('cost_to_date')->label('Cost to date')->numeric(),
                Forms\Components\Toggle::make('safe_to_work')->label('Safe to work'),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_code')->label('Job code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('site_name')->label('Site')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cost_to_date')->label('Cost to date')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('safe_to_work')->label('Safe to work')->boolean(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
