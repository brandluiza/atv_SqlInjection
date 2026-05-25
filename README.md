# atv_vulnerabilidades

## Desenvolvedores: Karla Luiza e Nikolas Santiago

### buscar_usuario_seguro.php:
Substituição da concatenação direta por Prepared Statement: WHERE id = ?.
Conversão explícita do ID para inteiro ((int)$id) e vinculação com bind_param("i", ...).

### login_seguro.php:
Uso de Prepared Statements para os campos de email e senha (WHERE email = ? AND senha = ?).
Vinculação segura usando bind_param("ss", ...).
Adicionada validação de front-end com inputs HTML do tipo email e password com atributo required.

### produtos_seguro.php:
Ajuste na pesquisa por nome usando LIKE ?.
Os curingas (%) são adicionados no valor da variável vinculada, não na query, mantendo a estrutura limpa e segura contra injeções no LIKE.
Limpeza da entrada de busca usando trim().

### admin_excluir_seguro.php:
Validação se o ID fornecido é estritamente um número inteiro usando filter_var().
Simulação segura com Prepared Statement (DELETE FROM produtos WHERE id = ?).

### blind_seguro.php:
Parametrização da query WHERE id = ? para evitar Blind SQL Injection.
Preservado o comportamento binário de apenas exibir se o usuário foi encontrado ou não, sem expor mensagens de erro detalhadas ou injeções de comando.