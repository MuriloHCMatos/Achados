# Sistema de Geolocalização - Achados e Perdidos

## 📍 Como Funciona

O sistema utiliza a **Geolocation API do navegador** (nativa, sem custo) para obter a localização do usuário em tempo real.

### Fluxo:

1. **Dashboard** (`resources/views/dashboard.blade.php`)
   - Usuário clica em "Explorar Achados" ou "Explorar Perdidos"
   - JavaScript intercepta o clique e obtém a localização via Geolocation API
   - URL é redirecionada com parâmetros: `?lat=X.XX&lon=Y.YY`

2. **Listagem de Itens** (`resources/views/itens/list-itens.blade.php`)
   - Página carrega e verifica se tem `lat` e `lon` na URL
   - Se não tem, tenta obter automaticamente via Geolocation API
   - Se conseguir, redireciona com coordenadas
   - Banner mostra status: ✓ Usando sua localização OU Usando localização padrão
   - Usuário pode clicar em "Atualizar" para obter localização novamente

3. **Backend** (`AchadosController::index()` / `PerdidosController::index()`)
   - Recebe `lat` e `lon` como query parameters
   - Usa essas coordenadas para calcular distâncias via SQL (fórmula de Haversine)
   - Se não receber coordenadas, usa fallback: `config('geolocation.default_latitude/longitude')`
   - Retorna itens ordenados por distância

### Configuração

**Arquivo:** `config/geolocation.php`

```php
'default_latitude' => env('DEFAULT_LATITUDE', -20.539525),
'default_longitude' => env('DEFAULT_LONGITUDE', -47.4039499),
```

**No .env:**
```
DEFAULT_LATITUDE=-20.539525
DEFAULT_LONGITUDE=-47.4039499
```

### Benefícios

✅ **Sem custos** - Usa API nativa do navegador, não paga Google Maps
✅ **Privado** - Localização fica no navegador, não é enviada para servidor a menos que o usuário clique
✅ **Rápido** - Sem dependência de APIs externas
✅ **Fallback** - Se usuário recusar, usa localização padrão
✅ **Cross-browser** - Funciona em Chrome, Firefox, Safari, Edge, Mobile browsers

### Requisitos

- Navegador moderno com suporte a Geolocation API (praticamente todos)
- HTTPS (obrigatório em produção; HTTP funciona em localhost)
- Permissão do usuário (browser pede permissão na primeira vez)

### Permissões do Browser

Quando o usuário acessa "Explorar Achados/Perdidos":

1. Browser exibe prompt: "Este site quer acessar sua localização"
2. Opções: "Permitir" | "Bloquear" | "Perguntar sempre"
3. Se "Permitir": localização é obtida e usada
4. Se "Bloquear": fallback para localização padrão

Usuário pode mudar isso depois em:
- **Chrome**: ⚙️ Configurações → Privacidade → Permissões de sites
- **Firefox**: ☰ Menu → Preferências → Privacidade → Permissões
- **Safari**: Preferências → Segurança

### Testando Localmente

```bash
# HTTP (localhost funciona sem HTTPS)
http://localhost:8000/achados

# Com parâmetros manuais
http://localhost:8000/achados?lat=-20.5&lon=-47.4
```

### Debugging

Abra o DevTools (F12) e veja:

```javascript
// No console:
navigator.geolocation.getCurrentPosition(
    pos => console.log(pos.coords),
    err => console.error(err)
);
```

### Possíveis Problemas

| Problema | Solução |
|----------|---------|
| "Localização não disponível" | Verificar permissões do browser, ativar GPS do dispositivo |
| Valores `lat/lon` sempre iguais | Browser está em modo "geolocation offline", tentar atualizar |
| Não pede permissão | Já foi bloqueada antes, resetar em Configurações |
| Funciona no PC mas não no celular | Ativar GPS, esperar calibração do A-GPS |

### Próximos Passos (Opcional)

- Adicionar mapa visual com marcadores dos itens (Leaflet + OpenStreetMap)
- Permitir usuário escolher raio de busca
- Caching de localização (evitar pedir muitas vezes)
- Notificações push para novos itens perto do usuário

