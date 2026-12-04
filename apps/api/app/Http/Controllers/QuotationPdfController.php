<?php
namespace App\Http\Controllers;
use App\Models\Quotation;
use Illuminate\Support\Facades\Gate;
use Dompdf\Dompdf;
use Dompdf\Options;
class QuotationPdfController {
 public function __invoke(Quotation $quotation){
 Gate::authorize('view',$quotation);
 $quotation->load('inquiry');
 $options=new Options();$options->set('isRemoteEnabled',false);$options->set('isPhpEnabled',false);$options->set('defaultFont','DejaVu Sans');
 $pdf=new Dompdf($options);
 $pdf->loadHtml(view('quotation',['q'=>$quotation])->render(),'UTF-8');$pdf->setPaper('A4');$pdf->render();
 return response($pdf->output(),200,['Content-Type'=>'application/pdf','Content-Disposition'=>'attachment; filename="quotation-'.$quotation->reference.'.pdf"','Cache-Control'=>'private, no-store']);
 }
}
