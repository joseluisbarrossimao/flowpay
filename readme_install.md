# FlowPay - Sistema de Pagamento Simplificado

Sistema de pagamento simplificado desenvolvido como desafio técnico para vaga em Chapecó.

## 📋 Pré-requisitos

- [Docker](https://www.docker.com/get-started) instalado
- [Docker Compose](https://docs.docker.com/compose/install/) instalado
- Git instalado

## 🚀 Instalação e Configuração

### 1. Clone o repositório
```bash
git clone <url-do-repositorio>
cd teste_chapeco
```

### 2. Suba os containers Docker
```bash
docker-compose up -d
```

Este comando irá inicializar:
- **MySQL Server** (Porta 3306)
- **PHP Server** (Porta 8080) 
- **Nginx Server** (Porta 8000)

### 3. Configure o banco de dados

⚠️ **IMPORTANTE**: Após subir os containers, você deve executar os comandos do arquivo `docker_commands.txt` para configurar o banco de dados.

Execute os seguintes comandos na sequência:

```bash
# 1. Configurar timezone do MySQL
docker exec mysql_server mysql -uroot -p"Jlbs25!!89" -e "SET GLOBAL time_zone = '-03:00';"

# 2. Copiar arquivo SQL para o container
docker cp application\config\database\init.sql mysql_server:/var/db/database.sql

# 3. Executar o script de inicialização do banco
docker exec -i mysql_server sh -c 'exec mysql -uroot -p"$MYSQL_ROOT_PASSWORD" --database="$MYSQL_DATABASE" < /var/db/database.sql'
```

### 4. Instalar dependências PHP

```bash
# Entrar no container PHP
docker exec -it php_server bash

# Instalar dependências do Composer
composer install

# Sair do container
exit
```

## 🌐 Acessos

Após a instalação completa:

- **Aplicação Web**: http://localhost:8000
- **MySQL**: localhost:3306
  - Database: `flowpay`
  - Usuário: `root` 
  - Senha: `Jlbs25!!89`

## 🏗️ Estrutura do Projeto

```
├── application/           # Código fonte da aplicação
│   ├── src/              # Controllers, Models e Views
│   ├── public/           # Assets públicos (CSS, JS)
│   ├── config/           # Configurações e banco de dados
│   └── tests/            # Testes automatizados
├── docker/               # Configurações Docker
│   ├── mysql/           # Configuração MySQL
│   ├── nginx/           # Configuração Nginx  
│   └── php/             # Configuração PHP
└── docker-compose.yml    # Orquestração dos containers
```

## 🧪 Executando Testes

```bash
# Entrar no container PHP
docker exec -it php_server bash

# Executar todos os testes
composer test

# Executar testes específicos
./vendor/bin/phpunit tests/Unit/
./vendor/bin/phpunit tests/Integration/
./vendor/bin/phpunit tests/Feature/
```

## 🔧 Comandos Úteis

### Parar os containers
```bash
docker-compose down
```

### Reiniciar os containers
```bash
docker-compose restart
```

### Ver logs dos containers
```bash
# Todos os containers
docker-compose logs

# Container específico
docker-compose logs mysql
docker-compose logs php
docker-compose logs nginx
```

### Acessar containers
```bash
# Container PHP
docker exec -it php_server bash

# Container MySQL
docker exec -it mysql_server mysql -uroot -p"Jlbs25!!89" flowpay
```

## 🗂️ Informações do Banco de Dados

O sistema utiliza as seguintes tabelas principais:

- **users**: Usuários do sistema (common, merchant, admin)
- **wallets**: Carteiras dos usuários
- **transactions**: Transações financeiras
- **notifications**: Notificações do sistema
- **recoveries**: Recuperação de senhas

## 🛠️ Desenvolvimento

### Frameworks e Bibliotecas
- **Framework**: FlowCore (framework próprio)
- **PHP**: >= 8.1
- **Validação**: Respect/Validation
- **UUID**: Ramsey/UUID
- **Environment**: vlucas/phpdotenv

### Qualidade de Código
- **PHPUnit**: Testes automatizados
- **PHPStan**: Análise estática
- **PHP_CodeSniffer**: Padrão de código
- **PHPMD**: Detector de bagunça
- **PHP-CS-Fixer**: Correção automática de estilo

## 📝 Sobre o Desafio

Este projeto foi desenvolvido como resposta ao desafio técnico que solicitava:

### Requisitos Implementados
- ✅ Cadastro de usuários (comuns e lojistas) com validação única de CPF/CNPJ e e-mail
- ✅ Transferências de dinheiro com validação de tipos de usuário
- ✅ Validação de saldo antes das transferências
- ✅ Consulta a serviço externo autorizador
- ✅ Transações reversíveis em caso de inconsistência
- ✅ Sistema de notificações por e-mail/SMS

### Diferenciais Implementados
- ✅ Uso de Docker para containerização
- ✅ Testes unitários, de integração e feature
- ✅ Design Patterns aplicados
- ✅ Aderência às PSRs
- ✅ Aplicação dos princípios SOLID
- ✅ Tratamento adequado de erros
- ✅ Modelagem de dados consistente
- ✅ Arquitetura escalável e manutenível

## 📞 Suporte

Em caso de problemas na instalação:

1. Verifique se o Docker está rodando
2. Confirme que as portas 3306, 8000 e 8080 estão livres
3. Execute os comandos do `docker_commands.txt` na sequência correta
4. Verifique os logs com `docker-compose logs`

---

**Desenvolvido por**: José Luis  
**Email**: joselbsimao18@yahoo.com.br  
**Licença**: MIT