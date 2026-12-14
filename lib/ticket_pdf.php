<?php
declare(strict_types=1);

/**
 * Builds a one-page PDF entry ticket without requiring an external PDF library.
 * Standard Helvetica fonts and simple PDF drawing commands keep the file small
 * and completely self-contained.
 */
function build_ticket_pdf(array $ticket): string
{
    $pageWidth = 841.89;
    $pageHeight = 595.28;

    $purple = [0.416, 0.051, 0.678];
    $purpleDeep = [0.235, 0.031, 0.392];
    $purpleSoft = [0.957, 0.937, 0.992];
    $orange = [1.000, 0.478, 0.000];
    $ink = [0.141, 0.110, 0.192];
    $muted = [0.435, 0.396, 0.486];
    $line = [0.902, 0.871, 0.953];
    $white = [1.000, 1.000, 1.000];
    $stubText = [0.925, 0.890, 0.965];
    $barcode = [0.945, 0.918, 0.998];

    $content = '';

    // Page background and ticket card.
    $content .= unievent_pdf_rect(0, 0, $pageWidth, $pageHeight, $purpleSoft);
    $content .= unievent_pdf_rect(36, 36, $pageWidth - 72, $pageHeight - 72, $white);
    $content .= unievent_pdf_rect(36, 36, 220, $pageHeight - 72, $purple);
    $content .= unievent_pdf_rect(36, $pageHeight - 44, $pageWidth - 72, 8, $orange);
    $content .= unievent_pdf_stroke_rect(36, 36, $pageWidth - 72, $pageHeight - 72, $line, 1.2);

    // Left-hand admission stub.
    $content .= unievent_pdf_text('F2', 27, $white, 64, 500, 'UniEvent', 0.2);
    $content .= unievent_pdf_text('F1', 8.5, $stubText, 64, 482, 'CAMPUS EVENTS, SIMPLIFIED', 1.1);
    $content .= unievent_pdf_line(64, 462, 228, 462, [0.580, 0.420, 0.760], 0.7);
    $content .= unievent_pdf_text('F2', 12, $white, 64, 424, 'ADMIT ONE', 2.2);
    $content .= unievent_pdf_text('F1', 8.5, $stubText, 64, 406, 'Official student entry ticket', 0);
    $content .= unievent_pdf_line(64, 340, 228, 340, [0.580, 0.420, 0.760], 0.7);
    $content .= unievent_pdf_text('F1', 8, $stubText, 64, 205, 'ENTRY CODE', 1.2);
    $content .= unievent_pdf_text('F2', 16, $white, 64, 184, (string) $ticket['ticket_code'], 0.4);
    $content .= unievent_pdf_text('F1', 7.5, $stubText, 64, 162, 'PRESENT THIS TICKET AT THE ENTRANCE', 0.5);

    // Decorative barcode derived from the ticket code.
    $hash = hash('sha256', (string) $ticket['ticket_code']);
    $barX = 64.0;
    for ($i = 0; $i < 28; $i++) {
        $barWidth = 2.0 + (hexdec($hash[$i]) % 4);
        $barHeight = 34.0 + (hexdec($hash[$i + 28]) % 30);
        if ($i % 2 === 0) {
            $content .= unievent_pdf_rect($barX, 68, $barWidth, $barHeight, $barcode);
        }
        $barX += $barWidth + 2.0;
    }
    $content .= unievent_pdf_text('F1', 6.5, $stubText, 64, 52, 'UNIEVENT / ' . strtoupper((string) $ticket['ticket_code']), 0.4);

    // Perforated divider between the stub and the event details.
    $content .= unievent_pdf_line(256, 56, 256, $pageHeight - 56, [0.720, 0.620, 0.860], 1.0, '[4 4] 0 d');

    // Event details.
    $content .= unievent_pdf_text('F2', 8.5, $orange, 290, 518, 'OFFICIAL ENTRY TICKET', 1.3);

    $titleLines = unievent_pdf_wrap((string) $ticket['title'], 34);
    if (count($titleLines) > 2) {
        $titleLines = array_slice($titleLines, 0, 2);
        $titleLines[1] = rtrim(substr($titleLines[1], 0, 30)) . '...';
    }

    $titleBaseline = 478.0;
    $lastTitleBaseline = $titleBaseline;
    foreach ($titleLines as $titleLine) {
        $content .= unievent_pdf_text('F2', 24, $purpleDeep, 290, $titleBaseline, $titleLine, 0);
        $lastTitleBaseline = $titleBaseline;
        $titleBaseline -= 29;
    }

    $pillY = $lastTitleBaseline - 32;
    $categoryLabel = strtoupper((string) $ticket['category']);
    $pillWidth = max(96.0, 14.0 + (strlen($categoryLabel) * 5.6));
    $content .= unievent_pdf_rect(290, $pillY, $pillWidth, 22, $orange);
    $content .= unievent_pdf_text('F2', 8.5, $white, 301, $pillY + 7.2, $categoryLabel, 0.8);

    $rowOneLabel = $pillY - 38;
    $rowOneValue = $rowOneLabel - 17;
    $rowTwoLabel = $rowOneValue - 42;
    $rowTwoValue = $rowTwoLabel - 17;
    $rowThreeLabel = $rowTwoValue - 42;
    $rowThreeValue = $rowThreeLabel - 17;

    $content .= unievent_pdf_text('F1', 7.5, $muted, 290, $rowOneLabel, 'ATTENDEE', 1.1);
    $content .= unievent_pdf_text('F2', 12, $ink, 290, $rowOneValue, (string) $ticket['student_name'], 0);
    $content .= unievent_pdf_text('F1', 7.5, $muted, 560, $rowOneLabel, 'REGISTRATION NUMBER', 1.1);
    $content .= unievent_pdf_text('F2', 11, $ink, 560, $rowOneValue, (string) $ticket['registration_number'], 0.2);

    $content .= unievent_pdf_text('F1', 7.5, $muted, 290, $rowTwoLabel, 'DATE', 1.1);
    $content .= unievent_pdf_text('F2', 12, $ink, 290, $rowTwoValue, format_event_date($ticket['event_date'], 'l, j F Y'), 0);
    $content .= unievent_pdf_text('F1', 7.5, $muted, 560, $rowTwoLabel, 'TIME', 1.1);
    $content .= unievent_pdf_text('F2', 12, $ink, 560, $rowTwoValue, format_event_time($ticket['start_time'], $ticket['end_time']), 0);

    $content .= unievent_pdf_text('F1', 7.5, $muted, 290, $rowThreeLabel, 'VENUE', 1.1);
    $venueLines = unievent_pdf_wrap((string) $ticket['venue'], 54);
    $venueBaseline = $rowThreeValue;
    foreach (array_slice($venueLines, 0, 2) as $venueLine) {
        $content .= unievent_pdf_text('F2', 11, $ink, 290, $venueBaseline, $venueLine, 0);
        $venueBaseline -= 13;
    }
    $content .= unievent_pdf_text('F1', 7.5, $muted, 560, $rowThreeLabel, 'COURSE / YEAR', 1.1);
    $content .= unievent_pdf_text(
        'F2',
        11,
        $ink,
        560,
        $rowThreeValue,
        (string) $ticket['course'] . ' / ' . format_year_of_study($ticket['year_of_study']),
        0
    );

    // Footer and reference details.
    $content .= unievent_pdf_line(290, 196, 806, 196, [0.850, 0.820, 0.920], 0.8, '[3 3] 0 d');
    $footerNote = unievent_pdf_wrap(
        'Present this ticket at the entrance. It is valid for one entry, is non-transferable, and may be checked against your student ID.',
        100
    );
    $footerBaseline = 174.0;
    foreach (array_slice($footerNote, 0, 2) as $footerLine) {
        $content .= unievent_pdf_text('F1', 9, $muted, 290, $footerBaseline, $footerLine, 0);
        $footerBaseline -= 14;
    }
    $content .= unievent_pdf_text('F1', 7.5, $muted, 290, 122, 'BOOKED ON', 1.1);
    $content .= unievent_pdf_text('F2', 10, $ink, 290, 106, format_registered_at($ticket['registered_at']), 0);
    $content .= unievent_pdf_text('F1', 7.5, $muted, 560, 122, 'BOOKING REFERENCE', 1.1);
    $content .= unievent_pdf_text('F2', 10, $ink, 560, 106, (string) $ticket['ticket_code'], 0.3);
    $content .= unievent_pdf_text('F1', 7.5, $muted, 290, 72, 'UniEvent - University Event Registration System', 0.3);

    $objects = [
        1 => '<< /Type /Catalog /Pages 2 0 R >>',
        2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        3 => sprintf(
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>',
            $pageWidth,
            $pageHeight
        ),
        4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
        5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
        6 => '<< /Length ' . strlen($content) . " >>\nstream\n" . $content . 'endstream',
    ];

    $pdf = "%PDF-1.4\n%UniEvent Ticket\n";
    $offsets = [0];

    for ($i = 1; $i <= count($objects); $i++) {
        $offsets[$i] = strlen($pdf);
        $pdf .= $i . " 0 obj\n" . $objects[$i] . "\nendobj\n";
    }

    $xrefOffset = strlen($pdf);
    $pdf .= 'xref' . "\n";
    $pdf .= '0 ' . (count($objects) + 1) . "\n";
    $pdf .= "0000000000 65535 f \n";
    for ($i = 1; $i <= count($objects); $i++) {
        $pdf .= sprintf('%010d 00000 n ', $offsets[$i]) . "\n";
    }
    $pdf .= 'trailer' . "\n";
    $pdf .= '<< /Size ' . (count($objects) + 1) . ' /Root 1 0 R >>' . "\n";
    $pdf .= 'startxref' . "\n";
    $pdf .= $xrefOffset . "\n";
    $pdf .= '%%EOF';

    return $pdf;
}

function unievent_pdf_ascii(string $value): string
{
    $value = preg_replace('/\s+/u', ' ', trim($value)) ?? trim($value);

    if (function_exists('iconv')) {
        $converted = @iconv('UTF-8', 'windows-1252//TRANSLIT', $value);
        if ($converted !== false) {
            $value = $converted;
        }
    }

    return $value;
}

function unievent_pdf_escape(string $value): string
{
    return str_replace(
        ['\\', '(', ')'],
        ['\\\\', '\\(', '\\)'],
        unievent_pdf_ascii($value)
    );
}

function unievent_pdf_wrap(string $value, int $maxCharacters): array
{
    $value = unievent_pdf_ascii($value);
    $words = preg_split('/\s+/', $value) ?: [];
    $lines = [];
    $current = '';

    foreach ($words as $word) {
        if ($word === '') {
            continue;
        }

        $candidate = $current === '' ? $word : $current . ' ' . $word;

        if (strlen($candidate) > $maxCharacters && $current !== '') {
            $lines[] = $current;
            $current = $word;
        } else {
            $current = $candidate;
        }
    }

    if ($current !== '') {
        $lines[] = $current;
    }

    return $lines ?: [''];
}

function unievent_pdf_rect(float $x, float $y, float $width, float $height, array $color): string
{
    return sprintf(
        "%.3F %.3F %.3F rg %.2F %.2F %.2F %.2F re f\n",
        $color[0],
        $color[1],
        $color[2],
        $x,
        $y,
        $width,
        $height
    );
}

function unievent_pdf_stroke_rect(float $x, float $y, float $width, float $height, array $color, float $lineWidth): string
{
    return sprintf(
        "q %.3F %.3F %.3F RG %.2F w %.2F %.2F %.2F %.2F re S Q\n",
        $color[0],
        $color[1],
        $color[2],
        $lineWidth,
        $x,
        $y,
        $width,
        $height
    );
}

function unievent_pdf_line(
    float $x1,
    float $y1,
    float $x2,
    float $y2,
    array $color,
    float $lineWidth,
    string $dash = ''
): string {
    return sprintf(
        "q %.3F %.3F %.3F RG %.2F w %s %.2F %.2F m %.2F %.2F l S Q\n",
        $color[0],
        $color[1],
        $color[2],
        $lineWidth,
        $dash,
        $x1,
        $y1,
        $x2,
        $y2
    );
}

function unievent_pdf_text(
    string $font,
    float $size,
    array $color,
    float $x,
    float $y,
    string $text,
    float $characterSpacing = 0
): string {
    return sprintf(
        "BT /%s %.2F Tf %.3F %.3F %.3F rg %.2F Tc 1 0 0 1 %.2F %.2F Tm (%s) Tj ET\n",
        $font,
        $size,
        $color[0],
        $color[1],
        $color[2],
        $characterSpacing,
        $x,
        $y,
        unievent_pdf_escape($text)
    );
}
