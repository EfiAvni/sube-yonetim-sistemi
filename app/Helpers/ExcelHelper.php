<?php

namespace App\Helpers;

class ExcelHelper
{
    public static function export($sheets, $filename)
    {
        // Simple raw XLSX generator adapted from config.php output_excel_multi
        $filename = basename(preg_replace('/\.[^.]+$/', '', $filename)) . '.xlsx';
        $tmpfile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new \ZipArchive();
        $zip->open($tmpfile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        $strings = [];
        $addStr = function($v) use (&$strings) {
            $v = (string)$v;
            if (!in_array($v, $strings, true)) $strings[] = $v;
            return array_search($v, $strings, true);
        };

        $sheetXmls = [];
        $sheetNames = [];

        foreach ($sheets as $sheetData) {
            $name = mb_substr($sheetData['name'] ?? 'Sheet', 0, 31);
            $sheetNames[] = $name;
            $rows = $sheetData['rows'] ?? [];

            $maxCols = 0;
            foreach ($rows as $row) {
                if (is_array($row)) $maxCols = max($maxCols, count($row));
            }

            $colDefs = "<cols>\n";
            for ($i = 0; $i < $maxCols; $i++) {
                $width = ($i === 0) ? 30 : 11;
                $colDefs .= "<col min=\"" . ($i + 1) . "\" max=\"" . ($i + 1) . "\" width=\"$width\" customWidth=\"1\"/>\n";
            }
            $colDefs .= "</cols>\n";

            $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>\n"
                 . "<worksheet xmlns=\"http://schemas.openxmlformats.org/spreadsheetml/2006/main\">\n"
                 . $colDefs
                 . "<sheetData>\n";

            foreach ($rows as $rIdx => $row) {
                if (!is_array($row) || empty($row)) continue;

                $height = ($rIdx === 0 || $rIdx === 2) ? 25 : 20;
                $xml .= "<row r=\"" . ($rIdx + 1) . "\" ht=\"$height\" customHeight=\"1\">\n";

                foreach ($row as $cIdx => $cell) {
                    $val = is_array($cell) ? ($cell['v'] ?? '') : $cell;
                    $sty = is_array($cell) ? ($cell['s'] ?? 0) : 0;

                    $col = '';
                    $c = $cIdx;
                    while ($c >= 0) {
                        $col = chr(65 + ($c % 26)) . $col;
                        $c = intval($c / 26) - 1;
                    }
                    $ref = $col . ($rIdx + 1);
                    $strVal = (string)$val;

                    if ($strVal === '') {
                        if ($sty > 0) $xml .= "<c r=\"$ref\" s=\"$sty\"/>\n";
                    } elseif (is_numeric($val) && !preg_match('/^0\d/', $strVal)) {
                        $numVal = is_int($val) ? $val : $strVal;
                        $xml .= "<c r=\"$ref\" s=\"$sty\"><v>$numVal</v></c>\n";
                    } else {
                        $sIdx = $addStr($strVal);
                        $xml .= "<c r=\"$ref\" t=\"s\" s=\"$sty\"><v>$sIdx</v></c>\n";
                    }
                }
                $xml .= "</row>\n";
            }
            $xml .= "</sheetData>\n</worksheet>";
            $sheetXmls[] = $xml;
        }

        $n = count($sheets);

        $ct = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<Types xmlns=\"http://schemas.openxmlformats.org/package/2006/content-types\">\n<Default Extension=\"rels\" ContentType=\"application/vnd.openxmlformats-package.relationships+xml\"/>\n<Default Extension=\"xml\" ContentType=\"application/xml\"/>\n<Override PartName=\"/xl/workbook.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml\"/>\n<Override PartName=\"/xl/styles.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml\"/>\n<Override PartName=\"/xl/sharedStrings.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml\"/>\n";
        for ($i = 1; $i <= $n; $i++) {
            $ct .= "<Override PartName=\"/xl/worksheets/sheet$i.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml\"/>\n";
        }
        $ct .= "</Types>";
        $zip->addFromString('[Content_Types].xml', $ct);

        $rels = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<Relationships xmlns=\"http://schemas.openxmlformats.org/package/2006/relationships\">\n<Relationship Id=\"rId1\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument\" Target=\"xl/workbook.xml\"/>\n</Relationships>";
        $zip->addFromString('_rels/.rels', $rels);

        $wb = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<workbook xmlns=\"http://schemas.openxmlformats.org/spreadsheetml/2006/main\" xmlns:r=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships\">\n<sheets>\n";
        for ($i = 1; $i <= $n; $i++) {
            $wb .= "<sheet name=\"" . htmlspecialchars($sheetNames[$i-1]) . "\" sheetId=\"$i\" r:id=\"rId$i\"/>\n";
        }
        $wb .= "</sheets>\n</workbook>";
        $zip->addFromString('xl/workbook.xml', $wb);

        $wbrels = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<Relationships xmlns=\"http://schemas.openxmlformats.org/package/2006/relationships\">\n<Relationship Id=\"rIdStyles\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles\" Target=\"styles.xml\"/>\n<Relationship Id=\"rIdStrings\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings\" Target=\"sharedStrings.xml\"/>\n";
        for ($i = 1; $i <= $n; $i++) {
            $wbrels .= "<Relationship Id=\"rId$i\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet\" Target=\"worksheets/sheet$i.xml\"/>\n";
        }
        $wbrels .= "</Relationships>";
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbrels);

        $styles = "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>\n<styleSheet xmlns=\"http://schemas.openxmlformats.org/spreadsheetml/2006/main\">\n<fonts count=\"4\">\n<font><sz val=\"11\"/><name val=\"Calibri\"/></font>\n<font><sz val=\"12\"/><b/><color rgb=\"FFFFFFFF\"/><name val=\"Calibri\"/></font>\n<font><sz val=\"11\"/><i/><color rgb=\"FF666666\"/><name val=\"Calibri\"/></font>\n<font><sz val=\"11\"/><b/><name val=\"Calibri\"/></font>\n</fonts>\n<fills count=\"4\">\n<fill><patternFill patternType=\"none\"/></fill>\n<fill><patternFill patternType=\"gray125\"/></fill>\n<fill><patternFill patternType=\"solid\"><fgColor rgb=\"FF1A1A2E\"/></patternFill></fill>\n<fill><patternFill patternType=\"solid\"><fgColor rgb=\"FFC9A84C\"/></patternFill></fill>\n</fills>\n<borders count=\"2\">\n<border><left/><right/><top/><bottom/><diagonal/></border>\n<border><left style=\"thin\"><color auto=\"1\"/></left><right style=\"thin\"><color auto=\"1\"/></right><top style=\"thin\"><color auto=\"1\"/></top><bottom style=\"thin\"><color auto=\"1\"/></bottom><diagonal/></border>\n</borders>\n<cellXfs count=\"7\">\n<xf numFmtId=\"0\" fontId=\"0\" fillId=\"0\" borderId=\"0\" xfId=\"0\"/>\n<xf numFmtId=\"0\" fontId=\"1\" fillId=\"2\" borderId=\"0\" xfId=\"0\" applyFont=\"1\" applyFill=\"1\">\n<alignment horizontal=\"left\" vertical=\"center\"/>\n</xf>\n<xf numFmtId=\"0\" fontId=\"2\" fillId=\"0\" borderId=\"0\" xfId=\"0\" applyFont=\"1\">\n<alignment horizontal=\"left\" vertical=\"center\"/>\n</xf>\n<xf numFmtId=\"0\" fontId=\"1\" fillId=\"2\" borderId=\"1\" xfId=\"0\" applyFont=\"1\" applyFill=\"1\" applyBorder=\"1\">\n<alignment horizontal=\"center\" vertical=\"center\" wrapText=\"1\"/>\n</xf>\n<xf numFmtId=\"0\" fontId=\"3\" fillId=\"3\" borderId=\"1\" xfId=\"0\" applyFont=\"1\" applyFill=\"1\" applyBorder=\"1\">\n<alignment horizontal=\"center\" vertical=\"center\"/>\n</xf>\n<xf numFmtId=\"0\" fontId=\"0\" fillId=\"0\" borderId=\"1\" xfId=\"0\" applyBorder=\"1\">\n<alignment horizontal=\"left\" vertical=\"center\"/>\n</xf>\n<xf numFmtId=\"0\" fontId=\"0\" fillId=\"0\" borderId=\"1\" xfId=\"0\" applyBorder=\"1\">\n<alignment horizontal=\"center\" vertical=\"center\"/>\n</xf>\n</cellXfs>\n</styleSheet>";
        $zip->addFromString('xl/styles.xml', $styles);

        $sstXml = "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>\n<sst xmlns=\"http://schemas.openxmlformats.org/spreadsheetml/2006/main\" count=\"" . count($strings) . "\" uniqueCount=\"" . count($strings) . "\">\n";
        foreach ($strings as $str) {
            $sstXml .= "<si><t xml:space=\"preserve\">" . htmlspecialchars($str) . "</t></si>\n";
        }
        $sstXml .= "</sst>";
        $zip->addFromString('xl/sharedStrings.xml', $sstXml);

        foreach ($sheetXmls as $i => $xml) {
            $zip->addFromString('xl/worksheets/sheet' . ($i + 1) . '.xml', $xml);
        }

        $zip->close();

        return response()->download($tmpfile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"'
        ])->deleteFileAfterSend(true);
    }
}
