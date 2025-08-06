<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CollectionResource\Pages;
use App\Filament\Resources\CollectionResource\RelationManagers;
use App\Models\Collection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CollectionResource extends Resource
{
    protected static ?string $model = Collection::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('author')->required()->maxLength(255),
                TextInput::make('year')->label('Year')->required()->numeric()->minValue(1900)->maxValue(date('Y')),

                Select::make('type')
                    ->options([
                        'ebook' => 'E-Book',
                        'jurnal' => 'Jurnal',
                        'skripsi' => 'Skripsi',
                        'tesis' => 'Tesis',
                        'video' => 'Video',
                    ])
                    ->required(),

                Select::make('access_level')
                    ->options([
                        'public' => 'Public',
                        'limited' => 'Limited',
                        'private' => 'Private',
                    ])
                    ->default('public')
                    ->required(),
                    ]),
                    Textarea::make('description')->label('Deskripsi')->rows(4),

            FileUpload::make('file_path')
                ->label('File')
                ->directory('collections')
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('author')->sortable(),
            TextColumn::make('type')->badge(),
            TextColumn::make('year')->sortable(),
            TextColumn::make('access_level')->badge(),
            TextColumn::make('uploadedBy.name')->label('Uploader'),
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
            'index' => Pages\ListCollections::route('/'),
            'create' => Pages\CreateCollection::route('/create'),
            'edit' => Pages\EditCollection::route('/{record}/edit'),
        ];
    }
}
