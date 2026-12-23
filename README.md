# Repositório GEMATEC

Repositório com informações e trabalhos produzidos pelos membros do Grupo de Estudo de Analogias, Metáforas e Modelos na Educação, Ciência e Tecnologia (GEMATEC) do CEFET-MG.

## 📁 Estrutura do Projeto

- `Apresentacoes/`: Arquivos de apresentações utilizadas em eventos e reuniões do grupo
- `Banners/`: Banners desenvolvidos para divulgação de atividades e pesquisas
- `Capas/`: Capas de documentos e materiais produzidos pelo grupo
- `Thumbs/`: Imagens em miniatura relacionadas aos conteúdos do repositório
- `class/`: Classes PHP utilizadas no sistema
- `css/` e `css sem mimify/`: Arquivos de estilo para a interface do sistema
- `js/`: Scripts JavaScript para funcionalidades interativas
- `php/`: Scripts PHP que compõem a lógica do sistema
- **`repositorio_gematec_seed.sql`**: Dump limpo do banco (estrutura + conteúdo público, sem usuários/senhas) para importar em localhost

## 🛠️ Tecnologias Utilizadas

- **PHP**
- **HTML**
- **CSS**
- **JavaScript**

## 🚀 Como Executar

1. **Clone o repositório**:
   ```bash
   git clone https://github.com/Rafael-Bruno314/Repositorio-GEMATEC.git

2. **Configure o ambiente e o banco de dados**:
   - Crie um banco MySQL e importe `repositorio_gematec_seed.sql` (phpMyAdmin: Importar).
   - Copie `class/config.example.php` para `class/config.local.php` e preencha host, usuário, senha e nome do banco. Esse arquivo fica fora do Git (`.gitignore`) — é assim que o código pode ser público sem expor senhas. Alternativa: variáveis de ambiente `DB_HOST`, `DB_USER`, `DB_PASS` e `DB_NAME`.
   - O seed não traz usuário administrador: crie o seu na tabela `administradores` após importar (exemplo comentado no topo do arquivo seed).
   - Sem `config.local.php`, o sistema usa os padrões locais (localhost/root, banco `repositorio_gematec`), que funcionam num XAMPP/WAMP recém-instalado.
   - Instale um servidor local ([XAMPP](https://www.apachefriends.org/) ou [WAMP](https://www.wampserver.com/)) com suporte a PHP
   - Mova os arquivos para a pasta do servidor:
     ```plaintext
     XAMPP: C:/xampp/htdocs/Repositorio-GEMATEC
     WAMP: C:/wamp64/www/Repositorio-GEMATEC
     ```

3. **Acesse o sistema**:
   ```bash
   http://localhost/Repositorio-GEMATEC/

## 📜 Licença

Este projeto está licenciado sob a [Licença MIT](LICENSE). Consulte o arquivo `LICENSE.md` para mais detalhes.

## 🎯 Objetivo

Centralizar e disponibilizar os materiais produzidos pelo GEMATEC, facilitando:

- **Acesso organizado** aos recursos do grupo  
- **Colaboração eficiente** entre membros  
- **Preservação histórica** das produções  
- **Acesso remoto** aos recursos