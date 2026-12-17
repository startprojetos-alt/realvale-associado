# Publicar a API do app Realvale num servidor novo

Tudo roda em Docker: a API (Laravel), o banco MySQL e o Caddy, que emite e renova
sozinho o certificado HTTPS. Os arquivos enviados pelo app (fotos, áudio, BO) e o
banco ficam em volumes, então sobrevivem a reinícios e atualizações.

## 1. O que contratar

- **Servidor (VPS)** com Ubuntu 24.04, 2 GB de RAM, 1 ou 2 vCPU e 40 GB de disco.
  De preferência com datacenter em São Paulo (menor atraso para o app). Exemplos:
  Hostinger VPS, DigitalOcean, Vultr, Magalu Cloud, AWS Lightsail.
- **Um subdomínio** apontando para o IP do servidor, por exemplo
  `api.realvale.com.br`. No painel de DNS do domínio, crie um registro **A** com
  esse nome e o IP do servidor.

## 2. Instalar (uma vez)

Entre no servidor por SSH como root (ou com sudo) e rode:

```bash
apt-get update && apt-get install -y git
git clone https://github.com/startprojetos-alt/realvale-associado.git realvale
cd realvale/api
sudo bash deploy/instalar.sh api.realvale.com.br
```

O repositório é privado: o `git clone` pede usuário do GitHub e, como senha, um
token de acesso (GitHub > Settings > Developer settings > Fine-grained tokens,
só leitura de conteúdo deste repositório).

O script:

1. instala o Docker;
2. libera só as portas 22, 80 e 443 no firewall;
3. cria o `.env` com chave e senha do banco aleatórias e pergunta o token, o
   usuário e a senha do SGA (eles ficam só nesse arquivo, com permissão 600);
4. sobe API, banco e HTTPS, e roda as migrações do banco;
5. agenda o backup diário às 03:00 (pasta `backups/`, guarda 14 dias).

Teste: `curl -s -o /dev/null -w '%{http_code}\n' https://api.realvale.com.br/api/app/me`
deve responder `401` (a API está no ar e pedindo login).

## 3. Ligar o app na API

No app (`app/`), defina a URL antes do build:

```bash
EXPO_PUBLIC_API_URL=https://api.realvale.com.br/api/app
```

## 4. Dia a dia

| Tarefa | Comando (dentro de `realvale/api`) |
|---|---|
| Atualizar para a versão nova | `sudo bash deploy/atualizar.sh` |
| Ver os logs | `sudo docker compose -f docker-compose.prod.yml logs -f api` |
| Backup manual | `sudo bash deploy/backup.sh` |
| Reiniciar | `sudo docker compose -f docker-compose.prod.yml restart` |
| Trocar credencial do SGA | editar `.env` e rodar `sudo docker compose -f docker-compose.prod.yml up -d` |

Copie a pasta `backups/` para fora do servidor de vez em quando (ou ative o backup
automático do provedor da VPS).

## 5. Pendências antes de abrir para todos os associados

- Preencher `SGA_ATENDIMENTO_*` no `.env` com os códigos de tipo, departamento e
  situação de atendimento do SGA, para que reclamações e assistências também
  entrem no SGA.
- Trocar o usuário do SGA pelo usuário definitivo de integração quando a Hinova
  liberar.
