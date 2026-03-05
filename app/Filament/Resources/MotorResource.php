<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MotorResource\Pages;
use App\Models\Motor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;

class MotorResource extends Resource
{
    protected static ?string $model = Motor::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_motor')
                    ->label('Nama Motor')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('merk')
                    ->label('Merk')
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'masih' => 'Masih Tersedia',
                        'habis' => 'Habis',
                    ])
                    ->required()
                    ->default('masih')
                    ->native(false), // biar jadi dropdown cakep

                Forms\Components\Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->nullable(),

                Forms\Components\TextInput::make('stok')
                    ->numeric()
                    ->label('Stok')
                    ->required(),

                Forms\Components\TextInput::make('harga')
                    ->numeric()
                    ->label('Harga Sewa / Hari')
                    ->required(),

                Forms\Components\FileUpload::make('gambar')
                    ->label('Foto Motor')
                    ->image()
                    ->directory('motors')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Foto')
                    ->disk('public')
                    ->square()
                    ->height(100)
                    ->width(150),

                Tables\Columns\TextColumn::make('nama_motor')->label('Nama')->searchable(),
                Tables\Columns\TextColumn::make('merk')->label('Merk'),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->wrap()
                    ->tooltip(fn($record) => $record->deskripsi),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'masih', // Hijau
                        'danger' => 'habis',  // Merah
                    ])
                    ->formatStateUsing(fn(string $state) => $state === 'masih' ? 'Masih Tersedia' : 'Habis'),

                Tables\Columns\TextColumn::make('stok')->label('Stok'),
                Tables\Columns\TextColumn::make('harga')
                    ->label('Harga')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                Tables\Columns\TextColumn::make('created_at')->label('Dibuat')->dateTime(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMotors::route('/'),
            'create' => Pages\CreateMotor::route('/create'),
            'edit' => Pages\EditMotor::route('/{record}/edit'),
        ];
    }
}
