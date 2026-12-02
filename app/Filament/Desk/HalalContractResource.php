<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HalalContractResource\Pages;
use App\Models\HalalContract;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HalalContractResource extends Resource
{
    protected static ?string $model = HalalContract::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'Finance';

    protected static ?string $modelLabel = 'Islamic Finance Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('contract_name')->label('Contract')->required()->maxLength(180),
                Forms\Components\DatePicker::make('signed_on')->label('Signed'),
                Forms\Components\TextInput::make('profit')->label('Profit')->numeric(),
                Forms\Components\Toggle::make('riba_refused')->label('Riba refused'),
                Forms\Components\Select::make('contract_type')->label('Type')->options(['murabaha' => 'Murabaha', 'musharakah' => 'Musharakah', 'mudarabah' => 'Mudarabah', 'ijara' => 'Ijara', 'cash' => 'Cash'])->required(),
                Forms\Components\TextInput::make('scholar')->label('Scholar consulted')->required()->maxLength(180),
                Forms\Components\Textarea::make('terms')->label('Terms')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('contract_name')->label('Contract')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('signed_on')->label('Signed')->date()->sortable(),
                Tables\Columns\TextColumn::make('profit')->label('Profit')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('riba_refused')->label('Riba refused')->boolean(),
                Tables\Columns\TextColumn::make('contract_type')->label('Type')->badge()->searchable(),
                Tables\Columns\TextColumn::make('scholar')->label('Scholar consulted')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('terms')->label('Terms')->limit(40)->toggleable(),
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
