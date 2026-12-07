<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/fpdf/fpdf.php';

/**
 * A printable worksheet for one lightning arithmetic skill, as a PDF: the
 * trick, a grid of freshly made problems, and (if asked for) a page of
 * answers. Drawn with FPDF (lib/fpdf, one file, no PHP extensions needed).
 * No database.
 */
final class LightningWorksheet {

    public const DEFAULT_COUNT = 24;
    public const MIN_COUNT = 6;
    public const MAX_COUNT = 60;

    // Colours (r, g, b), after the printed lightning tricks pages.
    private const NAVY = [31, 58, 95];
    private const GOLD = [242, 169, 0];
    private const CORAL = [226, 92, 70];
    private const TEAL_TINT = [224, 242, 241];
    private const CREAM_TINT = [255, 244, 230];
    private const TRICK_TINT = [253, 240, 205];
    private const GREY = [120, 120, 120];

    /** Left/right margin, and the width between them, in mm (US Letter). */
    private const MARGIN = 15.0;
    private const WIDTH = 185.9;
    /** Nothing is drawn below this (mm from the top); the grid moves to a new page. */
    private const BOTTOM = 262.0;

    /** Text for FPDF's built-in fonts, which are Windows-1252 (it has × and ÷). */
    private static function t(string $utf8): string {
        $utf8 = str_replace('−', '–', $utf8);       // no minus sign in Windows-1252; an en dash is the same width
        $converted = @iconv('UTF-8', 'windows-1252//TRANSLIT', $utf8);
        return $converted === false ? (string)preg_replace('/[^\x20-\x7E]/', '?', $utf8) : $converted;
    }

    /**
     * The worksheet as PDF bytes.
     * @param int  $count       how many problems (numbers, for a divisibility skill); kept within MIN_COUNT..MAX_COUNT
     * @param bool $withAnswers add the answers on a page of their own at the end
     */
    public static function pdf(string $skill, int $count, bool $withAnswers): string {
        if (!LightningSkills::isSkill($skill)) {
            throw new InvalidArgumentException('There is no skill called ' . $skill . '.');
        }
        $count = max(self::MIN_COUNT, min(self::MAX_COUNT, $count));
        $about = LightningSkills::SKILLS[$skill];

        $pdf = new LightningWorksheetPdf('P', 'mm', 'Letter');
        $pdf->footerText = self::t('Lightning Arithmetic  ·  ' . $about['title']);
        $pdf->SetTitle(self::t('Lightning Arithmetic: ' . $about['title']));
        $pdf->SetMargins(self::MARGIN, 12, self::MARGIN);
        $pdf->SetAutoPageBreak(false);
        $pdf->AddPage();

        self::titleBar($pdf, 'LIGHTNING ARITHMETIC', $about['title']);
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->SetTextColor(...self::NAVY);
        $pdf->SetXY(self::MARGIN, 40);
        $pdf->Cell(self::WIDTH, 6, 'Name ______________________________        Date ______________', 0, 1);
        self::trickBox($pdf, $about['trick']);

        if ($about['type'] === 'pick') {
            $numbers = LightningSkills::divisibilityNumbers($skill, $count);
            $divisible = array_values(array_filter($numbers, static fn(array $n): bool => $n['divisible']));
            self::heading($pdf, 'Circle every number divisible by ' . $about['divisor'] . '.  (There are ' . count($divisible) . ' to find.)');
            self::grid($pdf, array_map(static fn(array $n): string => LightningSkills::formatNumber($n['number']), $numbers), 4, 14.0, false);
            if ($withAnswers) {
                $pdf->AddPage();
                self::titleBar($pdf, 'ANSWERS', $about['title']);
                $pdf->SetXY(self::MARGIN, 42);
                $pdf->SetTextColor(...self::NAVY);
                $pdf->SetFont('Helvetica', 'B', 12);
                $pdf->Cell(self::WIDTH, 8, self::t('Divisible by ' . $about['divisor'] . ' (' . count($divisible) . ' of the ' . count($numbers) . '):'), 0, 1);
                $pdf->SetFont('Helvetica', '', 12);
                $pdf->MultiCell(self::WIDTH, 7, self::t(implode('     ', array_map(
                    static fn(array $n): string => LightningSkills::formatNumber($n['number']), $divisible
                ))));
            }
        } else {
            $problems = LightningSkills::problems($skill, $count);
            self::heading($pdf, 'Your turn! Use the trick. No calculators.');
            self::grid($pdf, array_map(static fn(array $p): string => self::printed($p['prompt']), $problems), 3, 18.0, true);
            if ($withAnswers) {
                $pdf->AddPage();
                self::titleBar($pdf, 'ANSWERS', $about['title']);
                self::answerList($pdf, array_map(
                    static fn(array $p): string => self::answered($p['prompt'], LightningSkills::formatNumber($p['answer'])), $problems
                ));
            }
        }
        return $pdf->Output('S');
    }

    /** " =" after a sum, nothing after words ("3/4 as a decimal") or a sum that has its own ("7 + ? = 10"). As lightning.js does. */
    private static function equals(string $prompt): string {
        return preg_match('/[a-z]$/i', $prompt) === 1 || str_contains($prompt, '=') ? '' : ' =';
    }

    /** A problem as it is printed to be worked: "7 + ? = 10" gets a line to write on in place of the "?". */
    private static function printed(string $prompt): string {
        return str_contains($prompt, ' ? ') ? str_replace(' ? ', ' ____ ', $prompt) : $prompt . self::equals($prompt);
    }

    /** A problem with its answer: "7 + 3 = 10", "47 × 11 = 517", "3/4 as a decimal:  0.75". */
    private static function answered(string $prompt, string $answer): string {
        if (str_contains($prompt, ' ? ')) {
            return str_replace(' ? ', ' ' . $answer . ' ', $prompt);
        }
        return $prompt . (self::equals($prompt) === '' ? ':  ' : ' = ') . $answer;
    }

    private static function titleBar(FPDF $pdf, string $title, string $subtitle): void {
        $pdf->SetFillColor(...self::NAVY);
        $pdf->Rect(self::MARGIN, 12, self::WIDTH, 23, 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 19);
        $pdf->SetXY(self::MARGIN, 15);
        $pdf->Cell(self::WIDTH, 9, self::t($title), 0, 2, 'C');
        $pdf->SetTextColor(...self::GOLD);
        $pdf->SetFont('Helvetica', 'B', 13);
        $pdf->Cell(self::WIDTH, 7, self::t($subtitle), 0, 2, 'C');
    }

    private static function trickBox(FPDF $pdf, string $trick): void {
        $top = 50.0;
        $pdf->SetFont('Helvetica', 'B', 11);
        $lines = max(1, (int)ceil($pdf->GetStringWidth(self::t($trick)) / (self::WIDTH - 14)));
        $height = 12 + 5.5 * $lines;
        $pdf->SetFillColor(...self::TRICK_TINT);
        $pdf->SetDrawColor(...self::GOLD);
        $pdf->SetLineWidth(0.6);
        $pdf->Rect(self::MARGIN, $top, self::WIDTH, $height, 'DF');
        $pdf->SetTextColor(...self::CORAL);
        $pdf->SetXY(self::MARGIN + 6, $top + 3);
        $pdf->Cell(self::WIDTH - 12, 5, 'THE TRICK', 0, 2);
        $pdf->SetTextColor(...self::NAVY);
        $pdf->MultiCell(self::WIDTH - 12, 5.5, self::t($trick), 0, 'L');
        $pdf->SetY($top + $height + 5);
    }

    private static function heading(FPDF $pdf, string $text): void {
        $pdf->SetFont('Helvetica', 'B', 12);
        $pdf->SetTextColor(...self::NAVY);
        $pdf->SetX(self::MARGIN);
        $pdf->Cell(self::WIDTH, 7, self::t($text), 0, 1);
        $pdf->SetY($pdf->GetY() + 2);
    }

    /**
     * Tinted boxes, $columns across, one per text, moving to a new page when
     * the current one is full.
     * @param bool $answerLine leave room and draw a line to write the answer on
     */
    private static function grid(FPDF $pdf, array $texts, int $columns, float $boxHeight, bool $answerLine): void {
        $gap = 4.0;
        $boxWidth = (self::WIDTH - $gap * ($columns - 1)) / $columns;
        $y = $pdf->GetY();
        foreach (array_values($texts) as $i => $text) {
            $column = $i % $columns;
            if ($column === 0 && $i > 0) {
                $y += $boxHeight + $gap;
            }
            if ($column === 0 && $y + $boxHeight > self::BOTTOM) {
                $pdf->AddPage();
                $y = 15.0;
            }
            $x = self::MARGIN + $column * ($boxWidth + $gap);
            $pdf->SetFillColor(...((intdiv($i, $columns) + $column) % 2 === 0 ? self::TEAL_TINT : self::CREAM_TINT));
            $pdf->Rect($x, $y, $boxWidth, $boxHeight, 'F');
            $pdf->SetFont('Helvetica', '', 7);
            $pdf->SetTextColor(...self::GREY);
            $pdf->SetXY($x + 1.5, $y + 1);
            $pdf->Cell(8, 3, (string)($i + 1));
            $size = 14.0;
            $pdf->SetFont('Helvetica', 'B', $size);
            while ($size > 8 && $pdf->GetStringWidth(self::t($text)) > $boxWidth - 4) {     // "Last digit of 219 + 384 ="
                $size -= 0.5;
                $pdf->SetFont('Helvetica', 'B', $size);
            }
            $pdf->SetTextColor(...self::NAVY);
            $pdf->SetXY($x, $y + ($answerLine ? 3.5 : ($boxHeight - 7) / 2));
            $pdf->Cell($boxWidth, 7, self::t($text), 0, 0, 'C');
            if ($answerLine) {
                $pdf->SetDrawColor(...self::NAVY);
                $pdf->SetLineWidth(0.3);
                $pdf->Line($x + $boxWidth * 0.22, $y + $boxHeight - 4, $x + $boxWidth * 0.78, $y + $boxHeight - 4);
            }
        }
        $pdf->SetY($y + $boxHeight + $gap);
    }

    /** The answers, numbered as the boxes are, in three columns read downwards. */
    private static function answerList(FPDF $pdf, array $lines): void {
        $columns = 3;
        $lineHeight = 6.5;
        $perColumn = (int)ceil(count($lines) / $columns);
        $columnWidth = self::WIDTH / $columns;
        $pdf->SetTextColor(...self::NAVY);
        $pdf->SetFont('Helvetica', '', 10.5);
        foreach (array_values($lines) as $i => $line) {
            $pdf->SetXY(self::MARGIN + intdiv($i, $perColumn) * $columnWidth, 43 + ($i % $perColumn) * $lineHeight);
            $pdf->Cell($columnWidth, $lineHeight, self::t(($i + 1) . '.   ' . $line));
        }
    }
}

/** FPDF with a small line at the foot of every page. */
final class LightningWorksheetPdf extends FPDF {
    public string $footerText = '';

    public function Footer(): void {
        $this->SetY(-12);
        $this->SetFont('Helvetica', 'I', 8);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 5, $this->footerText . ($this->PageNo() > 1 ? '   ' . chr(183) . '   Page ' . $this->PageNo() : ''), 0, 0, 'C');
    }
}
