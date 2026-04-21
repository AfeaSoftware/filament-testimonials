<?php

declare(strict_types=1);

namespace Afea\Cms\Testimonials\Filament\Resources\Testimonials;

use Afea\Cms\Testimonials\Filament\Resources\Testimonials\Pages\CreateTestimonial;
use Afea\Cms\Testimonials\Filament\Resources\Testimonials\Pages\EditTestimonial;
use Afea\Cms\Testimonials\Filament\Resources\Testimonials\Pages\ListTestimonials;
use Afea\Cms\Testimonials\Models\Testimonial;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class TestimonialResource extends Resource
{
    public static function getModel(): string
    {
        /** @var class-string<Testimonial> */
        return config('afea-testimonials.models.testimonial', Testimonial::class);
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    public static function getNavigationLabel(): string
    {
        return __('afea-testimonials::testimonial.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('afea-testimonials::testimonial.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('afea-testimonials::testimonial.plural_model_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('afea-testimonials.filament.navigation_group', 'Content');
    }

    public static function getNavigationSort(): ?int
    {
        return (int) config('afea-testimonials.filament.navigation_sort', 50);
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        $thumbCollection = (string) config('afea-testimonials.media.thumbnail_collection', 'testimonials/thumbnails');
        $videoCollection = (string) config('afea-testimonials.media.video_collection', 'testimonials/videos');
        $videoMax = (int) config('afea-testimonials.media.video_max_kb', 50_000);
        $videoMimes = (array) config('afea-testimonials.media.video_mime_types', [
            'video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/webm',
        ]);

        return $schema->components([
            Grid::make(12)->schema([
                Group::make([
                    Section::make(__('afea-testimonials::testimonial.basic_section'))
                        ->description(__('afea-testimonials::testimonial.basic_section_description'))
                        ->schema([
                            TextInput::make('name')
                                ->label(__('afea-testimonials::testimonial.name'))
                                ->required()
                                ->maxLength(255),

                            TextInput::make('title')
                                ->label(__('afea-testimonials::testimonial.title'))
                                ->maxLength(255),

                            TextInput::make('company')
                                ->label(__('afea-testimonials::testimonial.company'))
                                ->maxLength(255),

                            TextInput::make('summary')
                                ->label(__('afea-testimonials::testimonial.summary'))
                                ->maxLength(255)
                                ->columnSpanFull(),

                            RichEditor::make('content')
                                ->label(__('afea-testimonials::testimonial.content'))
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'strike', 'link'],
                                    ['h2', 'h3'],
                                    ['blockquote', 'bulletList', 'orderedList'],
                                    ['customBlocks'],
                                    ['undo', 'redo'],
                                ])
                                ->customBlocks((array) config('afea-cms.rich_content.blocks', []))
                                ->activePanel('customBlocks')
                                ->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->columnSpanFull()
                        ->collapsible(),
                ])->columnSpan(['sm' => 12, 'md' => 8]),

                Group::make([
                    Section::make(__('afea-testimonials::testimonial.media_section'))
                        ->schema([
                            SpatieMediaLibraryFileUpload::make('thumbnail_image')
                                ->label(__('afea-testimonials::testimonial.thumbnail'))
                                ->collection($thumbCollection)
                                ->image(),

                            SpatieMediaLibraryFileUpload::make('video')
                                ->label(__('afea-testimonials::testimonial.video'))
                                ->collection($videoCollection)
                                ->acceptedFileTypes($videoMimes)
                                ->maxSize($videoMax),
                        ])
                        ->collapsible(),

                    Section::make(__('afea-testimonials::testimonial.status_section'))
                        ->schema([
                            TextInput::make('order')
                                ->label(__('afea-testimonials::testimonial.order'))
                                ->numeric()
                                ->default(0),

                            Toggle::make('is_active')
                                ->label(__('afea-testimonials::testimonial.is_active'))
                                ->default(true),
                        ])
                        ->collapsible(),
                ])->columnSpan(['sm' => 12, 'md' => 4]),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        $thumbCollection = (string) config('afea-testimonials.media.thumbnail_collection', 'testimonials/thumbnails');

        return $table
            ->reorderable('order')
            ->defaultSort('order')
            ->columns([
                SpatieMediaLibraryImageColumn::make('thumbnail')
                    ->label(__('afea-testimonials::testimonial.thumbnail'))
                    ->collection($thumbCollection)
                    ->conversion('preview')
                    ->circular()
                    ->imageSize(40)
                    ->toggleable(),

                TextColumn::make('name')
                    ->label(__('afea-testimonials::testimonial.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label(__('afea-testimonials::testimonial.title'))
                    ->toggleable(),

                TextColumn::make('company')
                    ->label(__('afea-testimonials::testimonial.company'))
                    ->toggleable(),

                TextColumn::make('order')
                    ->label(__('afea-testimonials::testimonial.order'))
                    ->alignCenter()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('afea-testimonials::testimonial.is_active'))
                    ->boolean()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label(__('afea-testimonials::testimonial.is_active'))
                    ->native(false),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTestimonials::route('/'),
            'create' => CreateTestimonial::route('/create'),
            'edit' => EditTestimonial::route('/{record}/edit'),
        ];
    }
}
