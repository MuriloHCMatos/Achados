# Sistema de Geolocalização

Este documento explica como funciona o sistema de geolocalização utilizado no projeto **Sistema de Achados e Perdidos por Proximidade**.

O objetivo é exibir primeiro os itens que estão mais próximos do usuário, tornando a busca mais rápida e eficiente.

---

# Como funciona

O sistema utiliza coordenadas geográficas (latitude e longitude) para calcular a distância entre o usuário e os itens cadastrados.

Para garantir que sempre exista uma localização disponível, foi implementada uma estratégia com três níveis de prioridade.

## 1. Localização pelo navegador

Sempre que possível, o sistema solicita ao navegador a localização atual do usuário utilizando a **HTML5 Geolocation API**.

Se a permissão for concedida, essas coordenadas são utilizadas para calcular a distância até cada item cadastrado.

---

## 2. Endereço salvo no perfil

Caso o usuário não permita o acesso ao GPS, o sistema utiliza automaticamente as coordenadas do endereço salvo em seu perfil.

Essas coordenadas são obtidas durante o cadastro ou edição do endereço utilizando a API do **OpenStreetMap (Nominatim)**.

---

## 3. Localização padrão

Se nenhuma das opções anteriores estiver disponível, o sistema utiliza uma localização padrão configurada na aplicação.

As coordenadas podem ser alteradas no arquivo:

```php
config/geolocation.php
```

Exemplo:

```php
'default_latitude' => env('DEFAULT_LATITUDE', -20.539525),
'default_longitude' => env('DEFAULT_LONGITUDE', -47.4039499),
```

Também podem ser definidas no arquivo `.env`:

```env
DEFAULT_LATITUDE=-20.539525
DEFAULT_LONGITUDE=-47.4039499
```

---

# Fluxo da aplicação

## Dashboard

Ao acessar o dashboard, o usuário pode escolher visualizar os itens perdidos ou encontrados.

Quando um desses botões é acionado, o JavaScript tenta obter a localização atual do navegador.

Se conseguir, as coordenadas são enviadas para a rota através da URL:

```
/achados?lat=-20.53&lon=-47.40
```

---

## Listagem dos itens

Na página de listagem:

- verifica se existem coordenadas na URL;
- caso existam, elas são utilizadas para calcular a distância;
- caso não existam, uma nova tentativa de obter a localização é realizada;
- se ainda assim não houver coordenadas, o sistema utiliza a localização padrão.

Além disso, um aviso informa ao usuário se os resultados estão sendo exibidos utilizando sua localização atual ou a localização padrão.

---

## Backend

Os controllers recebem as coordenadas enviadas pela interface.

Esses valores são utilizados em uma consulta SQL que calcula a distância entre o usuário e cada item utilizando a **fórmula de Haversine**.

Após o cálculo, os registros são retornados ordenados do mais próximo para o mais distante.

---

# Tecnologias utilizadas

- Laravel
- MySQL
- HTML5 Geolocation API
- OpenStreetMap (Nominatim)

---

# Vantagens da solução

- Não depende de serviços pagos.
- Não utiliza Google Maps.
- Funciona em qualquer navegador moderno.
- Possui mecanismo de fallback caso a localização não possa ser obtida.
- Mantém uma boa experiência para o usuário mesmo quando o GPS está indisponível.

---

# Requisitos

Para utilizar a localização em tempo real, o navegador deve:

- oferecer suporte à HTML5 Geolocation API;
- possuir permissão para acessar a localização do usuário;
- utilizar HTTPS em ambiente de produção (em localhost o HTTP também funciona).

---

# Testando o sistema

Executando a aplicação localmente:

```bash
php artisan serve
```

Acesse:

```
http://localhost:8000/achados
```

Também é possível testar manualmente informando coordenadas na URL:

```
http://localhost:8000/achados?lat=-20.5395&lon=-47.4039
```

---

# Estrutura relacionada

```
config/
└── geolocation.php

app/
└── Http/
    └── Controllers/

resources/
├── views/dashboard.blade.php
└── views/itens/list-itens.blade.php
```
