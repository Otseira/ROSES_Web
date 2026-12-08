<?php

namespace Tests\Unit;

use App\Support\SpreadsheetSanitizer;
use PHPUnit\Framework\TestCase;

class SpreadsheetSanitizerTest extends TestCase
{
    public function test_neutralizes_formula_prefixes(): void
    {
        $this->assertSame("'=CMD('calc')", SpreadsheetSanitizer::cell("=CMD('calc')"));
        $this->assertSame("'+1+1", SpreadsheetSanitizer::cell('+1+1'));
        $this->assertSame("'-1+1", SpreadsheetSanitizer::cell('-1+1'));
        $this->assertSame("'@SUM(A1:A2)", SpreadsheetSanitizer::cell('@SUM(A1:A2)'));
        $this->assertSame("'  =1+1", SpreadsheetSanitizer::cell('  =1+1'));
        $this->assertSame("'\t=1+1", SpreadsheetSanitizer::cell("\t=1+1"));
        $this->assertSame("'\r=1+1", SpreadsheetSanitizer::cell("\r=1+1"));
    }

    public function test_preserves_safe_strings_placeholders_and_numbers(): void
    {
        $this->assertSame('-', SpreadsheetSanitizer::cell('-'));
        $this->assertSame('', SpreadsheetSanitizer::cell(''));
        $this->assertNull(SpreadsheetSanitizer::cell(null));
        $this->assertSame(120, SpreadsheetSanitizer::cell(120));
        $this->assertSame(2.5, SpreadsheetSanitizer::cell(2.5));
        $this->assertSame('Lembur IGD Malam', SpreadsheetSanitizer::cell('Lembur IGD Malam'));
    }
}
