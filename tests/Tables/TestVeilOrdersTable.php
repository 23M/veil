<?php

namespace SignDeck\Veil\Tests\Tables;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use SignDeck\Veil\Contracts\VeilTable;
use SignDeck\Veil\Veil;

class TestVeilOrdersTable implements VeilTable
{
    public function table(): string
    {
        return 'orders';
    }

    public function columns(): array
    {
        return [
            'order_number' => Veil::unchanged(),
        ];
    }

    public function query(): Builder|QueryBuilder|null
    {
        return null;
    }
}
