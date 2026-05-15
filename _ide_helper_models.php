<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $organizacao_id
 * @property string $nome
 * @property string $documento
 * @property string|null $endereco
 * @property string|null $renda_familiar
 * @property string|null $vulnerabilidades
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Entrega> $entregas
 * @property-read int|null $entregas_count
 * @property-read \App\Models\Organizacao $organizacao
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario query()
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereDocumento($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereEndereco($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereNome($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereOrganizacaoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereRendaFamiliar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Beneficiario whereVulnerabilidades($value)
 */
	class Beneficiario extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $organizacao_id
 * @property string $titulo
 * @property string|null $descricao
 * @property string $data_inicio
 * @property string $data_fim
 * @property string $meta_objetivo
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha query()
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereDataFim($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereDataInicio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereDescricao($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereMetaObjetivo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereOrganizacaoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereTitulo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Campanha whereUpdatedAt($value)
 */
	class Campanha extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $organizacao_id
 * @property string $nome
 * @property string|null $documento
 * @property string|null $telefone
 * @property string|null $email
 * @property string $tipo
 * @property string|null $observacoes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Donativo> $donativos
 * @property-read int|null $donativos_count
 * @property-read \App\Models\Organizacao $organizacao
 * @method static \Illuminate\Database\Eloquent\Builder|Doador newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Doador newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Doador query()
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereDocumento($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereNome($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereObservacoes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereOrganizacaoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereTelefone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereTipo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Doador whereUpdatedAt($value)
 */
	class Doador extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $organizacao_id
 * @property int $doador_id
 * @property int|null $campanha_id
 * @property string $status
 * @property string $data_promessa
 * @property string|null $data_recebimento
 * @property string|null $observacoes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Campanha|null $campanha
 * @property-read \App\Models\Doador $doador
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DonativoItem> $itens
 * @property-read int|null $itens_count
 * @property-read \App\Models\Organizacao $organizacao
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo query()
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereCampanhaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereDataPromessa($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereDataRecebimento($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereDoadorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereObservacoes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereOrganizacaoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Donativo whereUpdatedAt($value)
 */
	class Donativo extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $donativo_id
 * @property int $item_id
 * @property string $quantidade
 * @property string|null $validade
 * @property string|null $observacoes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Item $item
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem whereDonativoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem whereItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem whereObservacoes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem whereQuantidade($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DonativoItem whereValidade($value)
 */
	class DonativoItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $organizacao_id
 * @property int $beneficiario_id
 * @property int $user_id
 * @property string $data_entrega
 * @property string|null $foto_comprovante_url
 * @property string|null $assinatura_base64
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Beneficiario $beneficiario
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\EntregaItem> $itens
 * @property-read int|null $itens_count
 * @property-read \App\Models\User $operador
 * @property-read \App\Models\Organizacao $organizacao
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega query()
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereAssinaturaBase64($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereBeneficiarioId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereDataEntrega($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereFotoComprovanteUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereOrganizacaoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Entrega whereUserId($value)
 */
	class Entrega extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $entrega_id
 * @property int $estoque_id
 * @property int $item_id
 * @property string $quantidade
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Item $item
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem whereEntregaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem whereEstoqueId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem whereItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem whereQuantidade($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EntregaItem whereUpdatedAt($value)
 */
	class EntregaItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $organizacao_id
 * @property int $item_id
 * @property string $quantidade_atual
 * @property string $estoque_minimo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Item $item
 * @property-read \App\Models\Organizacao $organizacao
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque query()
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque whereEstoqueMinimo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque whereItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque whereOrganizacaoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque whereQuantidadeAtual($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Estoque whereUpdatedAt($value)
 */
	class Estoque extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $organizacao_id
 * @property string $nome
 * @property string $categoria
 * @property string $unidade_medida
 * @property int $perecivel
 * @property int $ativo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Estoque|null $estoque
 * @property-read \App\Models\Organizacao $organizacao
 * @method static \Illuminate\Database\Eloquent\Builder|Item newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Item newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Item query()
 * @method static \Illuminate\Database\Eloquent\Builder|Item whereAtivo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Item whereCategoria($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Item whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Item whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Item whereNome($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Item whereOrganizacaoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Item wherePerecivel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Item whereUnidadeMedida($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Item whereUpdatedAt($value)
 */
	class Item extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\Estoque|null $estoque
 * @property-read \App\Models\Item|null $item
 * @property-read \App\Models\User|null $operador
 * @property-read \App\Models\Organizacao|null $organizacao
 * @method static \Illuminate\Database\Eloquent\Builder|MovimentacaoEstoque newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MovimentacaoEstoque newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MovimentacaoEstoque query()
 */
	class MovimentacaoEstoque extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $nome
 * @property string $documento
 * @property int $ativo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $usuarios
 * @property-read int|null $usuarios_count
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao query()
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao whereAtivo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao whereDocumento($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao whereNome($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organizacao whereUpdatedAt($value)
 */
	class Organizacao extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $organizacao_id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property mixed $password
 * @property string|null $cargo
 * @property int $ativo
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAtivo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCargo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereOrganizacaoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

