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
            'Escolar' => [
                ['nome' => 'Caderno', 'unidade_medida' => 'UN'],
                ['nome' => 'Lápis', 'unidade_medida' => 'UN'],
                ['nome' => 'Caneta', 'unidade_medida' => 'UN'],
                ['nome' => 'Borracha', 'unidade_medida' => 'UN'],
            ],

            'Infantil' => [
                ['nome' => 'Fralda', 'unidade_medida' => 'UN'],
                ['nome' => 'Lenço Umedecido', 'unidade_medida' => 'UN'],
            ],

            'Calçados' => [
                ['nome' => 'Sapato', 'unidade_medida' => 'UN'],
                ['nome' => 'Sandalia', 'unidade_medida' => 'UN'],
            ],

            'Roupas' => [
                ['nome' => 'Camiseta', 'unidade_medida' => 'UN'],
                ['nome' => 'Calça', 'unidade_medida' => 'UN'],
                ['nome' => 'Jaqueta', 'unidade_medida' => 'UN'],
                ['nome' => 'Vestido', 'unidade_medida' => 'UN'],
            ],

            'Limpeza' => [
                ['nome' => 'Sabão em Pó', 'unidade_medida' => 'UN'],
                ['nome' => 'Detergente', 'unidade_medida' => 'UN'],
                ['nome' => 'Água Sanitária', 'unidade_medida' => 'L'],
                ['nome' => 'Desinfetante', 'unidade_medida' => 'L'],
            ],

            'Higiene' => [
                ['nome' => 'Sabonete', 'unidade_medida' => 'UN'],
                ['nome' => 'Shampoo', 'unidade_medida' => 'UN'],
                ['nome' => 'Creme Dental', 'unidade_medida' => 'UN'],
                ['nome' => 'Escova Dental', 'unidade_medida' => 'UN'],
                ['nome' => 'Papel Higiênico', 'unidade_medida' => 'UN'],
            ],

            'Alimentos' => [
                ['nome' => 'Arroz', 'unidade_medida' => 'KG'],
                ['nome' => 'Feijão', 'unidade_medida' => 'KG'],
                ['nome' => 'Macarrão', 'unidade_medida' => 'PCT 500'],
                ['nome' => 'Farinha', 'unidade_medida' => 'KG'],
                ['nome' => 'Bolacha', 'unidade_medida' => 'UN'],
                ['nome' => 'Açúcar', 'unidade_medida' => 'KG'],
                ['nome' => 'Sal', 'unidade_medida' => 'KG'],
                ['nome' => 'Óleo', 'unidade_medida' => 'UN'],
                ['nome' => 'Leite', 'unidade_medida' => 'L'],
                ['nome' => 'Café', 'unidade_medida' => 'PCT 500'],
                ['nome' => 'Queijo', 'unidade_medida' => 'KG'],
                ['nome' => 'Ovo', 'unidade_medida' => 'CX 12'],
                ['nome' => 'Verduras', 'unidade_medida' => 'KG'],
                ['nome' => 'Legumes', 'unidade_medida' => 'KG'],
                ['nome' => 'Temperos ervas', 'unidade_medida' => 'PCT 250'],
                ['nome' => 'Temperos prontos', 'unidade_medida' => 'UN'],
                ['nome' => 'Carne (picadinho)', 'unidade_medida' => 'UN'],
                ['nome' => 'Frango', 'unidade_medida' => 'KG'],
                ['nome' => 'Salsicha', 'unidade_medida' => 'KG'],
                ['nome' => 'Refrigerante', 'unidade_medida' => 'L'],
                ['nome' => 'Sucos', 'unidade_medida' => 'L'],
            ]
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
