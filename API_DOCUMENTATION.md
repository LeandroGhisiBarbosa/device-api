# API de Gerenciamento de Dispositivos Móveis

API REST para gerenciamento de dispositivos móveis desenvolvida em Laravel.

## 📱 Sobre o Projeto

Esta API permite o gerenciamento completo de dispositivos móveis com autenticação de usuário, incluindo operações CRUD, filtros, paginação e soft delete.

**Desenvolvido para:** SNAPBOT GESTÃO E COMUNICAÇÃO LTDA.  
**CNPJ:** 26.589.136/0001-72  
**Endereço:** RUA NÉO ALVES MARTINS, 3105 - 87013060, ZONA 01, MARINGÁ, PR

## 🚀 Características

- ✅ CRUD completo de dispositivos móveis
- ✅ Autenticação com Laravel Sanctum
- ✅ Soft Delete implementado
- ✅ Filtros por status de uso, localização e data
- ✅ Ordenação personalizável
- ✅ Paginação
- ✅ Validações completas
- ✅ Testes unitários com PHPUnit
- ✅ Documentação Swagger
- ✅ Implementação **SEM Eloquent ORM** (conforme requisito)

## 📋 Pré-requisitos

- PHP 8.2+
- Composer
- Laravel 11.x
- SQLite/MySQL/PostgreSQL

## ⚙️ Instalação

1. **Clone o repositório:**
```bash
git clone [url-do-repositorio]
cd novo-projeto-laravel
```

2. **Instale as dependências:**
```bash
composer install
```

3. **Configure o ambiente:**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Execute as migrations:**
```bash
php artisan migrate
```

5. **Popule o banco com dados de exemplo (opcional):**
```bash
php artisan db:seed --class=DeviceSeeder
```

6. **Inicie o servidor:**
```bash
php artisan serve
```

## 📚 Documentação da API

### 🔐 Autenticação

#### Registrar usuário
```http
POST /api/register
Content-Type: application/json

{
    "name": "João Silva",
    "email": "joao@exemplo.com",
    "password": "senha123",
    "password_confirmation": "senha123"
}
```

#### Login
```http
POST /api/login
Content-Type: application/json

{
    "email": "joao@exemplo.com",
    "password": "senha123"
}
```

#### Logout
```http
POST /api/logout
Authorization: Bearer {token}
```

### 📱 Dispositivos

Todas as rotas de dispositivos requerem autenticação via Bearer Token.

#### Listar dispositivos
```http
GET /api/devices?page=1&per_page=15&in_use=1&location=Escritório&date_from=2023-01-01&date_to=2023-12-31&order_by=name&order_direction=asc
Authorization: Bearer {token}
```

**Parâmetros de filtro:**
- `page`: Número da página (padrão: 1)
- `per_page`: Itens por página (padrão: 15)
- `in_use`: Filtro por status de uso (true/false)
- `location`: Filtro por localização (busca parcial)
- `date_from`: Data inicial para filtro de compra
- `date_to`: Data final para filtro de compra
- `order_by`: Campo para ordenação (name, location, purchase_date, in_use, created_at)
- `order_direction`: Direção da ordenação (asc/desc)

#### Criar dispositivo
```http
POST /api/devices
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "iPhone 15",
    "location": "Escritório",
    "purchase_date": "2023-09-15",
    "in_use": false
}
```

#### Visualizar dispositivo
```http
GET /api/devices/{id}
Authorization: Bearer {token}
```

#### Atualizar dispositivo
```http
PUT /api/devices/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
    "name": "iPhone 15 Pro",
    "location": "Escritório Principal",
    "purchase_date": "2023-09-15",
    "in_use": true
}
```

#### Excluir dispositivo (Soft Delete)
```http
DELETE /api/devices/{id}
Authorization: Bearer {token}
```

#### Alternar status de uso
```http
PATCH /api/devices/{id}/use
Authorization: Bearer {token}
```

## 🗃️ Estrutura do Banco de Dados

### Tabela: devices
| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | bigint | Chave primária |
| name | varchar(255) | Nome do dispositivo |
| location | varchar(255) | Localização do dispositivo |
| purchase_date | date | Data de compra |
| in_use | boolean | Se está em uso |
| user_id | bigint | Chave estrangeira para usuário |
| created_at | timestamp | Data de criação |
| updated_at | timestamp | Data de atualização |
| deleted_at | timestamp | Data de exclusão (soft delete) |

## ✅ Validações

### Criação/Atualização de Dispositivos
- **name**: Obrigatório, string, máximo 255 caracteres
- **location**: Obrigatório, string, máximo 255 caracteres
- **purchase_date**: Obrigatório, data válida, não pode ser futura
- **in_use**: Opcional, booleano (padrão: false)

### Registro de Usuário
- **name**: Obrigatório, string, máximo 255 caracteres
- **email**: Obrigatório, email válido, único
- **password**: Obrigatório, mínimo 8 caracteres, confirmação obrigatória

## 🧪 Testes

Execute os testes com:
```bash
php artisan test
```

### Cobertura de Testes
- ✅ Autenticação (registro, login, logout)
- ✅ CRUD de dispositivos
- ✅ Validações de dados
- ✅ Filtros e paginação
- ✅ Autorização (usuários só acessam seus próprios dispositivos)
- ✅ Soft delete
- ✅ Toggle de status de uso

## 📖 Documentação Swagger

Acesse a documentação interativa em: `http://localhost:8000/api/documentation`

Para gerar/atualizar a documentação:
```bash
php artisan l5-swagger:generate
```

## 🔒 Segurança

- **Autenticação**: Laravel Sanctum com tokens de API
- **Autorização**: Usuários só podem acessar seus próprios dispositivos
- **Validação**: Todas as entradas são validadas
- **Soft Delete**: Exclusão lógica para preservar dados

## 📊 Recursos Avançados

### Filtros Disponíveis
- Status de uso (em uso/não em uso)
- Localização (busca parcial)
- Faixa de datas de compra
- Ordenação por múltiplos campos

### Paginação
- Paginação automática com metadados
- Controle de itens por página
- Informações de navegação

### Implementação sem Eloquent ORM
- Uso direto do Query Builder do Laravel
- Métodos estáticos no modelo Device
- Controle total das consultas SQL

## 🛠️ Tecnologias Utilizadas

- **Laravel 11.x**: Framework PHP
- **Laravel Sanctum**: Autenticação de API
- **SQLite**: Banco de dados (padrão)
- **PHPUnit**: Testes unitários
- **Swagger/OpenAPI**: Documentação da API

## 📞 Contato

Para dúvidas ou suporte:
- **Email**: admin@snapbot.com.br
- **Empresa**: SNAPBOT GESTÃO E COMUNICAÇÃO LTDA.

## 📝 Licença

Este projeto é propriedade da SNAPBOT GESTÃO E COMUNICAÇÃO LTDA.

---

🔧 **Desenvolvido com Laravel** | 📱 **API para Gestão de Dispositivos Móveis**
