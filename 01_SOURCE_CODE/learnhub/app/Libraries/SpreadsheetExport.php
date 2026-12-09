<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;

class SpreadsheetExport
{
    /**
     * @param list<array{title:string,key:string,type?:string}> $columns
     * @param list<array<string,mixed>> $rows
     */
    public static function downloadExcel(ResponseInterface $response, string $filename, string $title, array $columns, array $rows): ResponseInterface
    {
        $escape = static fn (string $value): string => htmlspecialchars(
            preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $value) ?? '',
            ENT_XML1 | ENT_QUOTES,
            'UTF-8'
        );

        $columnCount = count($columns);
        $xml         = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<?mso-application progid="Excel.Sheet"?>'
            . '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            . ' xmlns:o="urn:schemas-microsoft-com:office:office"'
            . ' xmlns:x="urn:schemas-microsoft-com:office:excel"'
            . ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            . '<DocumentProperties xmlns="urn:schemas-microsoft-com:office:office"><Author>LEARNHUB LMS</Author>'
            . '<Created>' . gmdate('Y-m-d\TH:i:s\Z') . '</Created></DocumentProperties>'
            . '<Styles>'
            . '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/>'
            . '<Font ss:FontName="Calibri" ss:Size="10" ss:Color="#1E293B"/>'
            . '<Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'
            . '<Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E2E8F0"/></Borders></Style>'
            . '<Style ss:ID="Title"><Font ss:FontName="Calibri" ss:Size="15" ss:Bold="1" ss:Color="#FFFFFF"/>'
            . '<Interior ss:Color="#4F46E5" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/></Style>'
            . '<Style ss:ID="Subtitle"><Font ss:FontName="Calibri" ss:Size="10" ss:Color="#334155"/>'
            . '<Interior ss:Color="#EEF2FF" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Header"><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/>'
            . '<Interior ss:Color="#1E293B" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/></Style>'
            . '<Style ss:ID="Body" ss:Parent="Default"><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Alternate" ss:Parent="Default"><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Number" ss:Parent="Default"><NumberFormat ss:Format="0.00"/></Style>'
            . '<Style ss:ID="AlternateNumber" ss:Parent="Default"><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/><NumberFormat ss:Format="0.00"/></Style>'
            . '</Styles><Worksheet ss:Name="Laporan LearnHub"><Table ss:ExpandedColumnCount="' . $columnCount . '" ss:ExpandedRowCount="' . (count($rows) + 3) . '">';

        foreach ($columns as $column) {
            $xml .= '<Column ss:Width="' . (($column['type'] ?? '') === 'number' ? '95' : '150') . '"/>';
        }

        $xml .= '<Row ss:Height="28"><Cell ss:StyleID="Title"><Data ss:Type="String">' . $escape($title) . '</Data></Cell>';
        for ($i = 1; $i < $columnCount; $i++) {
            $xml .= '<Cell ss:StyleID="Title"/>';
        }
        $xml .= '</Row><Row ss:Height="20"><Cell ss:StyleID="Subtitle"><Data ss:Type="String">'
            . $escape('LEARNHUB LMS | Dicetak ' . date('d/m/Y H:i') . ' WIB | ' . count($rows) . ' baris data')
            . '</Data></Cell>';
        for ($i = 1; $i < $columnCount; $i++) {
            $xml .= '<Cell ss:StyleID="Subtitle"/>';
        }
        $xml .= '</Row><Row ss:Height="24">';
        foreach ($columns as $column) {
            $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">' . $escape($column['title']) . '</Data></Cell>';
        }
        $xml .= '</Row>';

        foreach ($rows as $idx => $row) {
            $alt  = ($idx % 2 === 1);
            $xml .= '<Row ss:Height="20">';
            foreach ($columns as $column) {
                $val    = $row[$column['key']] ?? '';
                $isNum  = ($column['type'] ?? '') === 'number' && is_numeric($val);
                $style  = $isNum ? ($alt ? 'AlternateNumber' : 'Number') : ($alt ? 'Alternate' : 'Body');
                $ssType = $isNum ? 'Number' : 'String';
                $xml .= '<Cell ss:StyleID="' . $style . '"><Data ss:Type="' . $ssType . '">' . $escape((string) $val) . '</Data></Cell>';
            }
            $xml .= '</Row>';
        }

        $xml .= '</Table></Worksheet></Workbook>';

        return $response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($xml);
    }

    /**
     * @param list<array{title:string,key:string}> $columns
     * @param list<array<string,mixed>> $rows
     */
    public static function downloadCsv(ResponseInterface $response, string $filename, array $columns, array $rows): ResponseInterface
    {
        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, array_map(static fn (array $c): string => $c['title'], $columns));
        foreach ($rows as $row) {
            $line = [];
            foreach ($columns as $c) {
                $line[] = (string) ($row[$c['key']] ?? '');
            }
            fputcsv($fh, $line);
        }
        rewind($fh);
        $csv = (string) stream_get_contents($fh);
        fclose($fh);

        return $response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }
}
