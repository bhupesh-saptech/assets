<?php 
    require '../incld/verify.php';
    require '../stloc/check_auth.php';
    require '../incld/autoload.php';
    $util = new Model\Util();
    if(isset($_GET['pass_id'])) {
        $rqst = json_decode(json_encode($_GET));
        $query = "select a.*,b.zvehn,b.erdat,b.erzet from veh_item as a inner join veh_pass as b on b.pass_id = a.pass_id where a.pass_id = ?";
        $param = array($rqst->pass_id);
        $items = $util->execQuery($query,$param);
    }
    require '../vendor/autoload.php';
    
    $pdf = new TCPDF('L', 'mm', [75, 100], true, 'UTF-8', false);
    $pdf->SetCreator('My App');
    $pdf->SetAuthor('Your Name');
    $pdf->SetTitle('Composer TCPDF Example');
    $pdf->SetSubject('PDF from Composer');
    $pdf->SetKeywords('TCPDF, PDF, composer');

    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    $pdf->SetMargins(5, 8, 5);
    $pdf->SetAutoPageBreak(FALSE, 3);
    $pdf->SetFont('helvetica', '', 12);
    foreach($items as $item) {
        $item->matnr = ltrim($item->matnr,'0');
        $pdf->AddPage();
       
        $html = <<<HTML
                    <style>
                        table {
                            border-collapse: collapse;
                            width: 100%;
                        }
                        td {
                            border: 1px solid #000;
                            line-height: 20px;   /* Controls row height */
                            padding: 2px 5px;
                            font-size: 10pt;
                        }
                    </style>
                    HTML;
        $html .= "<table>";
        $html .= '<tr><td colspan="2" align="center"><h2>Baramati CattleFeed Private Limited</h2></td></tr>';
        $html .= "<tr><td style='width:30%;'><h2>Vehicle No</h2></td><td><h2>{$item->zvehn}</h2></td></tr>";
        $html .= "<tr><td>Pass No</td><td>{$item->pass_id}</td></tr>";
        $html .= "<tr><td>Pass Dt</td><td>{$item->erdat} {$item->erzet}</td></tr>";
        $html .= "<tr><td>Material</td><td>{$item->matnr}_{$item->txz01}</td></tr>";
        $html .= "<tr><td>Packing</td><td>{$item->zpqty} : {$item->zpmat}</td></tr>";
        $html .= "</table>";
        $pdf->writeHTML($html, true, false, true, false, '');
    }
    

    $pdf->Output('pass_mtag.pdf', 'I');


?>