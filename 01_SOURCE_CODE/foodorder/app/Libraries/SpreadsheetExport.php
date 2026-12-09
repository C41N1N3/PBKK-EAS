<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;

class SpreadsheetExport
{
    /**
     * @param list<array{title: string, key: string, type?: string}> $columns
     * @param list<array<string, mixed>> $rows
     */
    public static function download(ResponseInterface $response, string $filename, string $title, array $columns, array $rows): ResponseInterface
    {
        $escape = static fn (string $v): string => htmlspecialchars(
            preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v) ?? '',
            ENT_XML1 | ENT_QUOTES,
            'UTF-8'
        );

        $colCount = count($columns);
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            . '<?mso-application progid="Excel.Sheet"?>'
            . '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            . ' xmlns:o="urn:schemas-microsoft-com:office:office"'
            . ' xmlns:x="urn:schemas-microsoft-com:office:excel"'
            . ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            . '<DocumentProperties xmlns="urn:schemas-microsoft-com:office:office"><Author>FOODORDER</Author>'
            . '<Created>' . gmdate('Y-m-d\TH:i:s\Z') . '</Created></DocumentProperties>'
            . '<Styles>'
            . '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/>'
            . '<Font ss:FontName="Calibri" ss:Size="10" ss:Color="#231912"/>'
            . '<Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'
            . '<Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DDD1"/></Borders></Style>'
            . '<Style ss:ID="Title"><Font ss:FontName="Calibri" ss:Size="15" ss:Bold="1" ss:Color="#FFFFFF"/>'
            . '<Interior ss:Color="#C2410C" ss:Pattern="Solid"/><Alignment ss:Vertical="Center"/></Style>'
            . '<Style ss:ID="Subtitle"><Font ss:FontName="Calibri" ss:Size="10" ss:Color="#7C2D12"/>'
            . '<Interior ss:Color="#FFEDD5" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Header"><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/>'
            . '<Interior ss:Color="#9A3412" ss:Pattern="Solid"/><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/></Style>'
            . '<Style ss:ID="Body" ss:Parent="Default"><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Alternate" ss:Parent="Default"><Interior ss:Color="#FFFBF5" ss:Pattern="Solid"/></Style>'
            . '<Style ss:ID="Number" ss:Parent="Default"><NumberFormat ss:Format="#,##0"/></Style>'
            . '<Style ss:ID="AlternateNumber" ss:Parent="Default"><Interior ss:Color="#FFFBF5" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/></Style>'
            . '</Styles><Worksheet ss:Name="Laporan FoodOrder"><Table ss:ExpandedColumnCount="' . $colCount . '" ss:ExpandedRowCount="' . (count($rows) + 3) . '">';

        foreach ($columns as $col) {
            $xml .= '<Column ss:Width="' . (($col['type'] ?? '') === 'number' ? '115' : '155') . '"/>';
        }

        $xml .= '<Row ss:Height="28"><Cell ss:StyleID="Title"><Data ss:Type="String">' . $escape($title) . '</Data></Cell>';
        for ($i = 1; $i < $colCount; $i++) {
            $xml .= '<Cell ss:StyleID="Title"/>';
        }
        $xml .= '</Row><Row ss:Height="20"><Cell ss:StyleID="Subtitle"><Data ss:Type="String">'
            . $escape('FOODORDER | Dicetak ' . date('d/m/Y H:i') . ' WIB | ' . count($rows) . ' data')
            . '</Data></Cell>';
        for ($i = 1; $i < $colCount; $i++) {
            $xml .= '<Cell ss:StyleID="Subtitle"/>';
        }
        $xml .= '</Row><Row ss:Height="28">';
        foreach ($columns as $col) {
            $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">' . $escape($col['title']) . '</Data></Cell>';
        }
        $xml .= '</Row>';

        foreach ($rows as $idx => $row) {
            $xml .= '<Row>';
            foreach ($columns as $col) {
                $val     = $row[$col['key']] ?? '';
                $numeric = ($col['type'] ?? '') === 'number' && is_numeric($val);
                $style   = $numeric ? ($idx % 2 ? 'AlternateNumber' : 'Number') : ($idx % 2 ? 'Alternate' : 'Body');
                $xml .= '<Cell ss:StyleID="' . $style . '"><Data ss:Type="' . ($numeric ? 'Number' : 'String') . '">'
                    . $escape((string) $val) . '</Data></Cell>';
            }
            $xml .= '</Row>';
        }

        $xml .= '</Table></Worksheet></Workbook>';

        return $response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'no-store')
            ->setBody($xml);
    }
}
