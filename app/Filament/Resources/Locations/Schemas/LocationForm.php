<?php

namespace App\Filament\Resources\Locations\Schemas;

use App\Models\Project;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Standort')
                ->description('Nur Orte mit echtem Bezug: der Firmensitz oder Gegenden, aus denen Kunden kommen. Dieselbe Seite mit anderem Ortsnamen wertet Google ab – jeder Standort braucht eigenen Text und eigene Projekte.')
                ->columns(2)
                ->schema([
                    TextInput::make('city')
                        ->label('Ort')
                        ->required()
                        ->maxLength(60)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, $state, callable $set) => $operation === 'create'
                            ? $set('slug', Str::slug((string) $state, '-', 'de'))
                            : null),

                    TextInput::make('slug')
                        ->label('Adresse')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->prefix('/webdesign-')
                        ->helperText('Nach der Veröffentlichung nicht mehr ändern.'),

                    Toggle::make('is_active')
                        ->label('Seite ist online')
                        ->default(true)
                        ->helperText('Online heißt auch: in der Sitemap und in der Fußzeile.'),

                    TextInput::make('position')
                        ->label('Reihenfolge')
                        ->numeric()
                        ->default(0),
                ]),

            Section::make('Seite')
                ->schema([
                    TextInput::make('title')
                        ->label('Überschrift')
                        ->required()
                        ->maxLength(70)
                        ->helperText('Steht oben auf der Seite und im Google-Ergebnis, z. B. „Webdesign für Hamburg und Umgebung“.'),

                    Textarea::make('description')
                        ->label('Kurzbeschreibung für Google')
                        ->rows(2)
                        ->maxLength(160)
                        ->helperText('Bis 160 Zeichen.'),

                    Textarea::make('intro')
                        ->label('Einleitung')
                        ->rows(3),

                    MarkdownEditor::make('content')
                        ->label('Text')
                        ->toolbarButtons(['bold', 'italic', 'heading', 'bulletList', 'orderedList', 'link', 'undo', 'redo'])
                        ->helperText('Was euch mit diesem Ort verbindet. Zwischenüberschriften mit ##. Kein Büro behaupten, das es nicht gibt.'),

                    Select::make('projects')
                        ->label('Projekte von hier')
                        ->relationship('projects', 'title')
                        // Liste und Namen selbst laden: Filament fragt sonst
                        // mit distinct projects.* ab, und PostgreSQL kann die
                        // json-Spalte tags nicht vergleichen.
                        ->options(fn () => Project::orderBy('title')->pluck('title', 'id'))
                        ->getOptionLabelsUsing(fn (array $values) => Project::whereKey($values)->pluck('title', 'id'))
                        ->multiple(),
                ]),
        ]);
    }
}
