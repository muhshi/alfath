<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\ReadOnlyForViewer;
use App\Filament\Resources\SurveyResource\Pages;
use App\Models\Survey;
use Filament\Actions;
use Filament\Actions\BulkActionGroup;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SurveyResource extends Resource
{
    use ReadOnlyForViewer;

    protected static ?string $model = Survey::class;

    protected static ?string $navigationLabel = 'Survei';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('category_id')
                    ->label('Kategori')
                    ->native(false)
                    ->relationship('category', 'name')
                    ->required(),
                Forms\Components\Select::make('team_id')
                    ->label('Tim')
                    ->native(false)
                    ->relationship('team', 'name')
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->columnSpanFull(),
                Forms\Components\DatePicker::make('start_periode')
                    ->required()
                    ->native(false),
                Forms\Components\DatePicker::make('end_periode')
                    ->required()
                    ->native(false),
                Forms\Components\TextInput::make('metabase_dashboard_id')
                    ->required()
                    ->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('team.name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_periode')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_periode')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('metabase_dashboard_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Actions\EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListSurveys::route('/'),
            'create' => Pages\CreateSurvey::route('/create'),
            'edit' => Pages\EditSurvey::route('/{record}/edit'),
        ];
    }
}
