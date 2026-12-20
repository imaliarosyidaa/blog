<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Article details')
                    ->description('Write the editorial content, choose an author, and publish when ready.')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                $set('slug', Str::slug((string) $state));
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Used in the public URL: /artikel/{slug}'),
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Set $set, ?string $state): void {
                                        $set('slug', Str::slug((string) $state));
                                    }),
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                                Textarea::make('description')
                                    ->rows(2),
                            ]),
                        Select::make('user_id')
                            ->label('Author')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->default(fn (): ?int => auth()->id()),
                        Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                            ])
                            ->default('draft')
                            ->required()
                            ->live(),
                        DateTimePicker::make('published_at')
                            ->label('Publish date')
                            ->seconds(false)
                            ->visible(fn (Get $get): bool => $get('status') === 'published'),
                        Select::make('tags')
                            ->label('Tags')
                            ->relationship('tags', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->columnSpanFull(),
                        Textarea::make('excerpt')
                            ->required()
                            ->rows(3)
                            ->maxLength(300)
                            ->helperText('Short summary shown on cards, search results, and social previews.')
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->required()
                            ->toolbarButtons([
                                ['bold', 'italic', 'underline', 'strike', 'link'],
                                ['h2', 'h3'],
                                ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                ['undo', 'redo'],
                            ])
                            ->columnSpanFull(),
                        FileUpload::make('thumbnail')
                            ->label('Thumbnail (16:9)')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('articles')
                            ->visibility('public')
                            ->maxSize(4096)
                            ->helperText('Recommended resolution: 1200 x 675 pixels.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('SEO & social preview')
                    ->description('Leave the fields empty to fall back to the title and excerpt.')
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Meta title')
                            ->maxLength(70)
                            ->helperText('Recommended maximum: 60 characters.'),
                        Placeholder::make('reading_time_preview')
                            ->label('Estimated reading time')
                            ->content(fn (Get $get): string => self::readingTimePreview($get('content'))),
                        Textarea::make('meta_description')
                            ->label('Meta description')
                            ->rows(3)
                            ->maxLength(160)
                            ->helperText('Recommended maximum: 155 characters.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    private static function readingTimePreview(?string $content): string
    {
        $words = str_word_count(strip_tags((string) $content));

        if ($words === 0) {
            return 'Add article content to calculate the reading time.';
        }

        $minutes = max(1, (int) ceil($words / Post::WORDS_PER_MINUTE));

        return "{$words} words · about {$minutes} minute(s)";
    }
}
