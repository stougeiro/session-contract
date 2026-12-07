[English](README.md) | [Português](README.pt.md)

![PHP](https://img.shields.io/badge/PHP-%20^8.3-777BB4)
![PHPStan-Level](https://img.shields.io/badge/PHPStan-Level%209-224488)
![License](https://img.shields.io/badge/License-MIT-777)

# Session Contract

Interfaces mínimas e independentes de framework para tratar dados de sessão e
mensagens flash em PHP. Projetadas para funcionar perfeitamente em ambientes
tradicionais PHP-FPM e em servidores persistentes como Swoole, permitindo
tratamento de sessão plugável e independente de armazenamento sem atrito.

## ✨ Recursos

- **Interfaces essenciais**
  Define apenas os contratos centrais para sessão e mensagens flash.

- **Agnóstico de framework**
  Pode ser usado em qualquer aplicação PHP, independentemente de framework ou
  arquitetura.

- **Agnóstico de armazenamento**
  Funciona com qualquer backend: arquivos, bancos, Redis, Swoole\Table ou
  drivers customizados.

- **Agnóstico de runtime**
  Compatível com PHP-FPM, Swoole, RoadRunner, aplicações CLI e outros runtimes.

- **Comportamento previsível**
  Interfaces claras e mínimas que evitam efeitos colaterais ocultos.

- **Integração simples**
  Fácil de implementar e plugar em containers, routers ou pipelines de
  middleware existentes.

---

## 📦 Instalação

Instale via Composer:

```bash
composer require stougeiro/session-contract
```

## 🔧 Implementações

Abaixo está uma lista de implementações conhecidas mantidas pela comunidade.

- `stougeiro/session`
  Repositório: https://github.com/stougeiro/session

---

## 🧠 Por quê?

Este pacote fornece contratos mínimos e independentes de framework para sessão e
mensagens flash em PHP. Ele existe para dar aos desenvolvedores total liberdade
para implementar a lógica de sessão conforme as necessidades da aplicação — seja
com PHP-FPM, Swoole, RoadRunner ou qualquer outro runtime.

Ao definir apenas as interfaces essenciais, este pacote permite:
- desacoplamento completo entre código da aplicação e armazenamento de sessão
- ciclos de vida de sessão customizados
- backends plugáveis (arquivos, SQLite, Redis, Swoole\Table, bancos etc.)
- integração com qualquer container ou router
- comportamento previsível de mensagens flash
- arquitetura limpa sem lock-in de framework

Em resumo:
- Você escolhe como as sessões funcionam.
- Este pacote define apenas o contrato.

---

## 🤝 Contribuições

Contribuições são bem-vindas.
Sinta-se à vontade para abrir issues ou enviar pull requests.

<br>

[<img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" width="170"/>](https://www.buymeacoffee.com/stougeiro)
