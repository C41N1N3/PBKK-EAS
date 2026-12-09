<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;

final class PdfService
{
    public function renderViewToPdf(string $viewName, array $data): string
    {
        $html    = view($viewName, $data);
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return (string) $dompdf->output();
    }
}
