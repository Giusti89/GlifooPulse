<?php

namespace App\Filament\Portfolio\Resources;

use App\Filament\Portfolio\Resources\PortfolioResource\Pages;
use App\Filament\Portfolio\Resources\PortfolioResource\RelationManagers;
use App\Models\Portfolio;
use App\Models\Portfolioitem;
use Illuminate\Support\Str;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Actions\ActionGroup;
use Illuminate\Support\Facades\Crypt;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;

    protected static ?string $navigationIcon = 'heroicon-c-tv';
    protected static ?string $navigationLabel = 'Portfolio';
    protected static ?string $pluralModelLabel = 'portfolio';
    protected static ?string $navigationGroup = 'Configuracion Portfolio';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('spot.suscripcion', function ($query) {
                $query->where('user_id', auth()->id());
            });
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // === SECCIÓN: CAMPOS PRINCIPALES ===
                Forms\Components\Section::make('Información del Portafolio')
                    ->description('Datos generales y portada principal.')
                    ->compact() // Opcional: hace la sección más compacta
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('titulo')
                                    ->label('Nombre del proyecto')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\Toggle::make('estado')
                                    ->label('Estado Activo')
                                    ->hiddenOn(['create'])
                                    ->default(false),

                                Forms\Components\Textarea::make('descripcion')
                                    ->label('Descripción')
                                    ->required()
                                    ->maxLength(500)
                                    ->rows(3),

                                Forms\Components\TextInput::make('video_url')
                                    ->label('URL del video')
                                    ->helperText('Solo videos de YouTube y tiktok.')
                                    ->maxLength(255)
                                    ->url(),

                                Forms\Components\FileUpload::make('portada')
                                    ->label('Carátula')
                                    ->imageEditor()
                                    ->directory(fn() => 'portfolio/' . Str::slug(auth()->user()->name))
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120),

                                Forms\Components\TextInput::make('orden')
                                    ->label('Orden de visualización')
                                    ->numeric()
                                    ->default(0),
                            ]),
                    ]),

                // === SECCIÓN: GALERÍA ===
                Forms\Components\Section::make('Galería de Imágenes')
                    ->description('Administra las imágenes secundarias del proyecto.')
                    ->schema([
                        Forms\Components\Repeater::make('galeria')
                            ->relationship('galeria')
                            ->schema([
                                Forms\Components\TextInput::make('titulo')
                                    ->label('Título')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true),

                                Forms\Components\TextInput::make('orden')
                                    ->label('Orden')
                                    ->numeric()
                                    ->default(0),

                                Forms\Components\TextInput::make('descripcion')
                                    ->label('Descripción')
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Forms\Components\FileUpload::make('imagen')
                                    ->label('Imagen')
                                    ->image()
                                    ->imageEditor()
                                    ->directory(fn() => 'portfolio/' . Str::slug(auth()->user()->name))
                                    ->maxSize(5120)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->helperText('Formatos: JPG, PNG, WEBP (máx 5MB)')
                                    ->required()
                                    ->columnSpanFull()
                                    ->live()
                                    ->preserveFilenames(),
                            ])
                            ->grid(2)
                            ->columns(1)
                            ->defaultItems(1)
                            ->collapsible()
                            ->itemLabel(fn(array $state): ?string => $state['titulo'] ?? 'Nueva imagen')
                            ->createItemButtonLabel('Añadir imagen')
                            ->columnSpanFull(),
                    ]),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                tables\Columns\TextColumn::make('orden')
                    ->sortable()
                    ->label('N°'),

                tables\Columns\TextColumn::make('titulo')
                    ->searchable()
                    ->label('Titulo del proyecto'),

                Tables\Columns\ImageColumn::make('portada')
                    ->label('Imagen')
                    ->size(50)
                    ->circular(),

                tables\Columns\IconColumn::make('estado')
                    ->boolean(),

            ])
            ->filters([
                //
            ])
            ->actions([ActionGroup::make([
                Tables\Actions\EditAction::make()
                    ->color('primary'),

                Tables\Actions\Action::make('crearimagen')
                    ->label('Agregar Imagen')->icon('heroicon-m-plus-circle')
                    ->color('info')
                    ->url(
                        fn(Portfolio $record): string => route('filament.portfolio.resources.portfolioitems.create', ['portfolio' => \App\Support\IdCifrado::cifrar($record->id)])
                    ),

                Tables\Actions\DeleteAction::make(),

            ])])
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
            'index' => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit' => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}
