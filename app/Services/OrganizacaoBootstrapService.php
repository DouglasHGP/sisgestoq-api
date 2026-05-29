<?php

namespace App\Services;

use App\Models\CategoriaItem;
use App\Models\Item;
use App\Models\Organizacao;

class OrganizacaoBootstrapService
{
    public function inicializar(Organizacao $organizacao): void
    {
        $this->criarCategoriasEItensDefault($organizacao);
    }

    private function criarCategoriasEItensDefault(Organizacao $organizacao): void
    {
        $estrutura = [
            'Alimentos' => [
                ['nome' => 'Arroz', 'unidade_medida' => 'KG'],
                ['nome' => 'Feijão', 'unidade_medida' => 'KG'],
                ['nome' => 'Macarrão', 'unidade_medida' => 'UN'],
                ['nome' => 'Óleo', 'unidade_medida' => 'UN'],
                ['nome' => 'Açúcar', 'unidade_medida' => 'KG'],
                ['nome' => 'Sal', 'unidade_medida' => 'KG'],
                ['nome' => 'Leite', 'unidade_medida' => 'L'],
                ['nome' => 'Farinha', 'unidade_medida' => 'KG'],
                ['nome' => 'Café', 'unidade_medida' => 'UN'],
            ],

            'Higiene' => [
                ['nome' => 'Sabonete', 'unidade_medida' => 'UN'],
                ['nome' => 'Shampoo', 'unidade_medida' => 'UN'],
                ['nome' => 'Creme Dental', 'unidade_medida' => 'UN'],
                ['nome' => 'Escova Dental', 'unidade_medida' => 'UN'],
                ['nome' => 'Papel Higiênico', 'unidade_medida' => 'UN'],
            ],

            'Limpeza' => [
                ['nome' => 'Sabão em Pó', 'unidade_medida' => 'UN'],
                ['nome' => 'Detergente', 'unidade_medida' => 'UN'],
                ['nome' => 'Água Sanitária', 'unidade_medida' => 'L'],
                ['nome' => 'Desinfetante', 'unidade_medida' => 'L'],
            ],

            'Roupas' => [
                ['nome' => 'Camiseta', 'unidade_medida' => 'UN'],
                ['nome' => 'Calça', 'unidade_medida' => 'UN'],
                ['nome' => 'Jaqueta', 'unidade_medida' => 'UN'],
            ],

            'Infantil' => [
                ['nome' => 'Fralda', 'unidade_medida' => 'UN'],
                ['nome' => 'Lenço Umedecido', 'unidade_medida' => 'UN'],
            ],

            'Escolar' => [
                ['nome' => 'Caderno', 'unidade_medida' => 'UN'],
                ['nome' => 'Lápis', 'unidade_medida' => 'UN'],
                ['nome' => 'Caneta', 'unidade_medida' => 'UN'],
                ['nome' => 'Borracha', 'unidade_medida' => 'UN'],
            ],
        ];

        foreach ($estrutura as $nomeCategoria => $itens) {

            $categoria = CategoriaItem::firstOrCreate([
                'organizacao_id' => $organizacao->id,
                'nome' => $nomeCategoria,
            ], [
                'ativo' => true,
            ]);

            foreach ($itens as $itemData) {

                Item::firstOrCreate([
                    'organizacao_id' => $organizacao->id,
                    'nome' => $itemData['nome'],
                ], [
                    'categoria_item_id' => $categoria->id,
                    'unidade_medida' => $itemData['unidade_medida'],
                    'perecivel' => $nomeCategoria === 'Alimentos',
                    'estoque_minimo' => 0,
                    'ativo' => true,
                ]);
            }
        }
    }
}