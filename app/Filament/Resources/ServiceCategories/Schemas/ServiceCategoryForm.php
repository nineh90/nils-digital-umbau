<?php

namespace App\Filament\Resources\ServiceCategories\Schemas;

use App\Models\Project;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Gruppe')
                ->required()
                ->maxLength(60)
                ->helperText('Überschrift eines Abschnitts auf der Leistungsseite.')
                ->live(onBlur: true)
                ->afterStateUpdated(fn (string $operation, $state, callable $set) => $operation === 'create'
                    ? $set('slug', Str::slug((string) $state, '-', 'de'))
                    : null),

            TextInput::make('slug')
                ->label('Kennung')
                ->required()
                ->unique(ignoreRecord: true)
                ->helperText('Dient als Sprungmarke auf der Leistungsseite.'),

            TextInput::make('note')
                ->label('Hinweis')
                ->maxLength(160)
                ->helperText('Ein Satz unter der Überschrift – für alles, was sonst am einzelnen Preis missverstanden wird, etwa dass eine Erweiterung zusätzlich zu einem Paket gebucht wird.'),

            TextInput::make('position')
                ->label('Reihenfolge')
                ->numeric()
                ->default(0)
                ->helperText('Kleinere Zahl steht weiter oben.'),

            /*
             * NID-86: Die Gruppe als eigene Seite unter /leistungen/{Kennung}.
             * Die Leistungen darauf sind dieselben wie auf der Preisliste –
             * hier steht nur, was die Preisliste nicht erklärt.
             */
            Section::make('Eigene Seite')
                ->description('Eine Seite nur für diese Gruppe, etwa /leistungen/ki-automatisierung – mit Text für Suchmaschinen und Besucher, den Leistungen samt Preisen und passenden Projekten.')
                ->columnSpanFull()
                ->collapsible()
                ->schema([
                    Toggle::make('page_active')
                        ->label('Seite ist online')
                        ->helperText('Erscheint erst, wenn auch ein Text eingetragen ist. Dann verlinken die Preisliste und die Beiträge der passenden Kategorien hierher.'),

                    TextInput::make('page_title')
                        ->label('Überschrift')
                        ->maxLength(70)
                        ->helperText('Steht oben auf der Seite und im Google-Ergebnis. Was jemand suchen würde, z. B. „KI-Automatisierung für kleine Unternehmen“.'),

                    Textarea::make('page_description')
                        ->label('Kurzbeschreibung für Google')
                        ->rows(2)
                        ->maxLength(160)
                        ->helperText('Bis 160 Zeichen. Erscheint unter dem Titel im Suchergebnis.'),

                    Textarea::make('page_intro')
                        ->label('Einleitung')
                        ->rows(3)
                        ->helperText('Ein, zwei Sätze unter der Überschrift.'),

                    MarkdownEditor::make('page_content')
                        ->label('Text')
                        ->toolbarButtons(['bold', 'italic', 'heading', 'bulletList', 'orderedList', 'link', 'undo', 'redo'])
                        ->helperText('Zwischenüberschriften mit ##. Leistungen und Preise kommen von selbst darunter – sie hier zu wiederholen, ließe sie bei der nächsten Preisänderung veralten.'),

                    Select::make('projects')
                        ->label('Projekte als Beispiele')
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
