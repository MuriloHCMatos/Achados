<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class PerdidosController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query()->with('fotos');
        
        // Coordenadas padrão via Facade Config (resolve o falso positivo do linter)
        /** @var float $defaultLat */
        $defaultLat = Config::get('geolocation.default_latitude', -20.53667);
        /** @var float $defaultLng */
        $defaultLng = Config::get('geolocation.default_longitude', -47.4059039);

        // Preferir localização do usuário (via Geolocation API do navegador)
        // Se não disponível, usar fallback do config
        $latitude = $request->lat ?? $defaultLat;
        $longitude = $request->lon ?? $defaultLng;
        
        // Validar que são números válidos
        if (!is_numeric($latitude) || !is_numeric($longitude)) {
            $latitude = $defaultLat;
            $longitude = $defaultLng;
        }
        
        $query->selectRaw("
            itens.*, 
            (6371 * acos(cos(radians(?)) * cos(radians(latitude)) 
            * cos(radians(longitude) - radians(?)) 
            + sin(radians(?)) * sin(radians(latitude)))) AS distancia", [$latitude, $longitude, $latitude])
            ->orderBy('distancia')
            ->where('idTipo', 2)
            ->where('ativo', 1);

        $itens = $query->get();

        return view('itens.list-itens', [
            'title' => 'Perdidos',
            'title_lower' => 'perdidos',
            'itens' => $itens,
            'user_latitude' => $latitude,
            'user_longitude' => $longitude
        ]);
    }

    public function create()
    {
        return view('itens.create-itens', 
        [
            'title' => 'Cadastro de perdidos',
            'type_lower' => 'perdidos'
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
        
        /** @var float $defaultLat */
        $defaultLat = Config::get('geolocation.default_latitude', -20.53667);
        /** @var float $defaultLng */
        $defaultLng = Config::get('geolocation.default_longitude', -47.4059039);

        $validado['latitude'] = $validado['latitude'] ?? $defaultLat;
        $validado['longitude'] = $validado['longitude'] ?? $defaultLng;
        $validado['idTipo'] = 2;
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
        
        return redirect()->route('perdidos.index')->with('success', 'Item cadastrado com sucesso!');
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