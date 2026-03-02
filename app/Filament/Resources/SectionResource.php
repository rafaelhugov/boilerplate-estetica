<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SectionResource\Pages;
use App\Models\Section;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SectionResource extends Resource
{
    protected static ?string $model = Section::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detalhes da Seção')
                    ->schema([
                        Forms\Components\Select::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->live()
                            ->options([
                                'hero' => '🖼️  hero — Banner principal (imagem de fundo, título e botão)',
                                'about' => 'ℹ️  about — Sobre a clínica / profissional',
                                'testimonials' => '⭐ testimonials — Depoimentos de clientes',
                                'contact' => '📍 contact — Contato e localização',
                            ])
                            ->native(false)
                            ->helperText('Cada slug ativa uma seção específica da página inicial.'),
                        Forms\Components\TextInput::make('title')
                            ->maxLength(255)
                            ->visible(fn(Get $get) => $get('slug') !== 'hero'),
                        Forms\Components\Select::make('title_tag')
                            ->label('Tamanho do Título')
                            ->options([
                                'h1' => 'H1 — Maior (principal da página)',
                                'h2' => 'H2 — Grande',
                                'h3' => 'H3 — Médio-grande',
                                'h4' => 'H4 — Médio',
                                'h5' => 'H5 — Pequeno',
                                'h6' => 'H6 — Menor',
                            ])
                            ->default('h1')
                            ->native(false)
                            ->visible(fn(Get $get) => $get('slug') !== 'hero')
                            ->helperText('Use H1 apenas uma vez por página (SEO).'),
                        Forms\Components\TextInput::make('subtitle')
                            ->maxLength(255)
                            ->visible(fn(Get $get) => $get('slug') !== 'hero'),
                        Forms\Components\Select::make('subtitle_tag')
                            ->label('Tamanho do Subtítulo')
                            ->options([
                                'p' => 'p — Parágrafo (padrão)',
                                'h2' => 'H2 — Grande',
                                'h3' => 'H3 — Médio-grande',
                                'h4' => 'H4 — Médio',
                                'h5' => 'H5 — Pequeno',
                                'h6' => 'H6 — Menor',
                            ])
                            ->default('p')
                            ->native(false)
                            ->visible(fn(Get $get) => $get('slug') !== 'hero'),
                        Forms\Components\RichEditor::make('body_text')
                            ->columnSpanFull()
                            ->visible(fn(Get $get) => $get('slug') !== 'hero'),
                    ])->columns(2),

                // Layout options — only visible when slug = hero
                Forms\Components\Section::make('🎨 Estilos do Hero')
                    ->description('Escolha um modelo pronto para o seu banner principal.')
                    ->schema([
                        Forms\Components\Select::make('hero_style')
                            ->label('Modelo de Template')
                            ->options([
                                'hero_01' => '🏆 HERO 01 — Background Centralizado',
                                'hero_02' => '🌗 HERO 02 — Split Layout (Texto/Imagem)',
                                'hero_03' => '✨ HERO 03 — Minimal Clean (Sem Imagem)',
                                'hero_04' => '📖 HERO 04 — Editorial Bottom Left',
                                'hero_05' => '🚀 HERO 05 — Moderno com Ícones',
                                'hero_06' => '🎨 HERO 06 — Split Editorial Assimétrico',
                                'hero_07' => '🌑 HERO 07 — Split Dark Premium',
                                'hero_08' => '🫧 HERO 08 — Split Circular Clean',
                                'hero_09' => '🤝 HERO 09 — Split Overlay Trust',
                            ])
                            ->default('hero_01')
                            ->native(false)
                            ->live()
                            ->columnSpanFull()
                            ->helperText('Cada modelo tem uma estrutura fixa de alto impacto.'),

                        Forms\Components\TextInput::make('custom_texts.badge')
                            ->label('Badge / Destaque Acima do Título')
                            ->maxLength(255)
                            ->visible(fn(Get $get) => in_array($get('hero_style'), ['hero_02', 'hero_08', 'hero_09']))
                            ->helperText('Opcional. Texto curto de destaque. Ex: "REALCE SUA BELEZA NATURAL"'),

                        Forms\Components\TextInput::make('custom_texts.title')
                            ->label('Título Principal do Hero')
                            ->maxLength(255)
                            ->visible(fn(Get $get) => in_array($get('hero_style'), ['hero_01', 'hero_02', 'hero_03', 'hero_04', 'hero_05', 'hero_06', 'hero_07', 'hero_08', 'hero_09']))
                            ->helperText('O título que aparecerá em destaque no banner.'),

                        Forms\Components\Textarea::make('custom_texts.subtitle')
                            ->label('Subtítulo / Texto de Apoio')
                            ->visible(fn(Get $get) => in_array($get('hero_style'), ['hero_01', 'hero_02', 'hero_03', 'hero_04', 'hero_05', 'hero_06', 'hero_07', 'hero_08', 'hero_09'])),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\FileUpload::make('image_path')
                                    ->label('🖼️ Imagem de Fundo / Principal')
                                    ->image()
                                    ->directory('sections')
                                    ->visible(fn(Get $get) => in_array($get('hero_style'), ['hero_01', 'hero_02', 'hero_04', 'hero_05', 'hero_06', 'hero_07', 'hero_08', 'hero_09']))
                                    ->imageResizeMode('cover')
                                    ->helperText(fn(Get $get) => in_array($get('hero_style'), ['hero_02', 'hero_06', 'hero_07', 'hero_08', 'hero_09']) ? 'Aparece à direita.' : 'Fundo completo.'),

                                Forms\Components\FileUpload::make('overlay_image_path')
                                    ->label('🎞️ Imagem Ilustrativa Secundária (PNG)')
                                    ->image()
                                    ->directory('hero-overlays')
                                    ->visible(fn(Get $get) => in_array($get('hero_style'), ['hero_05']))
                                    ->helperText('Dica: Use PNG com fundo transparente.'),

                                Forms\Components\FileUpload::make('custom_texts.hero_08_images')
                                    ->label('🫧 Miniaturas Opcionais (2 a 3 Fotos)')
                                    ->image()
                                    ->multiple()
                                    ->maxFiles(3)
                                    ->directory('hero-overlays')
                                    ->visible(fn(Get $get) => in_array($get('hero_style'), ['hero_08']))
                                    ->helperText('Faça upload de até 3 miniaturas quadradas. Elas aparecerão como círculos flutuantes sobre a imagem principal.'),
                            ]),

                        Forms\Components\Repeater::make('buttons')
                            ->label('🔘 Botões de Ação')
                            ->schema([
                                Forms\Components\Grid::make(3)
                                    ->schema([
                                        Forms\Components\TextInput::make('label')
                                            ->label('Texto')
                                            ->required(),
                                        Forms\Components\TextInput::make('url')
                                            ->label('Link')
                                            ->required(),
                                        Forms\Components\TextInput::make('icon')
                                            ->label('Ícone (Emoji ou texto)')
                                            ->placeholder('Ex: 🚀')
                                            ->visible(fn(Get $get) => $get('../../hero_style') === 'hero_05'),
                                    ]),
                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\Select::make('style')
                                            ->label('Estilo')
                                            ->options([
                                                'primary' => '⭐ Principal',
                                                'outline' => '🔳 Borda',
                                            ])
                                            ->default('primary')
                                            ->native(false),
                                        Forms\Components\Select::make('target')
                                            ->label('Abrir em')
                                            ->options([
                                                '_self' => 'Mesma aba',
                                                '_blank' => 'Nova aba',
                                            ])
                                            ->default('_self')
                                            ->native(false),
                                    ]),
                            ])
                            ->itemLabel(fn(array $state): ?string => $state['label'] ?? null)
                            ->addActionLabel('Adicionar Botão')
                            ->columnSpanFull()
                            ->maxItems(fn(Get $get) => $get('hero_style') === 'hero_03' ? 1 : null),
                    ])
                    ->visible(fn(Get $get) => $get('slug') === 'hero'),

                // Secondary section for standard sections (about, etc)
                Forms\Components\Section::make('Mídia e Visibilidade (Seções Padrão)')
                    ->visible(fn(Get $get) => $get('slug') !== 'hero')
                    ->schema([
                        Forms\Components\FileUpload::make('image_path_standard')
                            ->label('Imagem')
                            ->image()
                            ->directory('sections'),
                        Forms\Components\Toggle::make('is_visible')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->sortable()
                    ->badge(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image_path')
                    ->circular(),
                Tables\Columns\ToggleColumn::make('is_visible'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSections::route('/'),
            'create' => Pages\CreateSection::route('/create'),
            'edit' => Pages\EditSection::route('/{record}/edit'),
        ];
    }
}
