<?php

namespace App\Filament\Resources\Movimentos\Pages;

use App\Filament\Resources\Movimentos\MovimentoResource;
use Filament\Resources\Pages\CreateRecord;
use App\Model\Produto;
use App\Models\Movimento;

class CreateMovimento extends CreateRecord
{
    protected static string $resource = MovimentoResource::class;

    protected function beforeCreate(): void
{
    $data = $this->data;

    $produto = Produto::find($data['produto_id']);
    $quantidade = $data['quantidade'];
    $tipo = $data['tipo'];

    if ($tipo === 's' && $quantidade > $produto->estoque) {
        Notification::make()
            ->danger()
            ->title('Estoque Insuficiente!')
            ->body("O estoqye de '{$produto->nome}' é de penas {$produto->estoque}, mas você tentou retirar {$quantidade}.")
            ->send();

            $this->halt();
        
    }

}

protected function afterCreate(): void
{
    $movimento = $this->gerRecord();
    $produto = $movimento->produto;

    if ($movimento->tipo ==='e') {
        
        $produto->increment('estoque', $movimento->quantidade);
    } else {

        $produto->decrement('estoque', $movimento->quantidade);
    }
}

}
