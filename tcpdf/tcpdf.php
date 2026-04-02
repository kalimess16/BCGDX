<?php
/**
 * Bộ tạo PDF nội bộ tương thích giao diện gọi cơ bản của TCPDF,
 * đủ dùng cho chương trình BÁO CÁO GDX khi xuất báo cáo tổng hợp.
 * Không phụ thuộc internet hay LibreOffice.
 */
class TCPDF {
    protected $orientation = 'P';
    protected $unit = 'mm';
    protected $format = 'A4';
    protected $k = 72 / 25.4;
    protected $page_width = 210.0;
    protected $page_height = 297.0;
    protected $pages = array();
    protected $page = 0;
    protected $x = 10.0;
    protected $y = 10.0;
    protected $left_margin = 10.0;
    protected $top_margin = 10.0;
    protected $right_margin = 10.0;
    protected $bottom_margin = 10.0;
    protected $auto_page_break = true;
    protected $line_width = 0.2;
    protected $draw_color = '0 G';
    protected $text_color = '0 g';
    protected $font_family = 'timesvn';
    protected $font_style = '';
    protected $font_size = 12.0;
    protected $font_pt = 12.0;
    protected $font_files = array();
    protected $font_usage = array();
    protected $font_objects = array();
    protected $creator = 'BÁO CÁO GDX';
    protected $author = 'VBSP - Chi nhánh TP Đà Nẵng';
    protected $title = 'BÁO CÁO GDX';
    protected $subject = '';
    protected $keywords = '';
    protected $print_header = false;
    protected $print_footer = false;

    public function __construct($orientation = 'P', $unit = 'mm', $format = 'A4', $unicode = true, $encoding = 'UTF-8') {
        $this->orientation = strtoupper((string)$orientation) === 'L' ? 'L' : 'P';
        $this->unit = $unit;
        $this->setPageFormat($format, $this->orientation);
        $this->x = $this->left_margin;
        $this->y = $this->top_margin;
    }

    protected function setPageFormat($format, $orientation) {
        $sizes = array(
            'A4' => array(210.0, 297.0),
            'A3' => array(297.0, 420.0),
            'LETTER' => array(215.9, 279.4),
        );
        $format_key = strtoupper((string)$format);
        $size = isset($sizes[$format_key]) ? $sizes[$format_key] : $sizes['A4'];
        if ($orientation === 'L') {
            $this->page_width = max($size[0], $size[1]);
            $this->page_height = min($size[0], $size[1]);
        } else {
            $this->page_width = min($size[0], $size[1]);
            $this->page_height = max($size[0], $size[1]);
        }
        $this->format = $format_key;
    }

    public function SetCreator($value) { $this->creator = (string)$value; }
    public function SetAuthor($value) { $this->author = (string)$value; }
    public function SetTitle($value) { $this->title = (string)$value; }
    public function SetSubject($value) { $this->subject = (string)$value; }
    public function SetKeywords($value) { $this->keywords = (string)$value; }
    public function setPrintHeader($value) { $this->print_header = (bool)$value; }
    public function setPrintFooter($value) { $this->print_footer = (bool)$value; }
    public function SetMargins($left, $top, $right = null) {
        $this->left_margin = (float)$left;
        $this->top_margin = (float)$top;
        $this->right_margin = $right === null ? (float)$left : (float)$right;
        $this->x = $this->left_margin;
        $this->y = $this->top_margin;
    }
    public function SetAutoPageBreak($auto, $margin = 0) {
        $this->auto_page_break = (bool)$auto;
        $this->bottom_margin = (float)$margin;
    }
    public function SetLineWidth($width) {
        $this->line_width = max(0.05, (float)$width);
        if ($this->page > 0) { $this->append(sprintf("%.3F w\n", $this->line_width * $this->k)); }
    }
    public function setCellPaddings($left, $top = null, $right = null, $bottom = null) {
        // Hàm tương thích với TCPDF chuẩn.
        // Bộ dựng PDF nội bộ hiện chưa áp dụng padding ở mức ô,
        // nên giữ hàm rỗng để tránh lỗi fatal khi gọi từ mã ứng dụng.
        return;
    }

    public function SetDrawColor($r, $g = null, $b = null) {
        if ($g === null) { $g = $r; }
        if ($b === null) { $b = $g; }
        $this->draw_color = sprintf('%.3F %.3F %.3F RG', $r / 255, $g / 255, $b / 255);
        if ($this->page > 0) { $this->append($this->draw_color . "\n"); }
    }
    public function SetTextColor($r, $g = null, $b = null) {
        if ($g === null) { $g = $r; }
        if ($b === null) { $b = $g; }
        $this->text_color = sprintf('%.3F %.3F %.3F rg', $r / 255, $g / 255, $b / 255);
        if ($this->page > 0) { $this->append($this->text_color . "\n"); }
    }

    public function AddPage($orientation = '', $format = '') {
        $ori = $orientation ? strtoupper((string)$orientation) : $this->orientation;
        $fmt = $format ? strtoupper((string)$format) : $this->format;
        $this->setPageFormat($fmt, $ori === 'L' ? 'L' : 'P');
        $this->page++;
        $this->pages[$this->page] = '';
        $this->x = $this->left_margin;
        $this->y = $this->top_margin;
        $this->append("q\n");
        if ($this->page > 0) { $this->append(sprintf("%.3F w\n", $this->line_width * $this->k)); }
        $this->append($this->draw_color . "\n");
        $this->append($this->text_color . "\n");
    }

    protected function append($text) {
        if ($this->page <= 0) {
            $this->AddPage();
        }
        $this->pages[$this->page] .= $text;
    }

    public function SetFont($family, $style = '', $size = 12) {
        $family = strtolower((string)$family);
        if ($family === 'times' || $family === 'timesnewroman' || $family === 'times new roman') {
            $family = 'timesvn';
        }
        $style = strtoupper((string)$style);
        $style = str_replace('U', '', $style);
        if ($style === 'IB') { $style = 'BI'; }
        if (!in_array($style, array('', 'B', 'I', 'BI'), true)) {
            $style = '';
        }
        $this->font_family = $family;
        $this->font_style = $style;
        $this->font_size = (float)$size;
        $this->font_pt = (float)$size;
        $this->ensureFontLoaded($family, $style);
    }

    protected function getFontKey($family = null, $style = null) {
        $family = $family === null ? $this->font_family : strtolower((string)$family);
        $style = $style === null ? $this->font_style : strtoupper((string)$style);
        if ($family === 'times' || $family === 'timesnewroman' || $family === 'times new roman') {
            $family = 'timesvn';
        }
        $map = array(
            'timesvn' => array(
                '' => 'timesvn',
                'B' => 'timesvnb',
                'I' => 'timesvnbi',
                'BI' => 'timesvnbi',
            ),
        );
        if (!isset($map[$family])) {
            $family = 'timesvn';
        }
        return $map[$family][isset($map[$family][$style]) ? $style : ''];
    }

    protected function ensureFontLoaded($family = null, $style = null) {
        $font_key = $this->getFontKey($family, $style);
        if (isset($this->font_files[$font_key])) {
            return $font_key;
        }
        $font_file = __DIR__ . '/font/' . $font_key . '.php';
        if (!file_exists($font_file)) {
            throw new Exception('Không tìm thấy bộ font PDF: ' . $font_key);
        }
        $data = require $font_file;
        $data['font_key'] = $font_key;
        $data['ttf_path'] = __DIR__ . '/font/' . $data['ttf'];
        $this->font_files[$font_key] = $data;
        return $font_key;
    }

    protected function ensureFontUsage($font_key) {
        if (!isset($this->font_usage[$font_key])) {
            $this->font_usage[$font_key] = array();
        }
    }

    protected function utf8Chars($text) {
        $result = preg_split('//u', (string)$text, -1, PREG_SPLIT_NO_EMPTY);
        return is_array($result) ? $result : array();
    }

    protected function ordUtf8($char) {
        if (function_exists('mb_ord')) {
            return mb_ord($char, 'UTF-8');
        }
        if (function_exists('iconv')) {
            $u = unpack('N', iconv('UTF-8', 'UCS-4BE//IGNORE', $char));
            return isset($u[1]) ? (int)$u[1] : 0;
        }
        return 0;
    }

    protected function addUsedChars($font_key, $text) {
        $this->ensureFontUsage($font_key);
        foreach ($this->utf8Chars($text) as $char) {
            $code = $this->ordUtf8($char);
            if ($code >= 32 || $code === 10 || $code === 13 || $code === 9) {
                $this->font_usage[$font_key][$code] = true;
            }
        }
    }

    protected function getCharWidth($font_key, $code) {
        $font = $this->font_files[$font_key];
        if (isset($font['widths'][$code])) {
            return (int)$font['widths'][$code];
        }
        if (isset($font['widths'][32])) {
            return (int)$font['widths'][32];
        }
        return 500;
    }

    public function GetStringWidth($text) {
        $font_key = $this->ensureFontLoaded();
        $total = 0;
        foreach ($this->utf8Chars((string)$text) as $char) {
            $total += $this->getCharWidth($font_key, $this->ordUtf8($char));
        }
        return ($total / 1000) * $this->font_size / $this->k;
    }

    public function getStringHeight($w, $txt, $reseth = false, $autopadding = true, $cellpadding = 0, $border = 0) {
        $lines = $this->wrapText($w, $txt);
        $line_height = max(3.0, $this->font_size * 0.48 + 0.8);
        return max($line_height, count($lines) * $line_height + 1.0);
    }

    public function GetPageWidth() { return $this->page_width; }
    public function GetPageHeight() { return $this->page_height; }
    public function GetX() { return $this->x; }
    public function GetY() { return $this->y; }
    public function SetX($x) { $this->x = (float)$x; }
    public function SetY($y) { $this->y = (float)$y; }
    public function SetXY($x, $y) { $this->x = (float)$x; $this->y = (float)$y; }
    public function Ln($h = null) {
        $this->x = $this->left_margin;
        $this->y += $h === null ? ($this->font_size * 0.48 + 1.2) : (float)$h;
    }

    protected function checkPageBreak($height) {
        if ($this->auto_page_break && ($this->y + $height) > ($this->page_height - $this->bottom_margin)) {
            $this->AddPage($this->orientation, $this->format);
        }
    }

    protected function mmToPt($value) {
        return $value * $this->k;
    }

    protected function pdfY($y_mm) {
        return ($this->page_height - $y_mm) * $this->k;
    }

    protected function textHex($text) {
        if ($text === '') {
            return '';
        }
        if (function_exists('iconv')) {
            $bin = @iconv('UTF-8', 'UTF-16BE//IGNORE', $text);
        } else {
            $bin = function_exists('iconv') ? @iconv('UTF-8', 'UTF-16BE//IGNORE', $text) : '';
        }
        return strtoupper(bin2hex($bin === false ? '' : $bin));
    }

    protected function writeText($x, $y, $text, $align = 'L', $width = 0) {
        $font_key = $this->ensureFontLoaded();
        $this->addUsedChars($font_key, $text);
        $font_id = $this->font_files[$font_key]['font_key'];
        $txt_width = $this->GetStringWidth($text);
        $offset_x = 0;
        if ($align === 'C' && $width > 0) {
            $offset_x = max(0, ($width - $txt_width) / 2);
        } elseif ($align === 'R' && $width > 0) {
            $offset_x = max(0, $width - $txt_width);
        }
        $x_pt = $this->mmToPt($x + $offset_x);
        $y_pt = $this->pdfY($y) - ($this->font_pt * 0.82);
        $hex = $this->textHex($text);
        $this->append("BT\n");
        $this->append($this->text_color . "\n");
        $this->append(sprintf("/%s %.3F Tf\n", $font_id, $this->font_pt));
        $this->append(sprintf("1 0 0 1 %.3F %.3F Tm\n", $x_pt, $y_pt));
        $this->append('<' . $hex . "> Tj\nET\n");
    }

    protected function normalizeBorder($border) {
        if ($border === 1 || $border === '1') {
            return 'LTRB';
        }
        return strtoupper((string)$border);
    }

    protected function drawBorder($x, $y, $w, $h, $border) {
        $border = $this->normalizeBorder($border);
        if ($border === '' || $border === '0') {
            return;
        }
        if ($border === 'LTRB' || $border === 'LRBT' || $border === 'TRUE') {
            $this->Rect($x, $y, $w, $h);
            return;
        }
        if (strpos($border, 'L') !== false) { $this->Line($x, $y, $x, $y + $h); }
        if (strpos($border, 'R') !== false) { $this->Line($x + $w, $y, $x + $w, $y + $h); }
        if (strpos($border, 'T') !== false) { $this->Line($x, $y, $x + $w, $y); }
        if (strpos($border, 'B') !== false) { $this->Line($x, $y + $h, $x + $w, $y + $h); }
    }

    public function Cell($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '') {
        $w = (float)$w;
        $h = $h > 0 ? (float)$h : max(4.0, $this->font_size * 0.48 + 1.5);
        $this->checkPageBreak($h);
        $x = $this->x;
        $y = $this->y;
        $this->drawBorder($x, $y, $w, $h, $border);
        if ($txt !== '') {
            $this->writeText($x + 1.0, $y + 1.1, (string)$txt, $align === '' ? 'L' : $align, max(0, $w - 2.0));
        }
        if ($ln > 0) {
            $this->x = $this->left_margin;
            $this->y += $h;
        } else {
            $this->x += $w;
        }
    }

    protected function wrapText($w, $txt) {
        $max_w = max(1.0, (float)$w - 2.0);
        $paragraphs = preg_split("/(\r\n|\r|\n)/u", (string)$txt);
        $all = array();
        foreach ($paragraphs as $paragraph) {
            $paragraph = trim((string)$paragraph);
            if ($paragraph === '') {
                $all[] = '';
                continue;
            }
            $words = preg_split('/\s+/u', $paragraph);
            $line = '';
            foreach ($words as $word) {
                $candidate = $line === '' ? $word : ($line . ' ' . $word);
                if ($this->GetStringWidth($candidate) <= $max_w) {
                    $line = $candidate;
                    continue;
                }
                if ($line !== '') {
                    $all[] = $line;
                    $line = '';
                }
                if ($this->GetStringWidth($word) <= $max_w) {
                    $line = $word;
                } else {
                    $chunk = '';
                    foreach ($this->utf8Chars($word) as $char) {
                        $candidate = $chunk . $char;
                        if ($chunk !== '' && $this->GetStringWidth($candidate) > $max_w) {
                            $all[] = $chunk;
                            $chunk = $char;
                        } else {
                            $chunk = $candidate;
                        }
                    }
                    $line = $chunk;
                }
            }
            $all[] = $line;
        }
        if (empty($all)) {
            $all[] = '';
        }
        return $all;
    }

    public function MultiCell($w, $h, $txt, $border = 0, $align = 'L', $fill = false, $ln = 1, $x = '', $y = '', $reseth = true, $stretch = 0, $ishtml = false, $autopadding = true, $maxh = 0, $valign = 'T', $fitcell = false) {
        if ($x !== '') { $this->x = (float)$x; }
        if ($y !== '') { $this->y = (float)$y; }
        $x0 = $this->x;
        $y0 = $this->y;
        $lines = $this->wrapText($w, $txt);
        $line_height = $h > 0 ? (float)$h : max(3.0, $this->font_size * 0.48 + 0.8);
        $box_h = $maxh > 0 ? (float)$maxh : max($line_height, count($lines) * $line_height + 0.6);
        $this->checkPageBreak($box_h);
        $x0 = $this->x;
        $y0 = $this->y;
        $this->drawBorder($x0, $y0, $w, $box_h, $border);
        foreach ($lines as $i => $line) {
            $this->writeText($x0 + 1.0, $y0 + 0.8 + ($i * $line_height), (string)$line, $align === '' ? 'L' : $align, max(0, $w - 2.0));
        }
        if ((int)$ln > 0) {
            $this->x = $this->left_margin;
            $this->y = $y0 + $box_h;
        } else {
            $this->x = $x0 + $w;
            $this->y = $y0;
        }
        return $box_h;
    }

    public function Line($x1, $y1, $x2, $y2) {
        $this->append(sprintf("%.3F %.3F m %.3F %.3F l S\n", $this->mmToPt($x1), $this->pdfY($y1), $this->mmToPt($x2), $this->pdfY($y2)));
    }

    public function Rect($x, $y, $w, $h, $style = '') {
        $style = strtoupper((string)$style);
        $op = $style === 'F' ? 'f' : ($style === 'FD' || $style === 'DF' ? 'B' : 'S');
        $this->append(sprintf("%.3F %.3F %.3F %.3F re %s\n", $this->mmToPt($x), $this->pdfY($y), $this->mmToPt($w), -$this->mmToPt($h), $op));
    }

    protected function pdfEscape($text) {
        return str_replace(array('\\', '(', ')', "\r"), array('\\\\', '\\(', '\\)', ''), (string)$text);
    }

    protected function buildWArray($font_key, $used_chars) {
        sort($used_chars, SORT_NUMERIC);
        $font = $this->font_files[$font_key];
        $segments = array();
        $segment = array();
        $prev = null;
        foreach ($used_chars as $cid) {
            if ($prev === null || $cid === $prev + 1) {
                $segment[] = $cid;
            } else {
                $segments[] = $segment;
                $segment = array($cid);
            }
            $prev = $cid;
        }
        if (!empty($segment)) { $segments[] = $segment; }
        $parts = array();
        foreach ($segments as $seg) {
            $widths = array();
            foreach ($seg as $cid) {
                $widths[] = isset($font['widths'][$cid]) ? (int)$font['widths'][$cid] : 500;
            }
            $parts[] = $seg[0] . ' [' . implode(' ', $widths) . ']';
        }
        return implode(' ', $parts);
    }

    protected function buildToUnicodeCMap($used_chars) {
        sort($used_chars, SORT_NUMERIC);
        $chunks = array_chunk($used_chars, 100);
        $out = "/CIDInit /ProcSet findresource begin\n12 dict begin\nbegincmap\n/CIDSystemInfo << /Registry (Adobe) /Ordering (Identity) /Supplement 0 >> def\n/CMapName /Adobe-Identity-UCS def\n/CMapType 2 def\n1 begincodespacerange\n<0000> <FFFF>\nendcodespacerange\n";
        foreach ($chunks as $chunk) {
            $out .= count($chunk) . " beginbfchar\n";
            foreach ($chunk as $cid) {
                $hex = strtoupper(str_pad(dechex($cid), 4, '0', STR_PAD_LEFT));
                $out .= '<' . $hex . '> <' . $hex . ">\n";
            }
            $out .= "endbfchar\n";
        }
        $out .= "endcmap\nCMapName currentdict /CMap defineresource pop\nend\nend\n";
        return $out;
    }

    protected function buildFontObjects(&$objects) {
        $font_refs = array();
        foreach ($this->font_usage as $font_key => $used_map) {
            $this->ensureFontLoaded(null, null);
            $font = $this->font_files[$font_key];
            $used_chars = array_keys($used_map);
            sort($used_chars, SORT_NUMERIC);
            if (empty($used_chars)) {
                $used_chars = array(32);
            }
            $ttf_data = file_get_contents($font['ttf_path']);
            $fontfile_stream = gzcompress($ttf_data);
            $fontfile_ref = count($objects) + 1;
            $objects[] = "<< /Length " . strlen($fontfile_stream) . " /Filter /FlateDecode /Length1 " . strlen($ttf_data) . " >>\nstream\n" . $fontfile_stream . "\nendstream";

            $max_cid = max($used_chars);
            $gid_map = str_repeat("\x00", ($max_cid + 1) * 2);
            foreach ($used_chars as $cid) {
                $gid = isset($font['glyphs'][$cid]) ? (int)$font['glyphs'][$cid] : 0;
                $gid_map = substr_replace($gid_map, pack('n', $gid), $cid * 2, 2);
            }
            $gid_stream = gzcompress($gid_map);
            $gid_ref = count($objects) + 1;
            $objects[] = "<< /Length " . strlen($gid_stream) . " /Filter /FlateDecode >>\nstream\n" . $gid_stream . "\nendstream";

            $descriptor_ref = count($objects) + 1;
            $objects[] = "<< /Type /FontDescriptor /FontName /" . $font['name'] . " /Flags " . (int)$font['flags'] . " /FontBBox " . $font['bbox'] . " /ItalicAngle " . $font['italicAngle'] . " /Ascent " . (int)$font['ascent'] . " /Descent " . (int)$font['descent'] . " /CapHeight " . (int)$font['ascent'] . " /StemV " . (int)$font['stemV'] . " /MissingWidth 500 /FontFile2 " . $fontfile_ref . " 0 R >>";

            $tounicode = $this->buildToUnicodeCMap($used_chars);
            $tounicode_stream = gzcompress($tounicode);
            $tounicode_ref = count($objects) + 1;
            $objects[] = "<< /Length " . strlen($tounicode_stream) . " /Filter /FlateDecode >>\nstream\n" . $tounicode_stream . "\nendstream";

            $w_array = $this->buildWArray($font_key, $used_chars);
            $desc_ref = count($objects) + 1;
            $objects[] = "<< /Type /Font /Subtype /CIDFontType2 /BaseFont /" . $font['name'] . " /CIDSystemInfo << /Registry (Adobe) /Ordering (Identity) /Supplement 0 >> /FontDescriptor " . $descriptor_ref . " 0 R /DW 500 /W [" . $w_array . "] /CIDToGIDMap " . $gid_ref . " 0 R >>";

            $type0_ref = count($objects) + 1;
            $objects[] = "<< /Type /Font /Subtype /Type0 /BaseFont /" . $font['name'] . " /Encoding /Identity-H /DescendantFonts [" . $desc_ref . " 0 R] /ToUnicode " . $tounicode_ref . " 0 R >>";
            $font_refs[$font['font_key']] = $type0_ref;
        }
        return $font_refs;
    }

    protected function buildPdf() {
        $objects = array();
        $font_refs = $this->buildFontObjects($objects);

        $page_refs = array();
        $page_count = count($this->pages);
        $pages_ref_placeholder = 0;
        foreach ($this->pages as $page_no => $content) {
            $content .= "Q\n";
            $stream = gzcompress($content);
            $content_ref = count($objects) + 1;
            $objects[] = "<< /Length " . strlen($stream) . " /Filter /FlateDecode >>\nstream\n" . $stream . "\nendstream";

            $font_entries = array();
            foreach ($font_refs as $font_key => $font_ref) {
                $font_entries[] = '/' . $font_key . ' ' . $font_ref . ' 0 R';
            }
            $resources = '<< /ProcSet [/PDF /Text] /Font << ' . implode(' ', $font_entries) . ' >> >>';
            $page_refs[] = count($objects) + 1;
            $objects[] = "<< /Type /Page /Parent {{PAGES_REF}} 0 R /MediaBox [0 0 " . sprintf('%.3F %.3F', $this->mmToPt($this->page_width), $this->mmToPt($this->page_height)) . "] /Resources " . $resources . " /Contents " . $content_ref . " 0 R >>";
        }

        $pages_ref = count($objects) + 1;
        $kids = array();
        foreach ($page_refs as $ref) { $kids[] = $ref . ' 0 R'; }
        $objects[] = "<< /Type /Pages /Count " . count($page_refs) . " /Kids [" . implode(' ', $kids) . "] >>";
        foreach ($page_refs as $ref) {
            $objects[$ref - 1] = str_replace('{{PAGES_REF}}', $pages_ref, $objects[$ref - 1]);
        }

        $catalog_ref = count($objects) + 1;
        $objects[] = "<< /Type /Catalog /Pages " . $pages_ref . " 0 R >>";

        $info_ref = count($objects) + 1;
        $objects[] = "<< /Creator (" . $this->pdfEscape($this->creator) . ") /Author (" . $this->pdfEscape($this->author) . ") /Title (" . $this->pdfEscape($this->title) . ") /Subject (" . $this->pdfEscape($this->subject) . ") /Keywords (" . $this->pdfEscape($this->keywords) . ") /Producer (BÁO CÁO GDX PDF Engine) /CreationDate (D:" . date('YmdHis') . ") >>";

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = array(0);
        foreach ($objects as $i => $obj) {
            $offsets[$i + 1] = strlen($pdf);
            $pdf .= ($i + 1) . " 0 obj\n" . $obj . "\nendobj\n";
        }
        $xref_pos = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= sprintf("%010d %05d f \n", 0, 65535);
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d %05d n \n", $offsets[$i], 0);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root " . $catalog_ref . " 0 R /Info " . $info_ref . " 0 R >>\nstartxref\n" . $xref_pos . "\n%%EOF";
        return $pdf;
    }

    public function Output($name = 'document.pdf', $dest = 'I') {
        $pdf = $this->buildPdf();
        $dest = strtoupper((string)$dest);
        if ($dest === 'S') {
            return $pdf;
        }
        if ($dest === 'F') {
            file_put_contents($name, $pdf);
            return $name;
        }
        if (!headers_sent()) {
            header('Content-Type: application/pdf');
            header('Content-Length: ' . strlen($pdf));
            if ($dest !== 'I') {
                header('Content-Disposition: attachment; filename="' . basename($name) . '"');
            }
        }
        echo $pdf;
        return $pdf;
    }
}
