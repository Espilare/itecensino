<?php
require_once __DIR__ . '/source/vendor/autoload.php';

/**
 * PDF - [ MODEL ]
 * FUNÇÃO CRIADA PARA GERAR PDF DE FORMA SIMPLES PARA O WC
 * MODO DE USO:
 * $pdf = new PDF(); //Configurações (PAPEL = a4, ORIENTACAO = P, FONTSIZE - 12, FONT = Helvetica)
 * $pdf->setHeader(); // CABEÇALHO COM HTML
 * $pdf->setFooter(); // RODAPÉ COM HTML
 * $pdf->geraPDF($msg, $titulo); //MSG html que gera o PDF, Titulo da arquivo quando realizado o download
 * 
 * $pdf->addPage($msg,$orientação); // CRIA NOVA PAGINA, SETA NOVA MENSGAEM E ORIENTAÇÃO DA NO VA PAG
 * 
 * $pdf->criaPDF($modoDownload); // GERA O PDF -> I = Abre na pag --- D = Download --- F->Salva na pasta
 *
 * @copyright (c) 2016, Mayron Firmino (adaptada por Rodolfo Richard)
 */

class PDF {
    /** @var mpdf */
    private $mpdf;

    /** DEFAULT - TEXTO DA PAGINA **/
    private $msg;
    private $titulo;
    
    function __construct($paper = "a4", $orientacao = "P", $fontsize = 12, $font = "Arial", $marginH = 20, $marginF = 20) {

        $this->mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'setAutoTopMargin' => 'stretch',
            'autoMarginPadding' => 5,
            'displayDefaultOrientation' => $orientacao
        ]);

    }
    
    public function geraPDF($msg, $titulo = null) {
        $this->setOp();
        $this->setTitulo($titulo);
        $this->setMsg($msg);
        $this->mpdf->WriteHTML($this->msg);
    }
    
    /*
     * Private FNC para setar opção do mpdf na calsse
     */
    private function setOp() {
        $this->mpdf->SetDisplayMode('fullpage');
        $this->mpdf->setAutoTopMargin = 'stretch';
        $this->mpdf->setAutoBottomMargin = 'stretch';
        $this->mpdf->allow_charset_conversion = true; //Ativa a conversão de caracteres;
        $this->mpdf->charset_in = 'utf-8';
    }
    
    /*
     * Função para definir o CABEÇALHO do pdf
     * Inserir antes do geraPDF() ou addPage()
     */
    public function setHeader($texto, $mode = 1){
        if ($mode == 1):
            $this->mpdf->SetHTMLHeader($texto);
        else:
            $this->mpdf->SetHeader($texto);
        endif;
    }
    
    /*
     * Função para definir o RODAPE do pdf
     * Inserir antes do geraPDF() ou addPage()
     */
    public function setFooter($texto, $mode = 1){
        if ($mode == 1):
            $this->mpdf->SetHTMLFooter($texto);
        else:
            $this->mpdf->SetFooter($texto);
        endif;
    }
    
    /*
    * Responsável por controlar o html para gerar o pdf, não deixando o mesmo em branco --- HTML!!
    */
    public function setMsg($msg) {
        if(empty($msg)):
            $this->msg = "<div style='font-size:40px; font-wigth:bold; text-align:center;'>"
                . "Ops. Não há conteúdo disponível para imprimir"
                . "</div>";
        else:
            $this->msg = $msg;
        endif;
    }
    
    /*
     * Ao setar para para baixar o pdf [D] nome do arquivo baixado!
     */    
    public function setTitulo($titulo) {
        if ($titulo):
            $this->titulo = $titulo;
        else:
            $this->titulo = "Documento";
        endif;

        $this->mpdf->SetTitle($this->titulo);
    }
 
    /*
     * Função para adicionar uma nova página ao pdf
     */
    public function addPage($msg = null, $orienta = null) {
        if($msg != null):
            $this->setMsg($msg);
            $this->mpdf->AddPage($orienta);
            $this->mpdf->WriteHTML($this->msg);
        endif;
            $this->mpdf->AddPage();
    }
    
    /*
     * Função para ger marca d'agua com texto
     */
    public function setMarca($texto) {
        $this->mpdf->SetWatermarkText($texto, 0.05);
        $this->mpdf->showWatermarkText = true;
        $this->mpdf->watermark_font = 'DejaVuSansCondensed';
    }
    
    /*
     * Função para gerar marca d'agua com imagem
     */
    public function setMarcaImg($caminho) {
        $this->mpdf->SetWatermarkImage($caminho, 0.05, 'D', 'F');
        $this->mpdf->showWatermarkImage = true;
    }
    
    /*
     * Função para gera qrCode, definir MENSAGEM Obirgatorio.
     * INCLUIR A FUNÇÃO DENTRO DA MSG, HEADER OU FOOTER - CONCATENANDO!
     */
    public function qrCode($mensagem, $size = 1) {
        $qr = '<barcode code="'.$mensagem.'" type="QR" size="'.$size.'" error="M" />';
        return $qr;
    }
    
    /*
     * Função para gera códiogo de barras
     * INCLUIR A FUNÇÃO DENTRO DA MSG, HEADER OU FOOTER - CONCATENANDO!
     */
    public function barCode($mensagem, $type = 2, $showMsg = true) {
        switch ($type):
            case 1: 
                //APENAS 12 NUMEROS!
                $type = 'upca';
                break;
            case 2: 
                // APENAS NUMEROS!!! MINIMO 2 NUM E MAXIMO 14 NUM
                $type = 'EAN128C';
                break;
            case 3: 
                // RECONHECE APENAS NUMERO! MINIMO 1 NUM E MAXIMO 100 (testado!) 
                // SE USAR LETRAS RECONHECE COMO 0
                $type = 'c128a';
                break;
            case 4: 
                //ALFANUMERICOS MINIMO 1 CARACTERE E MAXIMO TESTADO 100 CARACTERE
                //ACEITA ESPAÇO --- TESTAO COM UM NOME COMPLETO
                $type = 'C39';
                break;
            case 5:
                //ALFANUMERICOS MINIMO 1 CARACTERE E MAXIMO TESTADO 100 CARACTERE
                //ACEITA ESPAÇO --- TESTAO COM UM NOME COMPLETO
                //TAMANHO CONDENSADO!
                $type = 'c93';
                break;
            case 6:
                //NÃO TESTADO 
                $type = 'CODABAR';
                break;
        endswitch;
        $code = '<div style="border: 0.0mm solid #000000; text-align: center; padding: 1mm; padding-top: 2mm;">
        <barcode code="'.$mensagem.'" type="'.$type.'" class="barcode" /><br />
        <div style="font-family: ocrb; padding-top:5px; '.($showMsg ? "display:block;" : "display:none;").'">'.$mensagem.'</div>
        </div>';
        return $code;
    }
    
    /*
     * GERA O PDF RENDERIZADO
     */
    public function criaPDF($modoDownload = "D", $path = null, $css = null) {
        // Gera o arquivo PDF
        ob_clean(); //Limpa buffer--- Evita erro de Falha de carregamento PDF
        
        if (!empty($css)): // Carrega css caso exista
            $this->mpdf->WriteHTML($css, 1);
        endif;

        if ($modoDownload == "F"):
            $this->mpdf->Output($path.$this->titulo.'.pdf', $modoDownload); //F-> Salva; D->Download; I->Abre
        else:
            $this->mpdf->Output($this->titulo.'.pdf', $modoDownload); //F-> Salva; D->Download; I->Abre
        endif;
    }
    
    /*
     * GERA O PDF RENDERIZADO - MESCLADO
     */
    public function criaSavePDF($tipo = "D", $path = null) {
        // Gera o arquivo PDF
        ob_clean(); //Limpa buffer--- Evita erro de Falha de carregamento PDF
        $tipoD = ['F', $tipo];
        for($ii = 0; $ii < 2; $ii++):
            if($tipoD[$ii] == "F"):
                $this->mpdf->Output($path.$this->titulo.'.pdf', $tipoD[$ii]);
            else:
                $this->mpdf->Output($this->titulo.'.pdf', $tipoD[$ii]);
            endif;
        endfor;
    }
    
        
    
}
