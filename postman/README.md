# Postman

Importe estes 2 arquivos no Postman:

- `postman/motogp-api.postman_collection.json`
- `postman/motogp-local.postman_environment.json`

Use nesta ordem:

1. `Cadastro de Usuario`
2. `Login`
3. `Salvar Carro`
4. `Alterar Carro`
5. `Todos os Carros`
6. `Buscar por Fabricante`
7. `Deletar Carro`

Observacoes:

- O request `Login` salva o `token` automaticamente.
- O request `Salvar Carro` salva o `id_carro` automaticamente.
- O ambiente usa `http://127.0.0.1:8000` como `base_url`.
- Antes de testar, rode `php artisan serve`.
