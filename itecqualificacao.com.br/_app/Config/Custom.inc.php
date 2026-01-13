<?php

/**======================
 * APP PROVAS E SIMULADOS
 * Versão Atual: v2.0.0-beta-2020.06.16
 * https://rodrichard.com.br/provas
 *===================================
/*/

// PARA BASE DE QUESTÕES
define('DB_SIMUL_QUEST_RESPONSES', 'ws_simulated_questions_responses'); // Respostas dos usuários
define('DB_SIMUL_QUEST_MESSAGES', 'ws_simulated_questions_messages'); // Comentários dos usuários sobre questão
define('DB_SIMUL_QUEST_ERRORS', 'ws_simulated_questions_errors'); // Erros notificados pelos usuários
define('DB_SIMUL_SUBJECTS', 'ws_simulated_subjects'); // Assuntos para sub-categorizar questões
define('DB_SIMUL_SUBJECTS_CONN', 'ws_simulated_subjects_conn'); // Conexão entre Assuntos e Questões

// PARA SIMULADOS
define('DB_SIMUL', 'ws_simulated'); // Tabela de simulados 
define('DB_SIMUL_BONUS', 'ws_simulated_bonus'); // Tabela de bônus de simulados 
define('DB_SIMUL_ORDERS', 'ws_simulated_orders'); // Dados da Compra
define('DB_SIMUL_ORDERS_ITEMS', 'ws_simulated_orders_items'); // ID dos simulados comprados
define('DB_SIMUL_ENROLLMENTS', 'ws_simulated_enrollments'); // Registro de matrículas
define('DB_SIMUL_CLASSES', 'ws_simulated_classes'); // Registro das tentativas / provas feitas pelos alunos
define('DB_SIMUL_PROOF', 'ws_simulated_classes_proof'); // Registro das questões do simulado

// PARA PROVAS (EAD)
define('DB_SIMUL_PROOFS', 'ws_simulated_proofs'); // Tabela com as provas vinculadas aos cursos

// REUTILIZAVEL
define('DB_SIMUL_SEGMENTS', 'ws_simulated_segments'); // Segmentos / Categorias de questões
define('DB_SIMUL_QUEST', 'ws_simulated_questions'); // Tabela com questões da prova
define('DB_SIMUL_QUEST_OPT', 'ws_simulated_questions_opt'); // Opcoes vinculadas à questão
define('DB_SIMUL_QUEST_GALLERY', 'ws_simulated_questions_gallery'); // Imagens de questões e opções


if (!$WorkControlDefineConf):
    define('APP_SIMULATED', 1); //APP Simulados
    define('LEVEL_SIMULATED', 6);
    define('LEVEL_SIMULATED_STUDENTS', 7); // Level para gerenciamento de alunos matriculados 

    // CONFIGS GERAIS
    define('SIMULATED_QUESBASE_NAME', 'Base de Questões'); // Nome da base de questões na aplicação
    define('SIMULATED_ATTEMPTS', '1'); // Máximo de tentativas - use '0' para tentativas infinitas (valerá o melhor resultado) - não se aplica para base de questões.
    define('SIMULATED_MEDIA', '70'); // Media padrão para aprovação
    
    // CONFIGURAÇÕES DE SIMULADOS
    define('SIMULATED_NAME', 'Minhas Provas'); // Nome módulo simulados no menu 
    define('SIMULATED_ENABLE_BASE', 1); // Habilitar base de questões
    define('SIMULATED_ENABLE_SIMULATEDS', 1); // Habilitar simulados
    define('SIMULATED_ENABLE_PROOFS', 1); // Habilitar provas (vinculadas ao EAD)


    // CONFIGURACOES DE PROVAS EAD
    define('SIMULATED_PROOFS_EAD_BLOCK', 1); // Bloqueia próximos módulos e certificados caso não obtenha a média
    define('SIMULATED_PROOFS_EAD_BLOCK_TASKS', 0); // Bloqueia prova caso o aluno não tenha assistido às aulas do módulo
    define('SIMULATED_PROOFS_EAD_BLOCK_CERTIFICATION', 1); // Só habilita a emissao do certificado caso atinja a média em todos os modulos e na prova geral

    define('SIMULATED_CERTIFICATION', 0); // Habilitar certificado ?
    define('SIMULATED_CUSTOM_LINK', 1); // Habilitar url dinâmica ?
    // define('SIMULATED_NEGATIVATE', 0); // Id de produtos na hotmart que NÃO serão entregues!
    // define('SIMULATED_HOTMART_TOKEN', '123456'); //Token da API do hotmart!
    
    /*
     * CONFIGURAÇÕES DE PAGAMENTO
     * É aconselhado criar um e-mail padrão para recebimento de pagamentos
     * como por exemplo pagamentos@site.com. E assim configurar todos os
     * meios de pagamentos nele. Para que o gestor da loja tenha acesso
     * as notificações de e-mail!
     * 
     * ATENÇÃO: Para utilizar o checkout transparente é preciso habilitar a
     * conta junto ao PagSeguro. Para isso:
     * 
     * Acesse: https://pagseguro.uol.com.br/receba-pagamentos.jhtml#checkout-transparent
     * Clique em Regras de uso - Uma modal abre!
     * Clique em entre em contato conosco. E informe os dados solicitados!
     * 
     * PAGSEGURO
     */
    define('ESIMUL_PAGSEGURO_ENV', 'sandbox'); //sandbox para teste e production para vender!
    define('ESIMUL_PAGSEGURO_EMAIL', 'administracao@.com.br'); //E-mail do vendedor na pagseguro!
    define('ESIMUL_PAGSEGURO_NOTIFICATION_EMAIL', 'administracao@.com.br'); //E-mail para receber notificações e gerenciar pedidos!

    /*
     * SANDBOX (AMBIENTE DE TESTE)
     */
    define('ESIMUL_PAGSEGURO_TOKEN_SANDBOX', ''); //Token Sandbox (https://sandbox.pagseguro.uol.com.br/vendedor/configuracoes.html)
    define('ESIMUL_PAGSEGURO_APP_ID_SANDBOX', ''); //Id do APP Sandbox (https://sandbox.pagseguro.uol.com.br/aplicacao/configuracoes.html)
    define('ESIMUL_PAGSEGURO_APP_KEY_SANDBOX', ''); //Chave do AP Sandbox

    /*
     * PRODUCTION (AMBIENTE REAL)
     */
    define('ESIMUL_PAGSEGURO_TOKEN_PRODUCTION', ''); //Token de produção (https://pagseguro.uol.com.br/preferencias/integracoes.jhtml)
    define('ESIMUL_PAGSEGURO_APP_ID_PRODUCTION', ''); //Id do APP de integração (https://pagseguro.uol.com.br/aplicacao/listagem.jhtml)
    define('ESIMUL_PAGSEGURO_APP_KEY_PRODUCTION', ''); //Chave do APP de integração!
endif;	

/*
 * ARMAZENA PESOS DISPONÍVEIS PARA AS QUESTÕES
 */
function quesWeight($Wei = null)
{
    $ArrWeight = [
        '0.50' => 'Peso 0,50',
        '0.75' => 'Peso 0,75',
        '1.00' => 'Peso 1',
        '1.50' => 'Peso 1.5',
        '2.00' => 'Peso 2',
        '2.50' => 'Peso 2,5',
        '3.00' => 'Peso 3',
        '3.50' => 'Peso 3,5',
        '4.00' => 'Peso 4',
        '4.50' => 'Peso 4,5',
    ];

    if (!empty($Wei) && array_key_exists($Wei, $ArrWeight)):
        return $ArrWeight[$Wei];
    else:
        return $ArrWeight;
    endif;
}

/*
 * Tipos de Matrizes de provas
 */
function proofMatrix($Type = null)
{
    $ArrType = [
        1 => 'Cálculo de média ponderada com peso',
        2 => 'Cálculo de média com opção em branco'
    ];

    if (!empty($Type) && array_key_exists($Type, $ArrType)):
        return $ArrType[$Type];
    else:
        return $ArrType;
    endif;
}

/*
 * Descreve estatus de pedidos
 */
function getSimulOrderStatus($Status = null) {
    $OrderStatus = [
        1 => 'Concluído',
        2 => 'Cancelado',
        3 => 'Novo Pedido',
        4 => 'Agd. Pagamento', //OPERADORA
        5 => 'Agd. Pagamento', //CONFIRMAÇÃO MANUAL (BOLETO, DEPÓSITO)
        6 => 'Processando'
    ];

    if (!empty($Status)):
        return $OrderStatus[$Status];
    else:
        return $OrderStatus;
    endif;
}

/*
 * Descreve tipos de pagamentos
 */
function getSimulOrderPayment($Payment = null) {
    $Payments = [
        'admin_free' => 'Liberação Manual',
        1 => 'Pendente',
        2 => 'Dinheiro',
        3 => 'Transferência',
        4 => 'Pedido grátis',
        101 => 'Cartão de Crédito', //PAGSEGURO
        102 => 'Boleto Bancário' //PAGSEGURO
    ];

    if (!empty($Payment)):
        return $Payments[$Payment];
    else:
        return $Payments;
    endif;
}

function getSimulOrderPaymentFlag($Flag = null) {
    $Flags = [
        'admin_free' => 'admin_free',
        1 => 'admin_free',
        2 => 'bank_transfer',
        3 => 'bank_transfer',
        4 => 'admin_free',
        101 => 'credit_card', //PAGSEGURO
        102 => 'billet' //PAGSEGURO
    ];

    if (!empty($Flag)):
        return $Flags[$Flag];
    else:
        return $Flags;
    endif;
}

/*
 * Descreve tipos de liberação bonus
 */
function getSimulBonusType($Type = null) {
    $Types = [
        1 => '<b>Liberar simulado separadamente</b>: fica visível no site para compra/acesso mesmo sendo bônus de outro simulado! Ou seja, mesmo quando o aluno não tem acesso ao simulado-pai pode-se solicitar acesso ou comprar o bônus separadamente',
        2 => '<b>Liberar somente em formato de bônus</b>: não ficará visível no site! Isso significa que a compra/acesso será liberada automaticamente pelo sistema só para quem comprou ou solicitou acesso o simulado-pai'
    ];

    if (!empty($Type)):
        return $Types[$Type];
    else:
        return $Types;
    endif;
}

function getCartPrice() {
    $Read = new Read;
    $CartTotal = 0;
    foreach ($_SESSION['wc_order'] as $Simul => $Amount):
        $Read->ExeRead(DB_SIMUL, "WHERE course_status = 1 AND course_id = :id", "id={$Simul}");
        if (!$Read->getResult()):
            $CartTotal = 0;
        else:
            extract($Read->getResult()[0]);
            if ($course_vendor_price > 1):
                $CartTotal += $course_vendor_price;
            endif;
        endif;
    endforeach;

    return (float) $CartTotal;
}

/*
 * Controles de tempo de provas
 */
function proofTimeType($Type = null)
{
    $ArrType = [
        1 => 'Contador de Tempo',
        2 => 'Período / Data pré-determinada'
    ];

    if (!empty($Type) && array_key_exists($Type, $ArrType)):
        return $ArrType[$Type];
    else:
        return $ArrType;
    endif;
}