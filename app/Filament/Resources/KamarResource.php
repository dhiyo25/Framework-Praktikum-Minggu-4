<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KamarResource\Pages;
use App\Filament\Resources\KamarResource\RelationManagers;
use App\Models\Kamar;
use Filament\Forms;
use Filament\Forms\Form;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class KamarResource extends Resource
{
    protected static ?string $model = Kamar::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Grid::make(1)
                ->schema([

                TextInput::make('no_kamar')
                ->required()
                ->placeholder('KMR-001'),

                TextInput::make('nama_kamar')
                ->required(),

                TextInput::make('lantai_kamar')
                ->numeric()
                ->required(),

                FileUpload::make('foto_kamar')
                ->image()
                ->directory('kamar'),

                TextInput::make('harga_kamar')
                ->numeric()
                ->required(),

                Select::make('status_kamar')
                ->options([
                    'Kosong'=>'Kosong',
                    'Terisi'=>'Terisi'
                ])
                ->required(),

            ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                 TextColumn::make('no_kamar'),
            TextColumn::make('nama_kamar'),
            TextColumn::make('lantai_kamar'),
            ImageColumn::make('foto_kamar'),
            TextColumn::make('harga_kamar'),
            TextColumn::make('status_kamar'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKamars::route('/'),
            'create' => Pages\CreateKamar::route('/create'),
            'edit' => Pages\EditKamar::route('/{record}/edit'),
        ];
    }
}
