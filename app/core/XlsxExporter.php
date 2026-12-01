<?php
/**
 * Fresh Laundry POS - OpenXML (.xlsx) Exporter
 * 
 * Menghasilkan file spreadsheet Microsoft Excel (.xlsx) murni menggunakan
 * ekstensi PHP ZipArchive tanpa dependensi eksternal.
 */

class XlsxExporter
{
    private static array $namaBulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    /**
     * Escape XML entity untuk isi sel Excel
     */
    private static function xmlEscape(string|int|float|null $str): string
    {
        return htmlspecialchars((string) ($str ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Export Laporan Rekapitulasi ke Excel (.xlsx) dan langsung streaming ke browser
     * 
     * @param string $periodeLabel Contoh: "Rekapitulasi Bulanan - November 2026"
     * @param array $summary Ringkasan ['jumlah' => int, 'total' => float, 'qris_total' => float, 'tunai_total' => float]
     * @param array $transactions List detail transaksi
     * @param string $filename Nama file output (e.g. FreshLaundry_Rekap_Bulanan_November_2026.xlsx)
     */
    public static function exportRekap(
        string $periodeLabel,
        array $summary,
        array $transactions,
        string $filename,
        bool $returnFileOnly = false
    ): ?string {
        if (!class_exists('ZipArchive')) {
            die('Ekstensi PHP ZipArchive tidak aktif pada server.');
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'rekap_xlsx_');
        $zip = new ZipArchive();

        if ($zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            die('Gagal membuat file sementara untuk spreadsheet Excel.');
        }

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n" .
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' . "\n" .
            '  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' . "\n" .
            '  <Default Extension="xml" ContentType="application/xml"/>' . "\n" .
            '  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' . "\n" .
            '  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' . "\n" .
            '  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' . "\n" .
            '</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n" .
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n" .
            '  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>' . "\n" .
            '</Relationships>';
        $zip->addFromString('_rels/.rels', $rels);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n" .
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . "\n" .
            '  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>' . "\n" .
            '  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' . "\n" .
            '</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $wb = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n" .
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' . "\n" .
            '  <sheets>' . "\n" .
            '    <sheet name="Rekapitulasi" sheetId="1" r:id="rId1"/>' . "\n" .
            '  </sheets>' . "\n" .
            '</workbook>';
        $zip->addFromString('xl/workbook.xml', $wb);

        // 5. xl/styles.xml
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n" .
            '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . "\n" .
            '  <numFmts count="3">' . "\n" .
            '    <numFmt numFmtId="164" formatCode="&quot;Rp &quot;#,##0"/>' . "\n" .
            '    <numFmt numFmtId="165" formatCode="#,##0.0&quot; KG&quot;"/>' . "\n" .
            '    <numFmt numFmtId="166" formatCode="yyyy-mm-dd hh:mm"/>' . "\n" .
            '  </numFmts>' . "\n" .
            '  <fonts count="6">' . "\n" .
            '    <font><sz val="11"/><name val="Calibri"/><color rgb="FF1E293B"/></font>' . "\n" .
            '    <font><b/><sz val="11"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>' . "\n" .
            '    <font><b/><sz val="16"/><name val="Calibri"/><color rgb="FF1749A5"/></font>' . "\n" .
            '    <font><b/><sz val="12"/><name val="Calibri"/><color rgb="FF1E293B"/></font>' . "\n" .
            '    <font><b/><sz val="11"/><name val="Calibri"/><color rgb="FF1E293B"/></font>' . "\n" .
            '    <font><i/><sz val="10"/><name val="Calibri"/><color rgb="FF64748B"/></font>' . "\n" .
            '  </fonts>' . "\n" .
            '  <fills count="4">' . "\n" .
            '    <fill><patternFill patternType="none"/></fill>' . "\n" .
            '    <fill><patternFill patternType="gray125"/></fill>' . "\n" .
            '    <fill><patternFill patternType="solid"><fgColor rgb="FF1749A5"/><bgColor indexed="64"/></patternFill></fill>' . "\n" .
            '    <fill><patternFill patternType="solid"><fgColor rgb="FFEFF6FF"/><bgColor indexed="64"/></patternFill></fill>' . "\n" .
            '  </fills>' . "\n" .
            '  <borders count="3">' . "\n" .
            '    <border><left/><right/><top/><bottom/></border>' . "\n" .
            '    <border>' . "\n" .
            '      <left style="thin"><color rgb="FFCBD5E1"/></left>' . "\n" .
            '      <right style="thin"><color rgb="FFCBD5E1"/></right>' . "\n" .
            '      <top style="thin"><color rgb="FFCBD5E1"/></top>' . "\n" .
            '      <bottom style="thin"><color rgb="FFCBD5E1"/></bottom>' . "\n" .
            '    </border>' . "\n" .
            '    <border>' . "\n" .
            '      <left style="thin"><color rgb="FFCBD5E1"/></left>' . "\n" .
            '      <right style="thin"><color rgb="FFCBD5E1"/></right>' . "\n" .
            '      <top style="thin"><color rgb="FF1E293B"/></top>' . "\n" .
            '      <bottom style="double"><color rgb="FF1E293B"/></bottom>' . "\n" .
            '    </border>' . "\n" .
            '  </borders>' . "\n" .
            '  <cellStyleXfs count="1">' . "\n" .
            '    <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>' . "\n" .
            '  </cellStyleXfs>' . "\n" .
            '  <cellXfs count="16">' . "\n" .
            '    <!-- 0: Default --> <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>' . "\n" .
            '    <!-- 1: Title --> <xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>' . "\n" .
            '    <!-- 2: Subtitle --> <xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1"/>' . "\n" .
            '    <!-- 3: Timestamp --> <xf numFmtId="0" fontId="5" fillId="0" borderId="0" xfId="0" applyFont="1"/>' . "\n" .
            '    <!-- 4: Summary Section Header --> <xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>' . "\n" .
            '    <!-- 5: Summary Label --> <xf numFmtId="0" fontId="4" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"/>' . "\n" .
            '    <!-- 6: Summary Value (Number) --> <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"><alignment horizontal="right"/></xf>' . "\n" .
            '    <!-- 7: Summary Value (Currency) --> <xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right"/></xf>' . "\n" .
            '    <!-- 8: Table Header Blue --> <xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' . "\n" .
            '    <!-- 9: Table Data Left (Text) --> <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"><alignment vertical="center"/></xf>' . "\n" .
            '    <!-- 10: Table Data Center --> <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"><alignment horizontal="center" vertical="center"/></xf>' . "\n" .
            '    <!-- 11: Table Data Weight --> <xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' . "\n" .
            '    <!-- 12: Table Data Currency --> <xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' . "\n" .
            '    <!-- 13: Table Total Label --> <xf numFmtId="0" fontId="4" fillId="3" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center"/></xf>' . "\n" .
            '    <!-- 14: Table Total Weight --> <xf numFmtId="165" fontId="4" fillId="3" borderId="2" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' . "\n" .
            '    <!-- 15: Table Total Currency --> <xf numFmtId="164" fontId="4" fillId="3" borderId="2" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' . "\n" .
            '  </cellXfs>' . "\n" .
            '</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. Data & Worksheet Generation
        $m = (int) date('n');
        $namaBln = self::$namaBulanIndo[$m] ?? date('F');
        $waktuUnduh = date('d') . ' ' . $namaBln . ' ' . date('Y, H:i') . ' WIB';

        $totalTrx   = (int) ($summary['jumlah'] ?? count($transactions));
        $totalUang  = (float) ($summary['total'] ?? 0.0);
        $qrisTotal  = (float) ($summary['qris_total'] ?? ($summary['methods']['QRISS']['total'] ?? ($summary['methods']['QRIS']['total'] ?? 0.0)));
        $tunaiTotal = (float) ($summary['tunai_total'] ?? ($summary['methods']['Tunai']['total'] ?? 0.0));

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $sheetXml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' . "\n";
        $sheetXml .= '  <cols>' . "\n";
        $sheetXml .= '    <col min="1" max="1" width="6" customWidth="1"/>' . "\n";
        $sheetXml .= '    <col min="2" max="2" width="18" customWidth="1"/>' . "\n";
        $sheetXml .= '    <col min="3" max="3" width="22" customWidth="1"/>' . "\n";
        $sheetXml .= '    <col min="4" max="4" width="26" customWidth="1"/>' . "\n";
        $sheetXml .= '    <col min="5" max="5" width="20" customWidth="1"/>' . "\n";
        $sheetXml .= '    <col min="6" max="6" width="14" customWidth="1"/>' . "\n";
        $sheetXml .= '    <col min="7" max="7" width="16" customWidth="1"/>' . "\n";
        $sheetXml .= '    <col min="8" max="8" width="20" customWidth="1"/>' . "\n";
        $sheetXml .= '    <col min="9" max="9" width="18" customWidth="1"/>' . "\n";
        $sheetXml .= '  </cols>' . "\n";
        $sheetXml .= '  <sheetData>' . "\n";

        // Row 1: FRESH LAUNDRY
        $sheetXml .= '    <row r="1" ht="26" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A1" s="1" t="inlineStr"><is><t>FRESH LAUNDRY</t></is></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 2: LAPORAN REKAPITULASI TRANSAKSI
        $sheetXml .= '    <row r="2" ht="20" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A2" s="2" t="inlineStr"><is><t>LAPORAN REKAPITULASI TRANSAKSI</t></is></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 3: Periode
        $sheetXml .= '    <row r="3" ht="18" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A3" s="0" t="inlineStr"><is><t>Periode: ' . self::xmlEscape($periodeLabel) . '</t></is></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 4: Waktu Unduh
        $sheetXml .= '    <row r="4" ht="18" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A4" s="3" t="inlineStr"><is><t>Waktu Unduh: ' . self::xmlEscape($waktuUnduh) . '</t></is></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 6: RINGKASAN LAPORAN Header
        $sheetXml .= '    <row r="6" ht="22" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A6" s="4" t="inlineStr"><is><t>RINGKASAN LAPORAN</t></is></c>' . "\n";
        $sheetXml .= '      <c r="B6" s="4"/>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 7: Jumlah Transaksi
        $sheetXml .= '    <row r="7" ht="19" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A7" s="5" t="inlineStr"><is><t>Jumlah Transaksi</t></is></c>' . "\n";
        $sheetXml .= '      <c r="B7" s="6"><v>' . (int) $totalTrx . '</v></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 8: Total Pendapatan
        $sheetXml .= '    <row r="8" ht="19" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A8" s="5" t="inlineStr"><is><t>Total Pendapatan</t></is></c>' . "\n";
        $sheetXml .= '      <c r="B8" s="7"><v>' . (float) $totalUang . '</v></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 9: Total Pembayaran QRISS
        $sheetXml .= '    <row r="9" ht="19" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A9" s="5" t="inlineStr"><is><t>Total Pembayaran QRISS</t></is></c>' . "\n";
        $sheetXml .= '      <c r="B9" s="7"><v>' . (float) $qrisTotal . '</v></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 10: Total Pembayaran Tunai
        $sheetXml .= '    <row r="10" ht="19" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A10" s="5" t="inlineStr"><is><t>Total Pembayaran Tunai</t></is></c>' . "\n";
        $sheetXml .= '      <c r="B10" s="7"><v>' . (float) $tunaiTotal . '</v></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Row 12: Header Tabel Rincian Transaksi
        $sheetXml .= '    <row r="12" ht="26" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A12" s="8" t="inlineStr"><is><t>No.</t></is></c>' . "\n";
        $sheetXml .= '      <c r="B12" s="8" t="inlineStr"><is><t>Nomor Nota</t></is></c>' . "\n";
        $sheetXml .= '      <c r="C12" s="8" t="inlineStr"><is><t>Tanggal Transaksi</t></is></c>' . "\n";
        $sheetXml .= '      <c r="D12" s="8" t="inlineStr"><is><t>Nama Pelanggan</t></is></c>' . "\n";
        $sheetXml .= '      <c r="E12" s="8" t="inlineStr"><is><t>Jenis Layanan</t></is></c>' . "\n";
        $sheetXml .= '      <c r="F12" s="8" t="inlineStr"><is><t>Berat (KG)</t></is></c>' . "\n";
        $sheetXml .= '      <c r="G12" s="8" t="inlineStr"><is><t>Harga per KG</t></is></c>' . "\n";
        $sheetXml .= '      <c r="H12" s="8" t="inlineStr"><is><t>Total Pembayaran</t></is></c>' . "\n";
        $sheetXml .= '      <c r="I12" s="8" t="inlineStr"><is><t>Metode Pembayaran</t></is></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        $startRow = 13;
        $currentRow = $startRow;
        $sumBerat = 0.0;
        $sumBayar = 0.0;

        if (empty($transactions)) {
            $sheetXml .= '    <row r="' . $currentRow . '" ht="24" customHeight="1">' . "\n";
            $sheetXml .= '      <c r="A' . $currentRow . '" s="10" t="inlineStr"><is><t>-</t></is></c>' . "\n";
            $sheetXml .= '      <c r="B' . $currentRow . '" s="9" t="inlineStr"><is><t>Tidak ada data transaksi pada periode ini.</t></is></c>' . "\n";
            $sheetXml .= '      <c r="C' . $currentRow . '" s="9"/>' . "\n";
            $sheetXml .= '      <c r="D' . $currentRow . '" s="9"/>' . "\n";
            $sheetXml .= '      <c r="E' . $currentRow . '" s="9"/>' . "\n";
            $sheetXml .= '      <c r="F' . $currentRow . '" s="11"><v>0.0</v></c>' . "\n";
            $sheetXml .= '      <c r="G' . $currentRow . '" s="12"><v>0</v></c>' . "\n";
            $sheetXml .= '      <c r="H' . $currentRow . '" s="12"><v>0</v></c>' . "\n";
            $sheetXml .= '      <c r="I' . $currentRow . '" s="10" t="inlineStr"><is><t>-</t></is></c>' . "\n";
            $sheetXml .= '    </row>' . "\n";
            $dataEndRow = $currentRow;
            $currentRow++;
        } else {
            foreach ($transactions as $idx => $trx) {
                $no = $idx + 1;
                $berat = (float) ($trx['berat_pakaian'] ?? 0.0);
                $hargaPerKg = (float) ($trx['harga_per_kg'] ?? 0.0);
                $totalPembayaran = (float) ($trx['total_pembayaran'] ?? 0.0);
                $sumBerat += $berat;
                $sumBayar += $totalPembayaran;

                $sheetXml .= '    <row r="' . $currentRow . '" ht="20" customHeight="1">' . "\n";
                $sheetXml .= '      <c r="A' . $currentRow . '" s="10"><v>' . $no . '</v></c>' . "\n";
                $sheetXml .= '      <c r="B' . $currentRow . '" s="10" t="inlineStr"><is><t>' . self::xmlEscape($trx['nomor_nota'] ?? '') . '</t></is></c>' . "\n";
                $sheetXml .= '      <c r="C' . $currentRow . '" s="10" t="inlineStr"><is><t>' . self::xmlEscape($trx['tanggal_transaksi'] ?? '') . '</t></is></c>' . "\n";
                $sheetXml .= '      <c r="D' . $currentRow . '" s="9" t="inlineStr"><is><t>' . self::xmlEscape($trx['nama_pelanggan'] ?? '') . '</t></is></c>' . "\n";
                $sheetXml .= '      <c r="E' . $currentRow . '" s="9" t="inlineStr"><is><t>' . self::xmlEscape($trx['jenis_layanan'] ?? '') . '</t></is></c>' . "\n";
                $sheetXml .= '      <c r="F' . $currentRow . '" s="11"><v>' . $berat . '</v></c>' . "\n";
                $sheetXml .= '      <c r="G' . $currentRow . '" s="12"><v>' . $hargaPerKg . '</v></c>' . "\n";
                $sheetXml .= '      <c r="H' . $currentRow . '" s="12"><v>' . $totalPembayaran . '</v></c>' . "\n";
                $sheetXml .= '      <c r="I' . $currentRow . '" s="10" t="inlineStr"><is><t>' . self::xmlEscape($trx['metode_pembayaran'] ?? '') . '</t></is></c>' . "\n";
                $sheetXml .= '    </row>' . "\n";

                $currentRow++;
            }
            $dataEndRow = $currentRow - 1;
        }

        // Baris Total Keseluruhan
        $totalRowNum = $currentRow;
        $sheetXml .= '    <row r="' . $totalRowNum . '" ht="24" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A' . $totalRowNum . '" s="13" t="inlineStr"><is><t>Total</t></is></c>' . "\n";
        $sheetXml .= '      <c r="B' . $totalRowNum . '" s="13"/>' . "\n";
        $sheetXml .= '      <c r="C' . $totalRowNum . '" s="13"/>' . "\n";
        $sheetXml .= '      <c r="D' . $totalRowNum . '" s="13"/>' . "\n";
        $sheetXml .= '      <c r="E' . $totalRowNum . '" s="13"/>' . "\n";
        $sheetXml .= '      <c r="F' . $totalRowNum . '" s="14"><v>' . $sumBerat . '</v></c>' . "\n";
        $sheetXml .= '      <c r="G' . $totalRowNum . '" s="13"/>' . "\n";
        $sheetXml .= '      <c r="H' . $totalRowNum . '" s="15"><v>' . $sumBayar . '</v></c>' . "\n";
        $sheetXml .= '      <c r="I' . $totalRowNum . '" s="13"/>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        // Baris Footer Dokumen Spreadsheet
        $footerRowNum = $totalRowNum + 2;
        $sheetXml .= '    <row r="' . $footerRowNum . '" ht="20" customHeight="1">' . "\n";
        $sheetXml .= '      <c r="A' . $footerRowNum . '" s="3" t="inlineStr"><is><t>@Fresh Laundry - Sistem Kasir Laundry</t></is></c>' . "\n";
        $sheetXml .= '    </row>' . "\n";

        $sheetXml .= '  </sheetData>' . "\n";

        // AutoFilter (A12:I{dataEndRow})
        $sheetXml .= '  <autoFilter ref="A12:I' . $dataEndRow . '"/>' . "\n";

        // Merge Cells
        $merges = [
            'A6:B6',
            'A' . $totalRowNum . ':E' . $totalRowNum,
            'A' . $footerRowNum . ':I' . $footerRowNum
        ];
        if (empty($transactions)) {
            $merges[] = 'B13:E13';
        }
        $sheetXml .= '  <mergeCells count="' . count($merges) . '">' . "\n";
        foreach ($merges as $mRef) {
            $sheetXml .= '    <mergeCell ref="' . $mRef . '"/>' . "\n";
        }
        $sheetXml .= '  </mergeCells>' . "\n";

        // Header & Footer Cetak Spreadsheet
        $sheetXml .= '  <headerFooter>' . "\n";
        $sheetXml .= '    <oddFooter>&amp;C@Fresh Laundry - Sistem Kasir Laundry</oddFooter>' . "\n";
        $sheetXml .= '  </headerFooter>' . "\n";

        $sheetXml .= '</worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();

        if ($returnFileOnly) {
            return $tempFile;
        }

        // Bersihkan output buffer sebelum streaming binary
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        // Set Header HTTP untuk file download .xlsx
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . rawurlencode($filename) . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
        header('Content-Transfer-Encoding: binary');
        header('Content-Length: ' . filesize($tempFile));
        header('Cache-Control: max-age=0, no-cache, no-store, must-revalidate');
        header('Pragma: public');
        header('Expires: 0');

        readfile($tempFile);
        @unlink($tempFile);
        exit;
    }
}
