# Exemplos de Uso da API - Device Management

## 🚀 Testando a API com cURL

### 1. Registrar um usuário
```bash
curl -X POST http://127.0.0.1:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Teste User",
    "email": "teste@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### 2. Fazer login (salve o token retornado)
```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "teste@example.com",
    "password": "password123"
  }'
```

### 3. Criar um dispositivo (use o token do login)
```bash
curl -X POST http://127.0.0.1:8000/api/devices \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -d '{
    "name": "iPhone 15 Pro",
    "location": "Escritório",
    "purchase_date": "2023-09-15",
    "in_use": false
  }'
```

### 4. Listar dispositivos
```bash
curl -X GET "http://127.0.0.1:8000/api/devices?page=1" \
  -H "Authorization: Bearer SEU_TOKEN_AQUI"
```

### 5. Listar dispositivos com filtros
```bash
curl -X GET "http://127.0.0.1:8000/api/devices?in_use=0&location=Escritório&order_by=name" \
  -H "Authorization: Bearer SEU_TOKEN_AQUI"
```

### 6. Atualizar um dispositivo
```bash
curl -X PUT http://127.0.0.1:8000/api/devices/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer SEU_TOKEN_AQUI" \
  -d '{
    "name": "iPhone 15 Pro Max",
    "location": "Escritório Principal",
    "purchase_date": "2023-09-15",
    "in_use": true
  }'
```

### 7. Alternar status de uso
```bash
curl -X PATCH http://127.0.0.1:8000/api/devices/1/use \
  -H "Authorization: Bearer SEU_TOKEN_AQUI"
```

### 8. Excluir dispositivo (soft delete)
```bash
curl -X DELETE http://127.0.0.1:8000/api/devices/1 \
  -H "Authorization: Bearer SEU_TOKEN_AQUI"
```

### 9. Logout
```bash
curl -X POST http://127.0.0.1:8000/api/logout \
  -H "Authorization: Bearer SEU_TOKEN_AQUI"
```

## 🔧 Exemplo com dados de demonstração

Você pode usar o usuário demo criado pelo seeder:
- **Email:** demo@example.com
- **Senha:** password123

```bash
# Login com usuário demo
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "demo@example.com",
    "password": "password123"
  }'
```

## 📊 Estrutura das Respostas

### Sucesso (2xx)
```json
{
  "success": true,
  "message": "Operation successful",
  "data": {
    // dados retornados
  }
}
```

### Erro de Validação (422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "field_name": ["Error message"]
  }
}
```

### Erro de Autorização (401/403)
```json
{
  "success": false,
  "message": "Unauthorized"
}
```

### Não Encontrado (404)
```json
{
  "success": false,
  "message": "Resource not found"
}
```

## 🌐 Swagger Documentation

Acesse a documentação interativa da API em:
**http://127.0.0.1:8000/api/documentation**

## 🧪 Executar Testes

```bash
# Todos os testes
php artisan test

# Apenas testes de dispositivos
php artisan test --filter=DeviceTest

# Apenas testes de autenticação
php artisan test --filter=AuthTest

# Teste específico
php artisan test --filter=test_user_can_create_device
```

## 📝 Validações Implementadas

### Dispositivos
- **name**: Obrigatório, máximo 255 caracteres
- **location**: Obrigatório, máximo 255 caracteres  
- **purchase_date**: Obrigatório, não pode ser futura
- **in_use**: Opcional, booleano

### Usuários
- **name**: Obrigatório, máximo 255 caracteres
- **email**: Obrigatório, formato válido, único
- **password**: Obrigatório, mínimo 8 caracteres, confirmação obrigatória
