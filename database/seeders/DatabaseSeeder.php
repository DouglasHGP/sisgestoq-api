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

        // 🔄 Fallback: Se não houver itens na categoria 7, pega qualquer um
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

        // 🛡️ Desativa temporariamente chaves estrangeiras para limpeza segura no SQLite/MySQL
        // DB::statement('PRAGMA foreign_keys = OFF;');

        DB::table('entrega_itens')->whereIn('entrega_id', function ($q) use ($organizacaoId) {
            $q->select('id')->from('entregas')->where('organizacao_id', $organizacaoId);
        })->delete();
        DB::table('entregas')->where('organizacao_id', $organizacaoId)->delete();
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

        // DB::statement('PRAGMA foreign_keys = ON;');

        $this->command->info('Iniciando o povoamento com ciclo logístico completo (Entradas e Saídas)...');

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

        $beneficiariosIds = [];
        foreach ($beneficiariosNomes as $key => $nome) {
            $id = DB::table('beneficiarios')->insertGetId([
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
            $beneficiariosIds[] = $id;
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

            $quantidadeItensMeta = rand(2, min(5, count($itensDisponiveis)));
            $itensMetaIndices = (array) array_rand($itensDisponiveis, $quantidadeItensMeta);

            foreach ($itensMetaIndices as $index) {
                DB::table('campanha_metas')->insert([
                    'organizacao_id' => $organizacaoId,
                    'campanha_id' => $id,
                    'categoria_item_id' => null,
                    'item_id' => $itensDisponiveis[$index],
                    'quantidade_objetivo' => rand(100, 250) . '.00',
                    'quantidade_atingida' => '0.00',
                    'created_at' => $campanha['data_inicio'],
                    'updated_at' => Carbon::now(),
                ]);
            }
        }

        // 📦 4. Gerar Donativos (ENTRADAS)
        for ($i = 0; $i < 20; $i++) {
            $campanhaId = $campanhasIds[array_rand($campanhasIds)];
            $doadorId = $doadoresIds[array_rand($doadoresIds)];

            $dataPromessa = Carbon::create(2025, 11, 1)->addDays(rand(0, 200));
            $foiRecebido = (rand(0, 10) > 1); // Aumentada a chance de recebimento para garantir estoque para as saídas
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
                $quantidadeDada = rand(20, 60); // Aumentado o volume de entrada para o teste de saídas

                DB::table('donativo_itens')->insert([
                    'donativo_id' => $donativoId,
                    'item_id' => $itemId,
                    'quantidade' => $quantidadeDada . '.00',
                    'validade' => Carbon::now()->addMonths(rand(3, 12))->toDateString(),
                    'observacoes' => 'Conferido.',
                    'created_at' => $dataPromessa,
                    'updated_at' => Carbon::now(),
                ]);

                if ($foiRecebido) {
                    DB::table('campanha_metas')
                        ->where('campanha_id', $campanhaId)
                        ->where('item_id', $itemId)
                        ->increment('quantidade_atingida', $quantidadeDada);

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

                    DB::table('movimentacao_estoques')->insert([
                        'organizacao_id' => $organizacaoId,
                        'estoque_id' => $estoqueId,
                        'user_id' => $userId,
                        'tipo_movimento' => 'ENTRADA',
                        'quantidade' => $quantidadeDada . '.00',
                        'origem_tipo' => 'donativos',
                        'origem_id' => $donativoId,
                        'data_movimentacao' => $dataRecebimento,
                        'observacoes' => 'Entrada automática gerada pelo donativo #' . $donativoId,
                        'created_at' => $dataRecebimento,
                        'updated_at' => Carbon::now(),
                    ]);
                }
            }
        }

        $this->command->info('✔ Entradas processadas. Iniciando simulação de Saídas (Entregas)...');

        // 🤝 5. Gerar Entregas (SAÍDAS) para os Beneficiários baseadas no estoque real disponível
        // Vamos realizar 12 ações de entregas distribuídas ao longo do período
        for ($j = 0; $j < 12; $j++) {
            $beneficiarioId = $beneficiariosIds[array_rand($beneficiariosIds)];

            // Define uma data de entrega coerente (fim de 2025 até hoje)
            $dataEntrega = Carbon::create(2025, 12, 1)->addDays(rand(0, 180));

            // Busca os registros de estoques que possuem saldo real para doar
            $estoquesDisponiveis = DB::table('estoques')
                ->where('organizacao_id', $organizacaoId)
                ->where('quantidade_atual', '>', 5)
                ->get();

            if ($estoquesDisponiveis->isEmpty()) {
                continue; // Pula a rodada se o estoque zerar completamente
            }

            // Cria o cabeçalho da entrega
            $entregaId = DB::table('entregas')->insertGetId([
                'organizacao_id' => $organizacaoId,
                'beneficiario_id' => $beneficiarioId,
                'user_id' => $userId,
                'data_entrega' => $dataEntrega,
                'has_comprovacao' => (rand(0, 10) > 2), // Assinatura ou foto da entrega
                'status' => 'entregue',
                'observacoes' => 'Entrega de provisões realizada com sucesso.',
                'created_at' => $dataEntrega,
                'updated_at' => Carbon::now(),
            ]);

            // Sorteia de 1 a 2 itens do estoque físico para compor a cesta de doação
            $lotesEstoqueSorteados = $estoquesDisponiveis->random(rand(1, min(2, $estoquesDisponiveis->count())));

            foreach ($lotesEstoqueSorteados as $estoqueLote) {
                // Define uma quantidade de saída menor do que a existente no lote para evitar estoque negativo
                $quantidadeSaida = rand(2, 8);

                // A) Deduz o saldo físico real na tabela 'estoques'
                DB::table('estoques')
                    ->where('id', $estoqueLote->id)
                    ->decrement('quantidade_atual', $quantidadeSaida);

                // B) Insere o item na tabela pivot 'entrega_itens'
                DB::table('entrega_itens')->insert([
                    'entrega_id' => $entregaId,
                    'estoque_id' => $estoqueLote->id,
                    'quantidade' => $quantidadeSaida . '.00',
                ]);

                // C) Registra a SAÍDA auditável na linha do tempo para o gráfico do Dashboard
                DB::table('movimentacao_estoques')->insert([
                    'organizacao_id' => $organizacaoId,
                    'estoque_id' => $estoqueLote->id,
                    'user_id' => $userId,
                    'tipo_movimento' => 'SAIDA', // Caixa alta idêntica à consulta do Controller
                    'quantidade' => $quantidadeSaida . '.00',
                    'origem_tipo' => 'entregas',
                    'origem_id' => $entregaId,
                    'data_movimentacao' => $dataEntrega,
                    'observacoes' => 'Saída gerada pela entrega de insumos ID #' . $entregaId,
                    'created_at' => $dataEntrega,
                    'updated_at' => Carbon::now(),
                ]);
            }
        }

        $this->command->info('✔ [CIRCUITO COMPLETO SUCESSO] O estoque agora possui movimentações de ENTRADA e SAIDA casadas perfeitamente!');
    }
}
