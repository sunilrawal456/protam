<?php
namespace Modules\Admin\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\{Quote,QuotationCustomerDetail,QuoteAmount};

class AdminQuotationController extends Controller
{
    public function index()  {
        
        $quotes = Quote::whereIn('id', function($query) {
                $query->selectRaw('MAX(id)')
                      ->from('quotes')
                      ->groupBy('quotation_id');
            })
            ->orderBy('id', 'desc')
            ->get();
    
         return view('admin::quote.index',compact('quotes')) ;
      }
           
    public function viewQuotation($quotation_id)
    {
        $quotes = Quote::where('quotation_id', $quotation_id)->get();
        $total = Quote::where('quotation_id', $quotation_id)->sum('price'); 
        $quote = $quotes->first();
        return view('admin::quote.view', compact('quote', 'quotes','total','quotation_id'));
    }



    public function generatePdf($quotation_id){
    $quotes = Quote::where('quotation_id', $quotation_id)->get();
    $total = Quote::where('quotation_id', $quotation_id)->sum('price'); 
    $quote = $quotes->first();  
    $pdf = PDF::loadView('pdf.indexpdf', compact('quote', 'quotes', 'total'));
    return $pdf->download('quotation-'.$quote->folio.'.pdf');
  }
    
}