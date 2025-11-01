# Documentação do Banco de Dados FlowPay

## Visão Geral

O sistema FlowPay é um sistema de pagamentos digitais que permite transferências entre usuários através de carteiras eletrônicas. O banco de dados foi projetado com foco em segurança avançada, auditoria completa e controle administrativo granular.

## Status do Deployment

✅ **Banco de dados implantado com sucesso**
- Database: `flowpay`
- Container: `mysql_server`
- Character Set: `utf8mb4`
- Collation: `utf8mb4_0900_ai_ci`
- Engine: `InnoDB`
- Usuário admin criado: `admin@flowpay.com`
- Sistema de dupla senha implementado

## Arquitetura do Banco

### Princípios de Design
- **Auditoria Completa**: Todas as operações críticas são registradas
- **Soft Delete**: Registros são marcados como deletados, não removidos fisicamente
- **Integridade Referencial**: Uso extensivo de chaves estrangeiras
- **Rastreabilidade**: Controle de quem criou, modificou ou deletou cada registro
- **Performance**: Índices estratégicos para consultas frequentes

---

## Estrutura das Tabelas

### 1. Tabela `users`
**Propósito**: Armazena informações dos usuários do sistema (pessoas físicas, jurídicas e administradores).

#### Campos:
| Campo | Tipo | Descrição | Justificativa |
|-------|------|-----------|---------------|
| `id` | INT AUTO_INCREMENT | Identificador único do usuário | Chave primária sequencial para performance |
| `dadopessoal` | VARCHAR(255) NOT NULL | Nome completo do usuário | Obrigatório para identificação e documentos |
| `document` | VARCHAR(14) NOT NULL UNIQUE | CPF/CNPJ do usuário (apenas números) | Identificação fiscal única, até 14 dígitos (CNPJ) |
| `username` | VARCHAR(100) NOT NULL UNIQUE | Nome de usuário único | Login alternativo ao email |
| `email` | VARCHAR(255) NOT NULL UNIQUE | Email de acesso | Login principal do sistema |
| `password` | VARCHAR(255) NOT NULL | Senha criptografada OpenSSL | Criptografia AES-128-CBC (reversível) |
| `password_encrypt` | LONGTEXT NOT NULL | Hash bcrypt da senha | Armazenamento seguro irreversível |
| `user_type` | ENUM('common', 'merchant', 'admin') | Tipo de usuário | Controle de perfis e permissões |
| `created_by` | INT NULL | Quem criou o registro | Auditoria - rastreamento de criação |
| `created_at` | TIMESTAMP | Data/hora de criação | Auditoria temporal |
| `updated_by` | INT NULL | Quem atualizou por último | Auditoria de modificações |
| `updated_at` | TIMESTAMP | Data/hora da última atualização | Auto-atualizada pelo MySQL |
| `deleted_by` | INT NULL | Quem deletou o registro | Soft delete - auditoria |
| `deleted_at` | TIMESTAMP NULL | Quando foi deletado | Soft delete - controle temporal |

#### Índices:
- `idx_document`: Busca rápida por CPF/CNPJ
- `idx_username`: Busca rápida por nome de usuário
- `idx_email`: Login rápido por email
- `idx_user_type`: Filtros por tipo de usuário
- `idx_created_by`, `idx_updated_by`, `idx_deleted_by`: Auditoria

#### Constraints:
- Documento, username e email únicos previnem duplicações
- Foreign keys de auditoria garantem integridade

#### Sistema de Dupla Criptografia:
**O FlowPay implementa segurança avançada com dupla criptografia:**

1. **Campo `password`** - OpenSSL AES-128-CBC (reversível)
   - Algoritmo: AES-128-CBC
   - Chave: `d5cf705155810666f7f3`
   - IV: `TkRUY3ExMEVuVGpi`
   - Uso: Descriptografia autorizada se necessário

2. **Campo `password_encrypt`** - bcrypt (irreversível)
   - Algoritmo: bcrypt com custo 12
   - Uso: Verificação de login segura
   - Função: `password_verify()` no PHP

**Vantagens:**
- Dupla camada de segurança
- Flexibilidade para auditoria autorizada
- Padrão da indústria (bcrypt)
- Possibilidade de recuperação controlada

---

### 2. Tabela `wallets`
**Propósito**: Carteiras eletrônicas dos usuários, uma por usuário, com controle rigoroso de saldo.

#### Campos:
| Campo | Tipo | Descrição | Justificativa |
|-------|------|-----------|---------------|
| `id` | INT AUTO_INCREMENT | Identificador da carteira | Chave primária |
| `user_id` | INT NOT NULL | Proprietário da carteira | Relacionamento com usuário |
| `balance` | DECIMAL(20,2) NOT NULL | Saldo atual | Precisão monetária expandida |
| `last_balance_change_created_by` | INT NULL | Quem fez a última alteração | Auditoria específica de saldo |
| `created_at` | TIMESTAMP | Criação da carteira | Registro temporal |
| `last_balance_change_updated_by` | INT NULL | Última modificação de saldo | Controle de alterações |
| `updated_at` | TIMESTAMP | Última atualização geral | Auto-atualização |
| `last_balance_change_deleted_by` | INT NULL | Reversão de saldo | Auditoria de estornos |
| `deleted_at` | TIMESTAMP NULL | Soft delete | Manutenção de histórico |

#### Design Decisions:
- **DECIMAL(20,2)**: Suporta valores até 999.999.999.999.999.999,99 (expandido para alta escala)
- **Uma carteira por usuário**: Simplifica controle e auditoria
- **Auditoria específica de saldo**: Campos dedicados para mudanças de valor
- **Cascade delete**: Se usuário é deletado, carteira também é
- **Soft delete simplificado**: Apenas `deleted_at`, sem `deleted_by` para otimização

---

### 3. Tabela `transactions`
**Propósito**: Registro de todas as transações financeiras entre usuários.

#### Campos:
| Campo | Tipo | Descrição | Justificativa |
|-------|------|-----------|---------------|
| `id` | INT AUTO_INCREMENT | ID único da transação | Chave primária |
| `sender_id` | INT NOT NULL | Usuário que envia | Origem da transação |
| `receiver_id` | INT NOT NULL | Usuário que recebe | Destino da transação |
| `amount` | DECIMAL(15,2) NOT NULL | Valor transferido | Precisão monetária |
| `status` | ENUM | Estado da transação | Controle do ciclo de vida |
| `external_authorization` | VARCHAR(255) NULL | Código de autorização externa | Integração com gateways |
| `notification_sent` | BOOLEAN | Notificação enviada | Controle de comunicação |
| `transaction_reference` | VARCHAR(100) UNIQUE | Referência única | Rastreamento externo |
| `reversed_created_by` | INT NULL | Quem reverteu | Auditoria de estornos |
| `created_at` | TIMESTAMP | Data da transação | Timestamp da operação |
| `reversed_updated_by` | INT NULL | Modificação de reversão | Controle de alterações |
| `updated_at` | TIMESTAMP | Última atualização | Auto-update |
| `reversed_deleted_by` | INT NULL | Exclusão de reversão | Auditoria completa |
| `reversed_at` | TIMESTAMP NULL | Quando foi revertida | Controle temporal |

#### Status da Transação:
- **pending**: Aguardando processamento
- **completed**: Finalizada com sucesso
- **failed**: Falhou por algum motivo
- **reversed**: Estornada/revertida

#### Business Rules (Constraints):
- `amount > 0`: Valores devem ser positivos
- `sender_id != receiver_id`: Não pode transferir para si mesmo

---

### 4. Tabela `audit_log`
**Propósito**: Log unificado de auditoria para todo o sistema, incluindo transações e operações administrativas.

#### Campos:
| Campo | Tipo | Descrição | Justificativa |
|-------|------|-----------|---------------|
| `id` | INT AUTO_INCREMENT | ID do log | Chave primária |
| `user_id` | INT NOT NULL | Quem executou a ação | Responsabilidade |
| `action` | VARCHAR(50) NOT NULL | Tipo de ação realizada | Categorização da operação |
| `target_table` | VARCHAR(50) NOT NULL | Tabela afetada | Contexto da operação |
| `target_id` | INT NOT NULL | Registro específico | Identificação precisa |
| `transaction_id` | INT NULL | ID da transação (se aplicável) | Link com transações |
| `previous_status` | ENUM | Status anterior (transações) | Estado antes da mudança |
| `new_status` | ENUM | Novo status (transações) | Estado após mudança |
| `old_values` | JSON NULL | Valores anteriores | Snapshot do estado anterior |
| `new_values` | JSON NULL | Novos valores | Snapshot do novo estado |
| `reason` | VARCHAR(100) NULL | Motivo da operação | Contexto business |
| `description` | TEXT NULL | Descrição detalhada | Informações adicionais |
| `ip_address` | VARCHAR(45) NULL | IP do usuário | Segurança e rastreamento |
| `user_agent` | TEXT NULL | Browser/app usado | Contexto técnico |
| `created_at` | TIMESTAMP | Quando ocorreu | Linha temporal |

#### Casos de Uso:
1. **Auditoria de Transações**: Mudanças de status, valores, reversões
2. **Auditoria Administrativa**: CRUDs em usuários, carteiras
3. **Compliance**: Relatórios regulatórios e investigações
4. **Debugging**: Rastreamento de problemas do sistema

---

### 5. Tabela `admin_rules`
**Propósito**: Controle de permissões administrativas usando tipo SET para eficiência.

#### Campos:
| Campo | Tipo | Descrição | Justificativa |
|-------|------|-----------|---------------|
| `id` | INT AUTO_INCREMENT | ID da regra | Chave primária |
| `user_id` | INT NOT NULL UNIQUE | Admin que tem as permissões | Um registro por admin |
| `permissions` | SET | Conjunto de permissões | Múltiplas permissões em um campo |

#### Permissões Disponíveis:
| Permissão | Descrição | Uso |
|-----------|-----------|-----|
| `general` | Acesso total ao sistema | Super admin |
| `listing` | Visualizar listas | Consultas |
| `new` | Criar novos registros | Formulários de criação |
| `edit` | Modificar registros | Formulários de edição |
| `remove` | Deletar registros | Soft delete |
| `visualize` | Ver detalhes | Views de visualização |
| `dashboard` | Acessar painel principal | Home administrativa |

#### Por que SET ao invés de tabela normalizada:
- **Performance**: Uma consulta retorna todas as permissões
- **Simplicidade**: Menos JOINs, código mais limpo
- **Validação**: MySQL valida automaticamente os valores
- **Eficiência**: Menos registros na base

---

### 6. Tabela `recovery`
**Propósito**: Sistema de recuperação de senhas e usuários com tokens seguros.

#### Campos:
| Campo | Tipo | Descrição | Justificativa |
|-------|------|-----------|---------------|
| `id` | INT AUTO_INCREMENT | ID único da recuperação | Chave primária |
| `user_id` | INT NOT NULL | Usuário que solicita recuperação | Vinculação com usuário |
| `token` | VARCHAR(255) NOT NULL UNIQUE | Token único de recuperação | Segurança da operação |
| `temp_password` | VARCHAR(255) NULL | Senha temporária | Recuperação de senha |
| `temp_user` | VARCHAR(100) NULL | Usuário temporário | Recuperação de username |
| `recovery_type` | ENUM('password', 'username', 'both') | Tipo de recuperação | Controle do processo |
| `expires_at` | TIMESTAMP NOT NULL | Data de expiração do token | Segurança temporal |
| `applied_at` | TIMESTAMP NULL | Quando foi aplicada | Controle de uso único |

#### Business Rules:
- Tokens expiram automaticamente por segurança
- Aplicação única por token
- Tipos diferentes de recuperação conforme necessidade

---

### 7. Tabela `notifications`
**Propósito**: Sistema completo de notificações com integração a APIs externas.

#### Campos:
| Campo | Tipo | Descrição | Justificativa |
|-------|------|-----------|---------------|
| `id` | INT AUTO_INCREMENT | ID único da notificação | Chave primária |
| `user_id` | INT NOT NULL | Usuário destinatário | Vinculação com usuário |
| `transaction_id` | INT NULL | Transação relacionada | Link com operações financeiras |
| `notification_type` | ENUM | Tipo de notificação | Categorização da mensagem |
| `title` | VARCHAR(255) NOT NULL | Título da notificação | Identificação rápida |
| `message` | TEXT NOT NULL | Conteúdo da mensagem | Informação completa |
| `sent_via` | ENUM('email', 'sms', 'push', 'webhook') | Canal de envio | Controle do meio de comunicação |
| `external_api_url` | VARCHAR(500) NULL | URL da API externa | Integração com serviços externos |
| `external_response` | JSON NULL | Resposta da API | Log de integração |
| `sent_at` | TIMESTAMP NULL | Data de envio | Controle temporal |
| `read_at` | TIMESTAMP NULL | Data de leitura | Confirmação de recebimento |
| `retry_count` | INT DEFAULT 0 | Tentativas de envio | Controle de reenvios |
| `max_retries` | INT DEFAULT 3 | Máximo de tentativas | Limitação de tentativas |
| `status` | ENUM('pending', 'sending', 'sent', 'failed', 'read') | Status da notificação | Controle do ciclo de vida |
| Campos de auditoria | TIMESTAMP/INT | created_by, updated_by, deleted_by, etc. | Rastreamento completo |

#### Tipos de Notificação:
- `transaction_sent`: Transação enviada
- `transaction_received`: Transação recebida  
- `transaction_failed`: Transação falhou
- `transaction_reversed`: Transação estornada
- `account_created`: Conta criada
- `password_changed`: Senha alterada
- `login_alert`: Alerta de login
- `balance_low`: Saldo baixo
- `system_maintenance`: Manutenção do sistema

#### Integração com APIs:
- **URL configurável** para cada notificação
- **Resposta JSON** armazenada para auditoria
- **Sistema de retry** com limite de tentativas
- **Múltiplos canais** (email, SMS, push, webhook)

---

## Relacionamentos

### Diagrama Conceitual:
```
users (1) ←→ (1) wallets
users (1) ←→ (n) transactions [sender]
users (1) ←→ (n) transactions [receiver]
users (1) ←→ (n) audit_log
users (1) ←→ (0,1) admin_rules
transactions (1) ←→ (n) audit_log
```

### Integridade Referencial:
- **CASCADE DELETE**: `wallets.user_id`, `admin_rules.user_id`
- **SET NULL**: Todos os campos de auditoria (preserva histórico)

---

## Estratégias de Performance

### Indexação:
1. **Índices Únicos**: Previnem duplicações (email, document, transaction_reference)
2. **Índices de Busca**: Campos frequentemente consultados
3. **Índices Compostos**: Para consultas específicas (target_table + target_id)
4. **Índices de Auditoria**: Para relatórios administrativos

### Otimizações:
- Tipo SET para permissões reduz número de registros
- DECIMAL para precisão monetária
- TIMESTAMP com auto-update
- JSON para flexibilidade em audit_log

---

## Segurança

### Auditoria Completa:
- Todo CRUD é rastreado
- Soft delete preserva histórico
- IP e User-Agent para investigações

### Controle de Acesso:
- Permissões granulares via SET
- Tipos de usuário bem definidos
- Foreign keys garantem integridade

### Integridade de Dados:
- Constraints impedem transações inválidas
- Unique keys previnem duplicações
- Validação automática de ENUMs/SETs

---

## Dados Iniciais

O banco de dados inclui 7 usuários pré-definidos com dados da API MockAPI integrados.

### Usuários Cadastrados
**Todos com dupla criptografia implementada:**

| ID | Username | Nome | Tipo | Senha Original | Email |
|----|----------|------|------|----------------|-------|
| 1 | admin | Administrador do Sistema | admin | admin123 | admin@flowpay.com |
| 2 | ronaldo_silva | Ronaldo Ferreira da Silva | common | ronaldo123 | koronaldo@gmail.com |
| 3 | ecc_servicos | ECC Serviços Técnicos | merchant | ecc123 | ronaldo@eccreguladora.com.br |
| 4 | daniel_lopes | Daniel Lopes | common | daniel123 | daniel@lopes.com.br |
| 5 | lojinha | Lojinha | merchant | lojinha123 | contato@lojinha.com.br |
| 6 | julio_ramos | Julio Cesar Santos Ramos | common | cliente1123 | julio@email.com.br |
| 7 | comercio_adm | Comercio Adm Ltda | merchant | cliente2123 | contato@comercioadm.com.br |

### Carteiras Criadas
**Saldos iniciais baseados na API:**
- Usuários com saldos variados (R$ 8,00 a R$ 213.042,00)
- Carteira única por usuário
- Histórico de transações entre usuários

### Permissões do Administrador Inicial
**Inserido automaticamente na tabela `admin_rules`:**

| Campo | Valor | Descrição |
|-------|-------|-----------|
| `user_id` | 1 | Referência ao admin criado |
| `permissions` | "general" | Acesso total ao sistema |

### APIs Integradas
**Dados obtidos das seguintes APIs:**
- **API de Autenticação:** `https://66ad1f3cb18f3614e3b478f5.mockapi.io/v1/auth`
- **API de Envio:** `https://66ad1f3cb18f3614e3b478f5.mockapi.io/v1/send`

### Configuração de Timezone
**Todos os timestamps em GMT-3 (Brasil):**
```sql
SET GLOBAL time_zone = '-03:00';
SET time_zone = '-03:00';
```

**⚠️ Notas de Segurança**: 
- ✅ **Dupla criptografia implementada** (OpenSSL + bcrypt)
- ✅ **Senhas seguras** com hash irreversível  
- ✅ **Documentos limpos** (apenas números, sem formatação)
- ✅ **Timezone padronizado** (GMT-3 brasileiro)
- 🔄 **Alterar credenciais padrão** em produção

---

## Evolução e Manutenção

### Escalabilidade:
- Estrutura permite particionamento por data (audit_log)
- Índices otimizam consultas frequentes
- JSON permite evolução sem ALTER TABLE

### Monitoramento:
- audit_log permite tracking completo
- Campos de timestamp para análise temporal
- Performance metrics via índices

### Backup/Recovery:
- Soft delete facilita recuperação
- Audit trail permite rebuild de estado
- Relacionamentos preservam integridade

---

## Processo de Deployment

### Correções Realizadas Durante a Implantação:

#### 1. **Problema de Sintaxe SQL**
- **Erro**: Vírgula extra na definição da tabela `wallets`
- **Solução**: Remoção da vírgula desnecessária no final dos índices
- **Impacto**: Prevenção de erro de sintaxe MySQL

#### 2. **Foreign Key Inválida**
- **Erro**: Referência a campo inexistente `last_balance_changed_deleted_by`
- **Problema**: Inconsistência de nomenclatura (change vs changed)
- **Solução**: Remoção da foreign key duplicada e incorreta
- **Decisão**: Manter apenas campos necessários para auditoria

#### 3. **Otimização da Tabela admin_rules**
- **Evolução**: De ENUM normalizado para SET desnormalizado
- **Justificativa**: Melhor performance para configurações simples
- **Resultado**: Redução de registros e consultas mais eficientes

### Status Final do Deployment:
✅ **Todas as tabelas criadas com sucesso**  
✅ **Foreign keys configuradas corretamente**  
✅ **Índices otimizados implementados**  
✅ **Dados iniciais inseridos (admin + permissões)**  
✅ **Estrutura de auditoria implementada**  

### Ambiente:
- **Container**: `mysql_server` (Docker)
- **Database**: `flowpay`
- **Versão MySQL**: Baseada na imagem `zezinho2511/mysql`
- **Charset**: UTF8MB4 (suporte a emojis)
- **Timezone**: GMT-3 (America/Sao_Paulo)
- **Senha MySQL**: `Jlbs25!!89`

### Comandos de Gerenciamento:
```bash
# Configurar timezone
docker exec mysql_server mysql -uroot -p"Jlbs25!!89" -e "SET GLOBAL time_zone = '-03:00';"
```

---

## Conclusão

O banco de dados FlowPay está **totalmente funcional e operacional**. A estrutura implementada garante:

- ✅ **Integridade dos dados** através de constraints e foreign keys
- ✅ **Auditoria completa** de todas as operações críticas  
- ✅ **Escalabilidade** através de design otimizado
- ✅ **Performance** com indexação estratégica
- ✅ **Manutenibilidade** com documentação completa

A arquitetura do banco está sólida e pronta para suportar as operações do sistema de pagamentos FlowPay.
