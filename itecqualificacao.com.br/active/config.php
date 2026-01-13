<?php

/*
 * BASE CONFIG:
 * Configurações básicas de funcionamento!
 * BASE: Link de URL raiz da campanha!
 * GATE: Todo conteúdo dentro da pasta gates é protegido por padrão se GATE = TRUE!
 * INDEX: Modelo de página de captura (home_email.php, home_livro.php, home_video.php)
 * CONFIRM: Modelo de página de confirmação (confirma_text.php, confirma_video.php)
 * THANKYOU: Modelo de página de obrigado! (obrigado_text.php, obrigado_livro.php, obrigado_video.php)
 * GOOGLE_FONT: Fonte e Weight da fonte utilizada. Compatível apenas com Google Fonts
 * CURSO DE ACTIVECAMPAIGN UPINSIDE: https://www.upinside.com.br/curso/curso-activecampaign
 */
define("BASE", "https://www.fearlesscourses.com.br/active"); //https://www.seusite.com.br/campanha
define("GATE", true);
define("INDEX", "https://www.fearlesscourses.com.br");
define("CONFIRM", "pages/confirma_text.php");
define("THANKYOU", "pages/obrigado_text.php");
define("GOOGLE_FONT", "Exo:100,300,400,500,700");

/*
 * LEAD GATE:
 * $gatePages: Páginas adicionais que serão protegidas no Lead Gate
 * $HomePages: Indica as páginas iniciais permitidas para teste A/B/C ex: BASE/email, BASE/livro
 */
$gatePages = ["confirma", "obrigado"];
$HomePages = ['email', 'livro', 'video'];

/*
 * SEO, SEM and SMO Config:
 * Configurações de otimização do ActivePages.
 */
$SEO = array(
    "title" => "Fearless Courses",
    "description" => "Receba todas as novidades, lançamentos e promoções da Fearless Courses!",
    "copyright" => "Fearless Courses, Todos os Direitos Reservados! | TEL(24)3334-2814  | contato@fearlesscourses.com.br",
    "site_name" => "Fearless Courses",
    "g_author" => "",
    "g_page" => "",
    "fb_author" => "fearlesscourses",
    "fb_page" => "fearlesscourses",
    "yt_channel" => "",
    "twitter" => ""
);

/*
 * LEGAL Config:
 * Configurações de links para páginas de termos de uso, aviso legal e políticas de privacidade!
 */
$LEGAL = [
    "termos" => "https://www.fearlesscourses.com.br",
    "politicas" => "https://www.fearlesscourses.com.br",
    "aviso" => "https://www.fearlesscourses.com.br"
];

/*
 * TRACKING: FACEBOOK, GOOGLE 
 * facebook_pixel_id: Informe o ID do seu pixel do Facebook
 * google_adwords_id: Informe o ID do seu pixel de conversão do AdWords
 * google_adwords_label: Informe o label do pixel de conversão do AdWords
 * google_analytics: Informe o ID (UA) do seu pixel do Google Analytics
 */
$TRAKING = [
    "facebook_pixel_id" => "",
    "google_adwords_id" => "",
    "google_adwords_label" => "",
    "google_analytics" => ""
];

/*
 * OPTIN Config:
 * Configurações do formulário, confirmação, obrigado de OPT-IN!
 * ac_button_color: TEMAS DO ACTIVE PAGES (yellow, green, blue, red, purple, pink)
 */
$OPTIIN = [
    "headline" => "Cadastre-se para <b>receber os lançamentos e novidades </b> da Fearless Courses!",
    "tag_copy" => "Todas as novidades, lançamentos e promoções da Fearless para você!",
    "ac_host" => "cocriharconsultorialtdame",
    "ac_form" => "1",
    "ac_button" => "QUERO RECEBER!",
    "ac_register" => "INICIAR DIAGNÓSTIGO AGORA!",
    "ac_button_color" => "red",
    "ac_inputs" => [
        "<input type='text' class='name' placeholder='Nome:' name='fullname' required />",
        "<input type='email' class='email' placeholder='E-mail:' name='email' required />"
    ],
    "yt_video" => [
        "captura" => "XzTllkpVyIc",
        "confirma" => "XzTllkpVyIc",
        "obrigado" => "XzTllkpVyIc"
    ]
];

/*
 * SECTIONS Config:
 * Configurações dos títulos de sessões na página de captura!
 */
$SECTIONS = [
    "O que <b class='color_{$OPTIIN['ac_button_color']}'>esperar do livro?</b>",
    "Conheça o <b class='color_{$OPTIIN['ac_button_color']}'>autor do livro!</b>",
    "O que os alunos <b class='color_{$OPTIIN['ac_button_color']}'>falam da UpInside?</b>"
];

/*
 * DESCRIPTIONS Config:
 * Configurações do blogo de descrições da página de captura!
 */
$DESCRIPTION = [
    [
        "title" => "Mindeset Empreendedor:",
        "content" => "Falar de mindset em letras escritas as vezes é complicado, pois nestas palavras teríamos que ter expressão facial, contato de rosto e sentimento. O mindset de fato é o ÚNICO caminho viável para o sucesso!"
    ],
    [
        "title" => "O poder da Ferramenta:",
        "content" => "No mercado há centenas de ferramentas prontas para, inclusive ótimas ferramentas. Podemos citar WordPress, Joomla, etc. Neste livro vamos falar sobre criar ferramentas que atendem a necessidade do cliente!"
    ],
    [
        "title" => "Os Processos Mandam:",
        "content" => "Eu odeio vender. Realmente não gosto de dar a cara a tapa para oferecer produtos ou serviços pois tenho em minha mente a imagem de um vendedor batendo a porta. Não quero que vejam isso em mim. Vamos trabalhar isso aqui!"
    ],
    [
        "title" => "É Preciso Resultados:",
        "content" => "Sites são feitos para serem acessados. Públicos segmentados e tráfego qualificado. Busque eles! Você será pago e reconhecido pelos resultados que consegue gerar, o resto é apenas o caminho!"
    ]
];

/*
 * CONFIRM Config:
 * Configurações da página de confirmação de cadastro!
 */
$CONFIRM = [
    "title" => "Falta pouco para incluirmos seus dados em  nossa newsletter",
    "headline" => "Por favor, accesse seu e-mail para confirmar sua inscrição!",
    "subject" => "[CONFIRMAÇÃO] Receba nossas novidades!",
];

/*
 * THANKS Config:
 * Configurações da página de obrigado por se cadastrar!
 */
$THANKS = [
    "title" => "Obrigado por se cadastrar em nossa newsletter !",
    "content" => "A partir de agora você recberá todas as novidades de nosso site em seu e-mail!",
    "cta" => "Retornar para site!",
    "cta_link" => "https://www.fearlesscourses.com.br"
];
