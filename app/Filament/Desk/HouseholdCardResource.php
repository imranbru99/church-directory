<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HouseholdCardResource\Pages;
use App\Models\HouseholdCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HouseholdCardResource extends Resource
{
    protected static ?string $model = HouseholdCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Directory';

    protected static ?string $modelLabel = 'Church Directory';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('household')->label('Household')->required()->maxLength(180),
                Forms\Components\TextInput::make('ministry')->label('Ministry')->required()->maxLength(180),
                Forms\Components\DatePicker::make('joined_on')->label('Joined'),
                Forms\Components\Toggle::make('printable')->label('May print number'),
                Forms\Components\TextInput::make('adults')->label('Adults')->numeric(),
                Forms\Components\Select::make('status')->label('Status')->options(['member' => 'Member', 'attender' => 'Attender', 'homebound' => 'Homebound'])->required(),
                Forms\Components\Textarea::make('pastoral')->label('Pastoral note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('household')->label('Household')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('ministry')->label('Ministry')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('joined_on')->label('Joined')->date()->sortable(),
                Tables\Columns\IconColumn::make('printable')->label('May print number')->boolean(),
                Tables\Columns\TextColumn::make('adults')->label('Adults')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('status')->label('Status')->badge()->searchable(),
                Tables\Columns\TextColumn::make('pastoral')->label('Pastoral note')->limit(40)->toggleable(),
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
