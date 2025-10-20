<?php

namespace App\Filament\Resources\Forms\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FormForm
{


    public static function fieldOptions(Get $get): array
    {
        $type = $get('type');
        $options = [];

        if ($type === 'select') {
            $options[] = KeyValue::make('options')
                ->key('options')
                ->statePath('options')
                ->hiddenLabel()
                ->columnSpan(2);
            return $options;
        }

        return $options;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns()
            ->components([
                Section::make('Builder')
                    ->schema([
                        // Builder field to define form fields
                        Builder::make('schema')
                            ->label('Form Fields')
                            ->columnSpan('full')
                            // show a preview instead of the full sub‑form
                            ->blockPreviews(areInteractive: true)
                            ->addActionLabel('Add field')
                            ->blockNumbers(false)
                            ->addActionAlignment(Alignment::Start)
                            ->blocks([
                                Block::make('field')
                                    ->label('Field')
                                    ->schema([
                                        Grid::make()
                                            ->schema([
                                                TextInput::make('label')
                                                    ->label('Label')
                                                    ->required(),
                                                Select::make('type')
                                                    ->label('Field Type')
                                                    ->live()
                                                    ->native(false)
                                                    ->options([
                                                        'select' => 'Select',
                                                    ])
                                                    ->required(),
                                                Grid::make()
                                                    ->schema(fn(Get $get) => self::fieldOptions($get))->columnSpanFull()
                                                    ->visible(
                                                        fn($get) => in_array(
                                                            $get('type'),
                                                            ['text', 'textarea', 'number', 'select', 'yes-no', 'repeater', 'file']
                                                        )
                                                    ),
                                            ])
                                    ])
                                    ->preview('forms.builder.field-preview')
                                    ->columns(),
                            ])
//                            ->live()
                            ->addBetweenAction(function (Action $action) {
                                return $action->slideOver()->modalWidth(Width::TwoExtraLarge);
                            })
                            ->addAction(function (Action $action) {
                                return $action->slideOver()->modalWidth(Width::TwoExtraLarge);
                            })
                            ->editAction(function (Action $action) {
                                return $action->slideOver()->modalWidth(Width::TwoExtraLarge);
                            })
                            ->view('forms.builder.builder')
                    ]),
            ]);
    }
}
