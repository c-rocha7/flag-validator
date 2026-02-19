# Validador de Bandeiras de Cartão de Crédito

Este é um script em PHP que valida a bandeira de um cartão de crédito com base no número fornecido. Ele utiliza expressões regulares para identificar a bandeira do cartão.

## Bandeiras Suportadas

Atualmente, o script suporta as seguintes bandeiras:

- Visa
- MasterCard
- American Express
- Diners Club
- Discover
- JCB
- EnRoute
- Voyager
- HiperCard
- Aura

## Como Executar

### Pré-requisitos

- PHP instalado na máquina. Para verificar, execute:
  ```bash
  php -v
  ```

### Passos

1. Clone este repositório ou copie o arquivo `validate_card_flag.php` para o seu ambiente local.
2. No terminal, navegue até o diretório onde o arquivo está localizado.
3. Execute o script com o seguinte comando:
   ```bash
   php validate_card_flag.php <número_do_cartão>
   ```
   Substitua `<número_do_cartão>` pelo número do cartão que deseja validar.

### Exemplo

```bash
php validate_card_flag.php 4111111111111111
```
Saída esperada:
```
Bandeira do cartão: Visa
```

## Estrutura do Código

O script possui as seguintes partes principais:

1. **Função `getCardFlag($cardNumber)`**:
   - Recebe o número do cartão como entrada.
   - Remove quaisquer caracteres não numéricos.
   - Verifica o número do cartão contra um conjunto de padrões de expressões regulares para identificar a bandeira.

2. **Execução no Terminal**:
   - O script verifica se o número do cartão foi passado como argumento.
   - Caso contrário, exibe uma mensagem de uso e encerra a execução.

3. **Saída**:
   - Exibe a bandeira do cartão ou informa que a bandeira é desconhecida.
