<?php

namespace App\Filament\Resources\Transactions\Schemas;

use App\Models\Item;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
                Hidden::make('date')
                    ->default(now())
                    ->required(),

                Section::make('Cart')
                    ->schema([
                        Repeater::make('details')
                            ->relationship()
                            ->schema([
                                Select::make('item_id')
                                    ->label('Item')
                                    ->options(Item::all()->pluck('name', 'id'))
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $item = Item::find($state);
                                        if ($item) {
                                            $qty = (int) ($get('qty') ?: 1);
                                            $set('subtotal', $item->price * $qty);
                                        }
                                    }),
                                TextInput::make('qty')
                                    ->required()
                                    ->numeric()
                                    ->default(1)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        $item_id = $get('item_id');
                                        if ($item_id) {
                                            $item = Item::find($item_id);
                                            if ($item) {
                                                $qty = (int) ($state ?: 1);
                                                $set('subtotal', $item->price * $qty);
                                            }
                                        }
                                    }),
                                TextInput::make('subtotal')
                                    ->required()
                                    ->numeric()
                                    ->readOnly()
                                    ->prefix('Rp. '),
                            ])
                            ->columns(3)
                            ->addActionLabel('Add Item')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $total = 0;
                                if (is_array($state)) {
                                    foreach ($state as $detail) {
                                        $total += (int) ($detail['subtotal'] ?? 0);
                                    }
                                }
                                $set('total', $total);

                                $payTotal = (int) ($get('pay_total') ?: 0);
                                $set('change', max(0, $payTotal - $total));
                            }),
                    ]),

                Section::make('Payment')
                    ->schema([
                        TextInput::make('total')
                            ->required()
                            ->numeric()
                            ->readOnly()
                            ->prefix('Rp. '),
                        TextInput::make('pay_total')
                            ->required()
                            ->numeric()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                $total = (int) ($get('total') ?: 0);
                                $payTotal = (int) ($state ?: 0);
                                $set('change', max(0, $payTotal - $total));
                            })
                            ->prefix('Rp. '),
                        TextInput::make('change')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false)
                            ->prefix('Rp. '),
                    ])
                    ->columns(3),
            ]);
    }
}
