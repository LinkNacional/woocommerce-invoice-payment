# 2.14.3 - 28/12/2026
* Correção: Pagamento parcial agora exige prova de posse do pedido (order key) em criar, cancelar, substituir e retomar, inclusive para visitantes (não usa mais a idade do pedido nem o userId enviado pelo cliente).
* Correção: A rota `resume_partial` deixou de ser pública e valida a order key do pedido.
* Correção: Links e botões de pagamento parcial enviam a order key do pedido.

# 2.14.2 - 28/12/2026
* Correção: Aprovar/cancelar orçamento no frontend agora exige que o orçamento pertença ao usuário atual (ou order key válida para visitantes), amarra o nonce ao ID do orçamento e valida o status antes de cancelar.

# 2.14.1 - 14/12/2026
* Correção: Restringe as ações administrativas de orçamento a usuários com manage_woocommerce, valida que o pedido é um orçamento em status permitido e usa nonce dedicado.

# 2.14.0 - 20/10/2026
* Ajuste: Assinaturas em produtos variáveis (cadência e limite de faturas por variação).
* Ajuste: Assinatura agendada e cobrada em pedidos pagos (processing), não só em pedidos concluídos.
* Ajuste: A cadência gravada no pedido é preservada — editar o produto/variação no catálogo não altera assinaturas em andamento.
* Correção: Erro fatal ao alterar o intervalo de uma assinatura em pedido ainda não concluído.
* Correção: Segurança do OTP por email (limite de tentativas, bloqueio temporário, código com hash e resposta neutra no envio).
* Ajuste: Tradução pt_BR completa (código e readme) e links de WooCommerce/WordPress no readme.

# 2.13.2 - 11/08/2026
* Ajuste: Aumento do tempo de expiração do OTP padrão.
* Correção: Link para baixar a fatura de pagamento em assinaturas.
* Correção: Remoção do texto "Total" no bloco de preços.
* Correção: Quebra de linha na descrição da fatura no campo de texto.
  
# 2.13.1 - 27/07/2026
* Ajuste no link de pagamento parcial.
* Ajuste nas variáveis de tradução.

# 2.13.0 - 21/07/2026
* Refatoração completa do fluxo de pagamento parcial — split em parcela única no checkout, renomeação de nomenclatura.
* Novo sistema de taxas e descontos por produto no checkout, com indicação visual por método de pagamento.
* Correções de bugs e ajustes no fluxo de orçamento.

# 2.12.1 - 07/07/2026
* Ajuste na documentação.
* Ajuste na validação dos campos do dokan.
  
# 2.12.0 - 10/04/2026
* Adição de compatibilidade para pagamentos recorrentes com a Cielo.

# 2.11.0 - 09/03/2026
* Adição de função para editar assinaturas ativas.
* Adição de função secundária para gerar faturas se o Cron estiver desativado.

# 2.10.2 - 06/04/2026
* Correção em campos de doação interferindo nos campos de produto variavel.

# 2.10.1 - 09/03/2026
* Correção em css do OTP.

# 2.10.0 - 13/01/2026
* Adição de configuração para definir tempo de expiração do código OTP;
* Adição de configuração para definir valor mínimo de doação.
* Correção em calculo de descontos em porcentagem.

# 2.9.1 - 06/01/2026
* Correção de erro no valor dos produtos da fatura.
* Correção em carregamento de scripts de orçamento.

# 2.9.0 - 29/12/2025
* Adição de OTP para registros e logins dos usuários.

# 2.8.1 - 22/12/2025
* Correção de erros encontrados pelo wordfence.
* Correção em script de criação de pagamentos parciais.

# 2.8.0 - 10/12/2025
* Adição de configuração para exibir botão "Comprar pelo whatsapp".
* Adição de configuração para exibir preço junto com o método de pagamento.

# 2.7.2 - 12/11/2025
* Adição de imagens.

# 2.7.1 - 12/11/2025
* Correção de carregamento de css;
* Adição de read-only em produto selecionado na fatura.

# 2.7.0 - 23/10/2025
* Adição de produto do tipo doação.

# 2.6.4 - 30/09/2025
* Correção em verificação de gateways de pagamento.

# 2.6.3 - 23/09/2025
* Correção em configurações de desconto.

# 2.6.2 - 19/09/2025
* Correção em lógica de orçamento.

# 2.6.1 - 15/09/2025
* Alteração em readme.

# 2.6.0 - 29/08/2025
* Adição de funcionalidade de orçamentos.

# 2.5.1 - 21/07/2025
* Alteração em readme.

# 2.5.0 - 21/07/2025
* Adição de configuração para definir taxas ou desconto para os métodos de pagamento.

# 2.4.3 - 11/07/2025
* Correção em adição de produtos em pedidos criados com CartFlows.

# 2.4.2 - 03/07/2025
* Correção em script e css de pagamento parcial.

# 2.4.1 - 02/07/2025
* Correção em script de pagamento parcial.

# 2.4.0 - 12/06/2025
* Adição de pagamento parciais para todos métodos de pagamentos.

# 2.3.4 - 29/05/2025
* Correção de erro fatal ao editar página.

# 2.3.3 - 27/05/2025
* Alteração em descrição.

# 2.3.2 - 27/05/2025
* Alteração em descrição e correção em icones.

# 2.3.1 - 27/05/2025
* Adição de blueprint na página do wordpress.

# 2.3.0 - 14/02/2025
* Adição de campo para pesquisar email do usuário;
* Adição de hook para processar assinatura automaticamente;
* Adição de função para forçar registro do cliente no checkout.

# 2.2.1 - 31/01/2025
* Correção de compatibilidade com o plugin "Payment Gateway Based Fees for WooCommerce";
* Atualizando link da descrição do plugin.

# 2.2.0 - 14/12/2024
* Adição de referência de asssinatura na página de fatura;
* Adição de configuração para definir idioma do PDF da fatura;
* Correção de exclusão de eventos cron.

# 2.0.1 - 18/11/2024
* Correção de erro para métodos de pagamentos que exigem o país do pedido.

# 2.0.0 - 12/11/2024
* Refatoração no carregamento das classes (Padrão PSR-4);
* Correção de vulnerabilidades.

# 1.7.2 - 30/10/2024
* Correção de erros em PDFs com imagens;
* Correção de erros de traduções.

# 1.7.1 - 04/07/2024
* Corrigir bug de quebra de linha nas informações extra da fatura;
* Troca de texto nas configurações de verificação de email.

# 1.7.0 - 04/07/2024
* Adição de configuração para definir limite de faturas geradas por assinatura;
* Adição de card para exibir IDs de faturas geradas pela assinatura;
* Adição de coluna "Assinatura" na tabela de faturas;
* Adição de configuração que permite ao administrador definir o tempo de antecedência com que a fatura será gerada;
* Alteração na configuração de imagem do PDF para utilizar o modal do Wordpress.

# 1.6.0 - 06/06/2024
* Adicionar Feedback visual ao clicar no botão de baixar faturas; 
* Adicionar alerta na criação de assinaturas; 
* Adicionar botão para criar fatura na página de listar faturas;
* Adicionar botão para criar assinatura na página de listar assinaturas;
* Corrigir listagem de moedas nas configurações da fatura;
* Corrigir bug ao clicar na seção de editar faturas; 
* Corrigir bug no select de templates mostrando a mesma imagem;
* Corrigir função para adicionar e excluir eventos cron;
* Corrigir label de habilitar página de login de faturas.

# 1.5.0 - 08/05/2024
* Adicionar a data de vencimento ao PDF da fatura.
* Adicionar configuração para habilitar e desabilitar a verificação de e-mail.
* Corrigir a geração de PDF.
* Corrigir submenu Editar Fatura.

# 1.4.0 - 04/04/2024
* Ajustar variáveis de escape e métodos de requisição para melhorar a segurança;
* Adicionar modal para compartilhar link da fatura;
* Adicionar produtos com assinaturas recorrentes;
* Adicionar opção de múltiplos métodos de pagamento.

# 1.3.2 - 14/02/2024
* Substituição de echo para esc_html_e ou esc_attr_e, ajuste para cumprir com as regulamentações do WordPress.

# 1.3.1 - 06/11/2023
* Adicionar atributo cache no-store à requisição de geração de PDF.

# 1.3.0 - 01/11/2023
* Adicionar configuração de rodapé padrão;
* Adicionar configuração text_before_payment_link;
* Adicionar configuração para detalhes do remetente;
* Ajustar templates existentes para lidar com as novas configurações;
* Adicionar novo template.

# 1.2.1 - 20/10/2023
* Ajustar para obter logo com curl, ajustar para funcionar no WordPress instalado em diretório.

# 1.2.0 - 18/10/2023
* Adicionar geração de PDF para faturas.

# 1.1.4 - 07/06/2023
* Corrigir erro na tabela de faturas quando a ordem da fatura é deletada.

# 1.1.3 - 14/03/2023
* Correção de bug nos métodos de pagamento;

# 1.1.2 - 10/03/2023
* Correções de bugs;

# 1.1.1 - 10/03/2023
* Atualização de links;
* Mudança no título da configuração;
* Adição de descrição;
* Configuração do Dev Container.

# 1.1.0 - 02/09/2022
* Implementada data de vencimento da fatura;
* Na página de pagamento da fatura, o método de pagamento definido é aberto;
* Usuários com permissão shop_manager podem gerar e editar faturas;
* Otimização do carregamento de JS e CSS.

# 1.0.0 - 01/06/2022
* Lançamento do plugin.