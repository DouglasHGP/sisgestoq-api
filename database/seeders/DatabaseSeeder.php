<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🏢 ID da Organização para o teste local
        $organizacaoId = 1;

        // 👤 ID do Usuário operador que vai assinar as movimentações de estoque
        $userId = DB::table('users')->where('organizacao_id', $organizacaoId)->value('id') ?? 1;

        // 🔍 Prioriza os itens da categoria de Alimentos (ID 7)
        $itensDisponiveis = DB::table('itens')
            ->where('organizacao_id', $organizacaoId)
            ->where('categoria_item_id', 7)
            ->pluck('id')
            ->toArray();

        // 🔄 Fallback: Se não houver itens cadastrados na categoria 7, pega qualquer item disponível
        if (empty($itensDisponiveis)) {
            $itensDisponiveis = DB::table('itens')
                ->where('organizacao_id', $organizacaoId)
                ->pluck('id')
                ->toArray();
        }

        if (empty($itensDisponiveis)) {
            $this->command->error('Nenhum item encontrado no catálogo. Cadastre itens antes de rodar este seeder.');
            return;
        }

        $this->command->info('Limpando tabelas para evitar duplicidade no teste de estresse...');

        // Limpa o circuito logístico na ordem inversa das chaves estrangeiras
        DB::table('movimentacao_estoques')->where('organizacao_id', $organizacaoId)->delete();
        DB::table('estoques')->where('organizacao_id', $organizacaoId)->delete();
        DB::table('donativo_itens')->whereIn('donativo_id', function ($q) use ($organizacaoId) {
            $q->select('id')->from('donativos')->where('organizacao_id', $organizacaoId);
        })->delete();
        DB::table('donativos')->where('organizacao_id', $organizacaoId)->delete();
        DB::table('campanha_metas')->where('organizacao_id', $organizacaoId)->delete();
        DB::table('campanhas')->where('organizacao_id', $organizacaoId)->delete();
        DB::table('doadores')->where('organizacao_id', $organizacaoId)->delete();
        DB::table('beneficiarios')->where('organizacao_id', $organizacaoId)->delete();

        $this->command->info('Iniciando o povoamento com circuito logístico completo...');

        // 🏛️ 1. Cadastrar 13 Beneficiários
        $beneficiariosNomes = [
            'Maria das Dores Silva',
            'Raimundo Nonato Costa',
            'Ana Clara Pinheiro',
            'José Augusto Souza',
            'Francisca Elenice Santos',
            'Manoel de Jesus Ramos',
            'Antônia Vieira Lima',
            'Carlos André Magalhães',
            'Tereza Cristina Nunes',
            'Sebastião Pereira Filho',
            'Luciana do Socorro Castro',
            'Benedito Alencar',
            'Gisele da Silva Carvalho'
        ];

        foreach ($beneficiariosNomes as $key => $nome) {
            DB::table('beneficiarios')->insert([
                'organizacao_id' => $organizacaoId,
                'nome' => $nome,
                'documento' => '000000000' . ($key + 10),
                'telefone' => '919858876' . str_pad($key, 2, '0', STR_PAD_LEFT),
                'endereco' => 'Comunidade local, Belém - PA, Nº ' . ($key * 12 + 5),
                'renda_familiar' => rand(400, 1400) . '.00',
                'observacoes' => 'Família triada para acompanhamento social recorrente.',
                'ativo' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        // 🤝 2. Cadastrar 5 Doadores
        $doadoresDados = [
            ['nome' => 'Supermercado Todo Dia', 'tipo' => 'PJ', 'email' => 'contato@tododia.com.br'],
            ['nome' => 'Antônio Carlos de Melo', 'tipo' => 'PF', 'email' => 'antonio.melo@gmail.com'],
            ['nome' => 'Distribuidora Aliança', 'tipo' => 'PJ', 'email' => 'comercial@alianca.com'],
            ['nome' => 'Beatriz Helena Albuquerque', 'tipo' => 'PF', 'email' => 'bia.helena@hotmail.com'],
            ['nome' => 'Associação de Moradores', 'tipo' => 'PJ', 'email' => 'amigosdobairro@outlook.com']
        ];

        $doadoresIds = [];
        foreach ($doadoresDados as $key => $doador) {
            $id = DB::table('doadores')->insertGetId([
                'organizacao_id' => $organizacaoId,
                'nome' => $doador['nome'],
                'documento' => '1112223330001' . $key,
                'telefone' => '9198597223' . $key,
                'email' => $doador['email'],
                'tipo' => $doador['tipo'],
                'observacoes' => 'Doador ativo e engajado.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
            $doadoresIds[] = $id;
        }

        // 📣 3. Cadastrar 3 Campanhas
        $campanhasDados = [
            [
                'nome' => 'Natal Solidário 2025 & Missão Marajó',
                'descricao' => 'Suprimentos logísticos para Melgaço e estruturação comunitária.',
                'data_inicio' => Carbon::create(2025, 11, 1),
                'data_fim' => Carbon::create(2026, 1, 10),
                'ativo' => false
            ],
            [
                'nome' => 'Ação Social - Santa Ceia',
                'descricao' => 'Participe desta corrente de solidariedade! Na primeira semana de cada mês, recebemos e distribuímos cestas básicas para famílias em situação de vulnerabilidade. Sua contribuição é um gesto de amor que leva alimento, esperança e dignidade a quem mais precisa. Doe, compartilhe e envolva sua família nesta missão. Juntos, podemos transformar vidas e demonstrar o amor de Cristo por meio de ações concretas. 🙏🤝✨',
                'data_inicio' => Carbon::create(2026, 1, 1),
                'data_fim' => Carbon::create(2026, 12, 31),
                'ativo' => true
            ],
            [
                'nome' => 'Escola Bíblica de Férias 2026',
                'descricao' => 'Participe da campanha EBD 2026 da Assembleia de Deus! Sua doação de mantimentos e materiais escolares fará a diferença na vida de muitas famílias e crianças. Contribua com amor e solidariedade. Também incentive e traga as crianças para participar das atividades especiais preparadas com ensino, diversão e crescimento espiritual. Juntos, podemos semear esperança, conhecimento e fé para transformar vidas! 🙏📚❤️',
                'data_inicio' => Carbon::create(2026, 5, 1),
                'data_fim' => Carbon::create(2026, 7, 15),
                'ativo' => true
            ]
        ];

        $campanhasIds = [];
        foreach ($campanhasDados as $campanha) {
            $id = DB::table('campanhas')->insertGetId([
                'organizacao_id' => $organizacaoId,
                'nome' => $campanha['nome'],
                'descricao' => $campanha['descricao'],
                'data_inicio' => $campanha['data_inicio'],
                'data_fim' => $campanha['data_fim'],
                'ativo' => $campanha['ativo'],
                'created_at' => $campanha['data_inicio'],
                'updated_at' => Carbon::now(),
            ]);
            $campanhasIds[] = $id;

            // 🎯 3.1 Criar Metas baseadas preferencialmente na lista filtrada de itens
            $quantidadeItensMeta = rand(2, min(5, count($itensDisponiveis)));
            $itensMetaIndices = (array) array_rand($itensDisponiveis, $quantidadeItensMeta);

            foreach ($itensMetaIndices as $index) {
                DB::table('campanha_metas')->insert([
                    'organizacao_id' => $organizacaoId,
                    'campanha_id' => $id,
                    'categoria_item_id' => null,
                    'item_id' => $itensDisponiveis[$index],
                    'quantidade_objetivo' => rand(20, 50) . '.00',
                    'quantidade_atingida' => '0.00',
                    'created_at' => $campanha['data_inicio'],
                    'updated_at' => Carbon::now(),
                ]);
            }
        }

        // 📦 4. Gerar Donativos, Itens, Estoque e Movimentações (O Circuito Vivo)
        for ($i = 0; $i < 15; $i++) {
            $campanhaId = $campanhasIds[array_rand($campanhasIds)];
            $doadorId = $doadoresIds[array_rand($doadoresIds)];

            $dataPromessa = Carbon::create(2025, 11, 1)->addDays(rand(0, 200));
            $foiRecebido = (rand(0, 10) > 2);
            $dataRecebimento = $foiRecebido ? (clone $dataPromessa)->addDays(rand(1, 5)) : null;
            $status = $foiRecebido ? 'recebido' : 'pendente';

            $donativoId = DB::table('donativos')->insertGetId([
                'organizacao_id' => $organizacaoId,
                'doador_id' => $doadorId,
                'campanha_id' => $campanhaId,
                'status' => $status,
                'data_promessa' => $dataPromessa,
                'data_recebimento' => $dataRecebimento,
                'observacoes' => 'Entrada de lote via triagem colaborativa.',
                'created_at' => $dataPromessa,
                'updated_at' => Carbon::now(),
            ]);

            $quantidadeItensNoLote = rand(1, min(3, count($itensDisponiveis)));
            $itensNoLoteIndices = (array) array_rand($itensDisponiveis, $quantidadeItensNoLote);

            foreach ($itensNoLoteIndices as $itemIndex) {
                $itemId = $itensDisponiveis[$itemIndex];
                $quantidadeDada = rand(5, 20);

                DB::table('donativo_itens')->insert([
                    'donativo_id' => $donativoId,
                    'item_id' => $itemId,
                    'quantidade' => $quantidadeDada . '.00',
                    'validade' => Carbon::now()->addMonths(rand(3, 12))->toDateString(),
                    'observacoes' => 'Conferido.',
                    'created_at' => $dataPromessa,
                    'updated_at' => Carbon::now(),
                ]);

                // ⚡ SE O DONATIVO FOI EFETIVAMENTE RECEBIDO, ATUALIZA TODO O CIRCUITO
                if ($foiRecebido) {

                    // A) Atualizar a quantidade atingida na Campanha apenas se o item fizer parte das metas dela
                    DB::table('campanha_metas')
                        ->where('campanha_id', $campanhaId)
                        ->where('item_id', $itemId)
                        ->increment('quantidade_atingida', $quantidadeDada);

                    // B) Garantir que o registro de saldo físico exista na tabela 'estoques'
                    $estoque = DB::table('estoques')
                        ->where('organizacao_id', $organizacaoId)
                        ->where('item_id', $itemId)
                        ->first();

                    if (!$estoque) {
                        $estoqueId = DB::table('estoques')->insertGetId([
                            'organizacao_id' => $organizacaoId,
                            'item_id' => $itemId,
                            'quantidade_atual' => $quantidadeDada . '.00',
                            'created_at' => $dataRecebimento,
                            'updated_at' => Carbon::now(),
                        ]);
                    } else {
                        $estoqueId = $estoque->id;
                        DB::table('estoques')
                            ->where('id', $estoqueId)
                            ->increment('quantidade_atual', $quantidadeDada);
                    }

                    // C) Gerar o histórico auditável de entrada em caixa alta
                    DB::table('movimentacao_estoques')->insert([
                        'organizacao_id' => $organizacaoId,
                        'estoque_id' => $estoqueId,
                        'user_id' => $userId,
                        'tipo_movimento' => 'ENTRADA',
                        'quantidade' => $quantidadeDada . '.00',
                        'origem_tipo' => 'donativos',
                        'origem_id' => $donativoId,
                        'data_movimentacao' => $dataRecebimento,
                        'observacoes' => 'Entrada automática gerada pelo recebimento do donativo ID #' . $donativoId,
                        'created_at' => $dataRecebimento,
                        'updated_at' => Carbon::now(),
                    ]);
                }
            }
        }

        $this->command->info('✔ [PROCESSO COMPLETO] Beneficiários, Doadores, Campanhas (Foco em Alimentos), Metas, Donativos, Saldos de Estoque e Movimentações Auditáveis gerados com sucesso!');
    }
}
