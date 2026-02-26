<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\Proposal;

class PdfController extends Controller
{
    //

    public function downloadProposal(Request $request)
    {
        // Load proposal and eager-load relations used by the PDF view
        $proposal = Proposal::where('slug', $request->slug)
            ->with(['sections', 'signatures', 'client', 'creator'])
            ->first();

        if (! $proposal) {
            abort(404, 'Proposal not found.');
        }
        // return view('pdf.proposal', compact('proposal'));
        // Render using the PDF view. The view contains an in-view PHP script
        // that prints page numbers; avoid duplicating page numbers here.
        $pdf = Pdf::loadView('pdf.proposal', compact('proposal'));
        $pdf->setBasePath(public_path());
        $pdf->setPaper('a4', 'portrait');
        $pdf->setOptions([
            'dpi' => 150,
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'isPhpEnabled' => true, // এটি যোগ করুন
        ]);

        $pdf->render();

         // Add page numbers using Canvas
        $canvas = $pdf->getCanvas();
        $canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
            // Skip cover page (page 1)
            if ($pageNumber > 1) {
                $text = "Page " . ($pageNumber - 1) . " of " . ($pageCount - 1);
                $font = $fontMetrics->getFont('helvetica', 'normal');
                $size = 9;

                $width = $fontMetrics->getTextWidth($text, $font, $size);
                $x = ($canvas->get_width() - $width) / 2;
                $y = $canvas->get_height() - 50;

                $canvas->text($x, $y, $text, $font, $size, array(0, 0, 0));
            }
        });


        // Force download with a safe filename
        return $pdf->download($proposal->slug . '.pdf');
    }
}
