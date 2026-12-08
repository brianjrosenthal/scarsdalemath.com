<?php
declare(strict_types=1);

require_once __DIR__ . '/LightningSkills.php';
require_once __DIR__ . '/AlgebraSkills.php';
require_once __DIR__ . '/AlgebraCourses.php';
require_once __DIR__ . '/fpdf/fpdf.php';

/**
 * A printable worksheet for one lightning arithmetic skill, as a PDF: the
 * trick, a grid of freshly made problems, and (if asked for) a page of
 * answers. Drawn with FPDF (lib/fpdf, one file, no PHP extensions needed).
 * No database.
 *
 * An algebra level (AlgebraSkills) gets a worksheet too, from the same pdf():
 * its problems can have several lines, blanks to fill in, and signs FPDF's
 * fonts do not have (small exponents, a square root, an arrow), so they are
 * laid out by the "algebra" functions at the end of the class.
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
        if (AlgebraCourses::isSkill($skill)) {
            return self::algebraPdf($skill, $count, $withAnswers);
        }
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

    private static function trickBox(FPDF $pdf, string $trick, string $label = 'THE TRICK'): void {
        $top = 50.0;
        $pdf->SetFont('Helvetica', 'B', 11);
        // An algebra trick is set by richLine(), which can write its exponents and roots.
        $rich = $label !== 'THE TRICK' ? self::wrapped($pdf, $trick, self::WIDTH - 14, 11, 'B') : null;
        $lines = $rich !== null ? count($rich) : max(1, (int)ceil($pdf->GetStringWidth(self::t($trick)) / (self::WIDTH - 14)));
        $height = 12 + 5.5 * $lines;
        $pdf->SetFillColor(...self::TRICK_TINT);
        $pdf->SetDrawColor(...self::GOLD);
        $pdf->SetLineWidth(0.6);
        $pdf->Rect(self::MARGIN, $top, self::WIDTH, $height, 'DF');
        $pdf->SetTextColor(...self::CORAL);
        $pdf->SetXY(self::MARGIN + 6, $top + 3);
        $pdf->Cell(self::WIDTH - 12, 5, $label, 0, 2);
        $pdf->SetTextColor(...self::NAVY);
        if ($rich !== null) {
            foreach ($rich as $i => $line) {
                self::richLine($pdf, self::MARGIN + 6, $top + 12 + 5.5 * $i, $line, 11, 'B');
            }
        } else {
            $pdf->MultiCell(self::WIDTH - 12, 5.5, self::t($trick), 0, 'L');
        }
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

    // ---- algebra ----------------------------------------------------------------

    /** Small raised characters, written with the ordinary ones at a smaller size. */
    private const RAISED = ['⁰' => '0', '¹' => '1', '²' => '2', '³' => '3', '⁴' => '4', '⁵' => '5', '⁶' => '6', '⁷' => '7', '⁸' => '8', '⁹' => '9', 'ⁿ' => 'n', '⁻' => '−'];
    /** Small lowered characters (the base of a log), written the same way. */
    private const LOWERED = ['₀' => '0', '₁' => '1', '₂' => '2', '₃' => '3', '₄' => '4', '₅' => '5', '₆' => '6', '₇' => '7', '₈' => '8', '₉' => '9', 'ₓ' => 'x'];
    /** Signs the fonts do not have, drawn with lines: the sign => its width, in font sizes. */
    private const DRAWN = ['√' => 0.6, '→' => 1.0, '≥' => 0.6, '≤' => 0.6, 'π' => 0.62, 'Σ' => 0.66];

    /** The worksheet of an algebra level: what to know, the problems in boxes with room to work, and the answers. */
    private static function algebraPdf(string $skill, int $count, bool $withAnswers): string {
        $count = max(self::MIN_COUNT, min(self::MAX_COUNT, $count));
        $about = AlgebraCourses::info($skill);
        $course = AlgebraCourses::name((string)AlgebraCourses::of($skill));
        $title = 'Level ' . AlgebraCourses::levelOf($skill) . ': ' . $about['title'];

        $pdf = new LightningWorksheetPdf('P', 'mm', 'Letter');
        $pdf->footerText = self::t($course . '  ·  ' . $title);
        $pdf->SetTitle(self::t($course . ': ' . $about['title']));
        $pdf->SetMargins(self::MARGIN, 12, self::MARGIN);
        $pdf->SetAutoPageBreak(false);
        $pdf->AddPage();

        self::titleBar($pdf, strtoupper($course), $title);
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->SetTextColor(...self::NAVY);
        $pdf->SetXY(self::MARGIN, 40);
        $pdf->Cell(self::WIDTH, 6, 'Name ______________________________        Date ______________', 0, 1);
        self::trickBox($pdf, $about['trick'], 'WHAT TO KNOW');

        $problems = AlgebraCourses::problems($skill, $count);
        self::heading($pdf, 'Your turn! No calculators.');
        self::algebraGrid($pdf, array_column($problems, 'prompt'));
        if ($withAnswers) {
            $pdf->AddPage();
            self::titleBar($pdf, 'ANSWERS', $title);
            $columns = 3;
            $perColumn = (int)ceil(count($problems) / $columns);
            $pdf->SetTextColor(...self::NAVY);
            foreach ($problems as $i => $problem) {
                self::richLine($pdf, self::MARGIN + intdiv($i, $perColumn) * self::WIDTH / $columns, 47.5 + ($i % $perColumn) * 6.5,
                    ($i + 1) . '.   ' . self::algebraAnswer($problem), 10.5, '');
            }
        }
        return $pdf->Output('S');
    }

    /**
     * An algebra problem as it is printed to be worked.
     * A "?" that stands for the answer ("x = ?", "(x + 2)(x + ?)") becomes a
     * line to write on; a "?" that ends a question ("Larger solution?") stays,
     * and so does a sum with neither ("3 − 7", which gets its " ="): those two
     * need a line under them for the answer, which the second value says.
     * @return array{0:string,1:bool}
     */
    public static function algebraPrinted(string $prompt): array {
        $printed = (string)preg_replace('/(?<![A-Za-z0-9])\?/u', '____', $prompt, -1, $blanks);
        if ($blanks > 0) {
            return [$printed, false];
        }
        return [$prompt . self::algebraEquals($prompt), true];
    }

    /** " =" after a bare sum ("3 − 7", "2⁵"); nothing after words, a question, or anything with its own "=". */
    private static function algebraEquals(string $prompt): string {
        return preg_match('/[a-z?]$/i', $prompt) === 1 || str_contains($prompt, '=') ? '' : ' =';
    }

    /**
     * The answer as the answer page gives it: "x = −4" where the problem asked
     * for a letter, else the number; a square root as it is written by hand,
     * "(−3 + √5)/2", not as it is typed.
     */
    public static function algebraAnswer(array $problem): string {
        $answer = (string)preg_replace('/sqrt\((\d+)\)/', '√$1', (string)$problem['typed']);
        $answer = (string)preg_replace('/(?<=[\d)])([+-])/', ' $1 ', $answer);
        $answer = str_replace('-', '−', $answer);
        $lines = explode("\n", (string)$problem['prompt']);
        return preg_match('/(?:^|, |Positive )([a-z]) = \?$/', (string)end($lines), $m) === 1 ? $m[1] . ' = ' . $answer : $answer;
    }

    /**
     * A line of algebra cut into pieces that are each written one way:
     * ['text', bytes for the font], ['raised', bytes], ['lowered', bytes] or ['drawn', the sign].
     * @return array<int,array{0:string,1:string}>
     */
    private static function pieces(string $text): array {
        $pieces = [];
        foreach (preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $char) {
            if (isset(self::DRAWN[$char])) {
                $pieces[] = ['drawn', $char];
                continue;
            }
            $kind = isset(self::RAISED[$char]) ? 'raised' : (isset(self::LOWERED[$char]) ? 'lowered' : 'text');
            $bytes = self::t(self::RAISED[$char] ?? self::LOWERED[$char] ?? $char);
            if ($pieces !== [] && $pieces[count($pieces) - 1][0] === $kind) {
                $pieces[count($pieces) - 1][1] .= $bytes;
            } else {
                $pieces[] = [$kind, $bytes];
            }
        }
        return $pieces;
    }

    /** How wide richLine() will write $text, in mm. */
    private static function richWidth(FPDF $pdf, string $text, float $size, string $style): float {
        $width = 0.0;
        foreach (self::pieces($text) as [$kind, $what]) {
            if ($kind === 'drawn') {
                $width += self::DRAWN[$what] * $size * 0.3528;
            } else {
                $pdf->SetFont('Helvetica', $style, $kind === 'text' ? $size : $size * 0.62);
                $width += $pdf->GetStringWidth($what);
            }
        }
        return $width;
    }

    /** Write one line of algebra with its left end at $x and its baseline at $y, in the text colour set. */
    private static function richLine(FPDF $pdf, float $x, float $y, string $text, float $size, string $style): void {
        $em = $size * 0.3528;       // the font size in mm
        $pdf->SetDrawColor(...self::NAVY);
        $pdf->SetLineWidth($em * ($style === 'B' ? 0.085 : 0.06));
        foreach (self::pieces($text) as [$kind, $what]) {
            if ($kind !== 'drawn') {
                $pdf->SetFont('Helvetica', $style, $kind === 'text' ? $size : $size * 0.62);
                $pdf->Text($x, $kind === 'raised' ? $y - $em * 0.36 : ($kind === 'lowered' ? $y + $em * 0.16 : $y), $what);
                $x += $pdf->GetStringWidth($what);
                continue;
            }
            // A sign made of strokes: points are (across, up from the baseline), in font sizes.
            $stroke = static function (array $points) use ($pdf, $x, $y, $em): void {
                for ($i = 1; $i < count($points); $i++) {
                    $pdf->Line($x + $points[$i - 1][0] * $em, $y - $points[$i - 1][1] * $em, $x + $points[$i][0] * $em, $y - $points[$i][1] * $em);
                }
            };
            switch ($what) {
                case '√':
                    $stroke([[0.04, 0.30], [0.16, 0.36], [0.30, 0.0], [0.58, 0.78]]);
                    break;
                case '→':
                    $stroke([[0.08, 0.30], [0.92, 0.30]]);
                    $stroke([[0.72, 0.46], [0.92, 0.30], [0.72, 0.14]]);
                    break;
                case 'π':
                    $stroke([[0.06, 0.44], [0.12, 0.50], [0.56, 0.50]]);
                    $stroke([[0.22, 0.50], [0.18, 0.0]]);
                    $stroke([[0.42, 0.50], [0.42, 0.06], [0.48, 0.0], [0.54, 0.04]]);
                    break;
                case 'Σ':
                    $stroke([[0.56, 0.60], [0.56, 0.70], [0.08, 0.70], [0.34, 0.36], [0.08, 0.02], [0.56, 0.02], [0.56, 0.12]]);
                    break;
                default:        // ≥ and ≤: the plain sign, raised a little, with a bar under it
                    $stroke($what === '≥' ? [[0.08, 0.62], [0.52, 0.42], [0.08, 0.22]] : [[0.52, 0.62], [0.08, 0.42], [0.52, 0.22]]);
                    $stroke([[0.08, 0.06], [0.52, 0.06]]);
            }
            $x += self::DRAWN[$what] * $em;
        }
    }

    /** $text in lines no wider than $width: cut where it says ("\n"), and between words where a line is too long. @return string[] */
    private static function wrapped(FPDF $pdf, string $text, float $width, float $size, string $style): array {
        $lines = [];
        foreach (explode("\n", $text) as $paragraph) {
            $line = '';
            foreach (explode(' ', $paragraph) as $word) {
                $longer = $line === '' ? $word : $line . ' ' . $word;
                if ($line !== '' && self::richWidth($pdf, $longer, $size, $style) > $width) {
                    $lines[] = $line;
                    $line = $word;
                } else {
                    $line = $longer;
                }
            }
            $lines[] = $line;
        }
        return $lines;
    }

    /**
     * The problems in tinted boxes, numbered, each with room to work in: three
     * across when every problem is short enough, else two with the long lines
     * wrapped. All the boxes of a sheet are the same size.
     * @param string[] $prompts
     */
    private static function algebraGrid(FPDF $pdf, array $prompts): void {
        $gap = 4.0;
        $size = 12.0;
        $printed = array_map([self::class, 'algebraPrinted'], array_values($prompts));
        $columns = 3;
        $boxWidth = (self::WIDTH - $gap * ($columns - 1)) / $columns;
        foreach ($printed as [$text]) {
            foreach (explode("\n", $text) as $line) {
                if (self::richWidth($pdf, $line, $size, 'B') > $boxWidth - 6) {
                    $columns = 2;
                }
            }
        }
        $boxWidth = (self::WIDTH - $gap * ($columns - 1)) / $columns;
        $boxes = [];
        $most = 1;
        foreach ($printed as [$text, $answerLine]) {
            $lines = self::wrapped($pdf, $text, $boxWidth - 6, $size, 'B');
            $boxes[] = [$lines, $answerLine];
            $most = max($most, count($lines));
        }
        $lineHeight = 6.0;
        $boxHeight = 7 + $lineHeight * $most + 16;      // the problem, then room to work and write the answer

        $y = $pdf->GetY();
        foreach ($boxes as $i => [$lines, $answerLine]) {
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
            $pdf->SetTextColor(...self::NAVY);
            foreach ($lines as $n => $line) {
                self::richLine($pdf, $x + ($boxWidth - self::richWidth($pdf, $line, $size, 'B')) / 2, $y + 9.5 + $lineHeight * $n, $line, $size, 'B');
            }
            if ($answerLine) {
                $pdf->SetDrawColor(...self::NAVY);
                $pdf->SetLineWidth(0.3);
                $pdf->Line($x + $boxWidth * 0.25, $y + $boxHeight - 4, $x + $boxWidth * 0.75, $y + $boxHeight - 4);
            }
        }
        $pdf->SetY($y + $boxHeight + $gap);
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
