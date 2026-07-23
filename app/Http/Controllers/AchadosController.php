<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class AchadosController extends Controller
{
    public function index(Request $request)
{
    // Cria a consulta base para a tabela de itens
    // e já carrega o relacionamento "fotos" para evitar consultas extras (Eager Loading).
    $query = Item::query()->with('fotos');

    // ======================================================
    // Definição das coordenadas padrão da aplicação
    // ======================================================
    // Caso o usuário não permita acesso à localização ou
    // nenhuma coordenada seja enviada, serão utilizadas
    // as coordenadas configuradas no arquivo config/geolocation.php.

    /** @var float $defaultLat */
    $defaultLat = Config::get('geolocation.default_latitude', -20.53667);

    /** @var float $defaultLng */
    $defaultLng = Config::get('geolocation.default_longitude', -47.4059039);

    // ======================================================
    // Obtém a localização do usuário
    // ======================================================
    // Se a requisição possuir latitude e longitude, elas serão utilizadas.
    // Caso contrário, serão usadas as coordenadas padrão.
    $latitude = $request->lat ?? $defaultLat;
    $longitude = $request->lon ?? $defaultLng;

    // Garante que os valores recebidos são numéricos.
    // Se forem inválidos, utiliza novamente as coordenadas padrão.
    if (!is_numeric($latitude) || !is_numeric($longitude)) {
        $latitude = $defaultLat;
        $longitude = $defaultLng;
    }

    // ======================================================
    // Calcula a distância entre o usuário e cada item
    // ======================================================
    // A consulta utiliza a Fórmula de Haversine para calcular
    // a distância em quilômetros entre duas coordenadas geográficas.
    //
    // 6371 é o raio médio da Terra em quilômetros.
    // O resultado é armazenado na coluna virtual "distancia",
    // permitindo ordenar os itens do mais próximo ao mais distante.
    $query->selectRaw("
        itens.*,
        (
            6371 * acos(
                cos(radians(?))
                * cos(radians(latitude))
                * cos(radians(longitude) - radians(?))
                + sin(radians(?))
                * sin(radians(latitude))
            )
        ) AS distancia
    ", [$latitude, $longitude, $latitude])

    // Ordena os itens pela menor distância.
    ->orderBy('distancia')

    // Exibe apenas itens do tipo "Achados".
    ->where('idTipo', 1)

    // Exibe apenas itens ativos.
    ->where('ativo', 1);

    // ======================================================
    // Filtro de pesquisa
    // ======================================================
    // Caso o usuário tenha digitado algum texto na barra de pesquisa,
    // será realizada uma busca pelo nome ou descrição do item.
    if ($request->filled('search')) {

        // Obtém o texto informado pelo usuário.
        $search = $request->input('search');

        // Agrupa as condições utilizando uma função anônima.
        // Isso faz com que o SQL gere:
        //
        // WHERE (nome LIKE '%texto%' OR descricao LIKE '%texto%')
        //
        // O operador LIKE permite encontrar ocorrências parciais
        // da palavra pesquisada.
        $query->where(function ($q) use ($search) {
            $q->where('nome', 'like', "%{$search}%")
              ->orWhere('descricao', 'like', "%{$search}%");
        });
    }

    // Executa a consulta e retorna todos os itens encontrados.
    $itens = $query->get();

    // Envia os dados para a View responsável por listar os itens.
    return view('itens.list-itens', [
        'title' => 'Achados',
        'title_lower' => 'achados',
        'itens' => $itens,

        // Também envia a localização utilizada para o cálculo
        // das distâncias, permitindo seu uso na interface.
        'user_latitude' => $latitude,
        'user_longitude' => $longitude
    ]);
}

    public function create()
    {
        return view('itens.create-itens', 
        [
            'title' => 'Cadastro de achados',
            'type_lower' => 'achados'
        ]);
    }

    public function store(Request $request)
    {
        $validado = $request->validate([
            'nome' => 'required|string|max:50',
            'descricao' => 'required|string|max:255',
            'endereco' => 'required|string|max:255',
            'contato' => 'required|string|max:255',
            'data' => 'required|date',
            'fotos.*' => 'nullable|image|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric'
        ]);
        
        // Tenta pegar do Perfil do Usuário primeiro. Se for nulo, pega do Config.
        /** @var float $defaultLat */
        $defaultLat = Auth::check() && Auth::user()->latitude 
            ? (float) Auth::user()->latitude 
            : Config::get('geolocation.default_latitude', -20.53667);

        /** @var float $defaultLng */
        $defaultLng = Auth::check() && Auth::user()->longitude 
            ? (float) Auth::user()->longitude 
            : Config::get('geolocation.default_longitude', -47.4059039);

        $validado['latitude'] = $validado['latitude'] ?? $defaultLat;
        $validado['longitude'] = $validado['longitude'] ?? $defaultLng;
        $validado['idTipo'] = 1;
        $validado['idUser'] = Auth::id();
        $validado['ativo'] = 1;
    
        $item = Item::create($validado);
        
        if ($request->hasFile('fotos')) {
            try {
                foreach ($request->file('fotos') as $foto) {
                    $caminho = $foto->store('itens', 'public');
                    $item->fotos()->create(['url' => $caminho]);
                }
            } catch (\Exception $e) {
                Log::error('Erro ao fazer upload de fotos', ['error' => $e->getMessage()]);
            }
        }
        
        return redirect()->route('achados.index')->with('success', 'Item cadastrado com sucesso!');
    }

    public function update($id)
    {
        $item = Item::findOrFail($id);
        
        // Verificar se o usuário é o proprietário do item
        if ($item->idUser !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
        
        $item->update(['ativo' => 0]);
        
        return redirect()->back()->with('success', 'Item marcado como resolvido!');
    }
}