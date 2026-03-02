<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransformationResource\Pages;
use App\Filament\Resources\TransformationResource\RelationManagers;
use App\Models\Transformation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransformationResource extends Resource
{
    protected static ?string $model = Transformation::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Transformation Info')
                    ->schema([
                        Forms\Components\TextInput::make('procedure_title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description')
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Images (Before & After)')
                    ->schema([
                        Forms\Components\FileUpload::make('before_image_path')
                            ->image()
                            ->directory('transformations/before')
                            ->label('Before Image'),
                        Forms\Components\FileUpload::make('after_image_path')
                            ->image()
                            ->directory('transformations/after')
                            ->label('After Image'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('procedure_title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('before_image_path')
                    ->square()
                    ->label('Before'),
                Tables\Columns\ImageColumn::make('after_image_path')
                    ->square()
                    ->label('After'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTransformations::route('/'),
            'create' => Pages\CreateTransformation::route('/create'),
            'edit' => Pages\EditTransformation::route('/{record}/edit'),
        ];
    }
}
